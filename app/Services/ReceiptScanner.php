<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Scan struk belanja.
 *  - Mode AI (Gemini Vision) bila GEMINI_API_KEY tersedia.
 *  - Mode OCR: teks hasil Tesseract.js (di browser) diparse di server.
 */
class ReceiptScanner
{
    private const CATEGORY_HINTS = [
        'Operasional' => ['indomaret', 'alfamart', 'supermarket', 'hypermart', 'atk', 'gramedia', 'listrik', 'pln', 'air', 'pdam'],
        'Konsumsi' => ['restoran', 'resto', 'cafe', 'kopi', 'coffee', 'starbucks', 'mcd', 'kfc', 'bakso', 'warung', 'makan', 'food', 'gofood', 'grabfood'],
        'Transportasi' => ['spbu', 'pertamina', 'shell', 'bensin', 'pertalite', 'pertamax', 'parkir', 'tol', 'grab', 'gojek', 'taxi', 'bluebird'],
        'Langganan Software' => ['google', 'microsoft', 'adobe', 'zoom', 'slack', 'notion', 'aws', 'subscription', 'canva', 'figma'],
        'Pemasaran' => ['ads', 'iklan', 'meta', 'facebook', 'instagram', 'tiktok', 'percetakan', 'banner', 'brosur'],
    ];

    public function __construct(public User $user) {}

    public function scanWithAi(UploadedFile $file): ?array
    {
        if (! GeminiClient::enabled()) {
            return null;
        }
        $mime = $file->getMimeType() ?: 'image/jpeg';
        $cats = $this->user->categories()->where('type', 'expense')->pluck('name')->implode(', ');
        $prompt = "Baca struk belanja ini dan kembalikan JSON dengan kunci: merchant (string), date (YYYY-MM-DD atau null), total (number, rupiah tanpa titik), tax (number|null), payment_method (salah satu: cash, debit, credit_card, ewallet, qris, transfer, other), items (array {name, qty, price}), category (pilih salah satu dari: {$cats})).";
        $raw = (new GeminiClient)->generate([
            ['inline_data' => ['mime_type' => $mime, 'data' => base64_encode(file_get_contents($file->getRealPath()))]],
            ['text' => $prompt],
        ], null, true);
        $data = $raw ? json_decode(trim($raw, "` \n\r\tjson"), true) : null;
        if (! is_array($data) || empty($data['total'])) {
            return null;
        }

        return $this->normalize([
            'merchant' => $data['merchant'] ?? null,
            'date' => $data['date'] ?? null,
            'total' => (float) $data['total'],
            'tax' => $data['tax'] ?? null,
            'payment_method' => $data['payment_method'] ?? null,
            'items' => $data['items'] ?? [],
            'category' => $data['category'] ?? null,
            'engine' => 'gemini',
        ]);
    }

    /** Parse teks OCR mentah menjadi data struk. */
    public function parseText(string $text): array
    {
        $lines = collect(preg_split('/\R/', $text))->map(fn ($l) => trim(preg_replace('/\s+/', ' ', $l)))->filter()->values();

        // Merchant: baris pertama yang dominan huruf
        $merchant = $lines->first(fn ($l) => preg_match_all('/[A-Za-z]/', $l) >= 4 && ! preg_match('/(jl\.|jalan|telp|npwp|\d{4,})/i', $l)) ?? 'Struk Belanja';

        // Tanggal
        $date = null;
        if (preg_match('/\b(\d{1,2})[\/\-.](\d{1,2})[\/\-.](\d{2,4})\b/', $text, $m)) {
            $y = strlen($m[3]) === 2 ? '20'.$m[3] : $m[3];
            if (checkdate((int) $m[2], (int) $m[1], (int) $y)) {
                $date = sprintf('%04d-%02d-%02d', $y, $m[2], $m[1]);
            }
        } elseif (preg_match('/\b(\d{4})[\/\-.](\d{1,2})[\/\-.](\d{1,2})\b/', $text, $m) && checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
            $date = sprintf('%04d-%02d-%02d', $m[1], $m[2], $m[3]);
        }

        // Total: cari baris berlabel total (prioritas), fallback angka terbesar
        $amountIn = function (string $l): ?float {
            if (! preg_match_all('/(?:rp\.?\s*)?(\d{1,3}(?:[.,]\d{3})+|\d{4,})(?:[.,]\d{2})?\b/i', $l, $mm)) {
                return null;
            }
            $v = end($mm[1]);

            return (float) preg_replace('/[.,]/', '', $v);
        };
        $total = null;
        foreach (['grand total', 'total bayar', 'total belanja', 'jumlah bayar', 'total', 'jumlah', 'tagihan', 'amount'] as $label) {
            $hit = $lines->first(fn ($l) => Str::contains(strtolower($l), $label) && ! Str::contains(strtolower($l), ['sub total', 'subtotal', 'total item', 'total qty', 'kembali']));
            if ($hit && ($v = $amountIn($hit))) {
                $total = $v;
                break;
            }
        }
        $allAmounts = $lines->map($amountIn)->filter();
        $total ??= $allAmounts->max();

        // Pajak
        $taxLine = $lines->first(fn ($l) => preg_match('/\b(ppn|pajak|tax|pb1)\b/i', $l));
        $tax = $taxLine ? $amountIn($taxLine) : null;

        // Item: baris dengan teks + harga, bukan baris label
        $items = $lines->filter(fn ($l) => preg_match('/[A-Za-z]{3,}/', $l) && $amountIn($l) && ! preg_match('/(total|jumlah|bayar|tunai|cash|kembali|ppn|pajak|diskon|change|debit|kredit|npwp|telp|tgl|tanggal|jam|kasir|struk|no\.?\s*trx)/i', $l)
                && ! preg_match('/\d{1,4}[\/\-.]\d{1,2}[\/\-.]\d{2,4}/', $l))
            ->map(function ($l) use ($amountIn) {
                $name = trim(preg_replace('/(rp\.?\s*)?[\d.,]+\s*$/i', '', $l));
                $qty = preg_match('/\b(\d+)\s*[xX@]/', $l, $q) ? (int) $q[1] : 1;

                return ['name' => Str::limit(trim(preg_replace('/\b\d+\s*[xX@].*$/', '', $name)) ?: $name, 40), 'qty' => $qty, 'price' => $amountIn($l)];
            })->take(30)->values()->all();

        // Metode pembayaran
        $lower = strtolower($text);
        $pm = match (true) {
            Str::contains($lower, ['qris']) => 'qris',
            Str::contains($lower, ['gopay', 'ovo', 'dana', 'shopeepay', 'linkaja']) => 'ewallet',
            Str::contains($lower, ['kredit', 'credit', 'visa', 'mastercard']) => 'credit_card',
            Str::contains($lower, ['debit', 'edc', 'bca card', 'mandiri debit']) => 'debit',
            Str::contains($lower, ['tunai', 'cash']) => 'cash',
            default => 'cash',
        };

        return $this->normalize([
            'merchant' => $merchant, 'date' => $date, 'total' => $total, 'tax' => $tax,
            'payment_method' => $pm, 'items' => $items, 'category' => null, 'engine' => 'ocr',
        ]);
    }

    private function normalize(array $d): array
    {
        $catName = $d['category'] ?? $this->guessCategory(($d['merchant'] ?? '').' '.collect($d['items'] ?? [])->pluck('name')->implode(' '));
        $cat = $catName ? $this->user->categories()->where('type', 'expense')->where('name', 'like', $catName)->first() : null;

        return [
            'merchant' => Str::limit((string) ($d['merchant'] ?? 'Struk Belanja'), 80, ''),
            'date' => $d['date'] ?: today()->toDateString(),
            'total' => (float) ($d['total'] ?? 0),
            'tax' => $d['tax'] ? (float) $d['tax'] : null,
            'payment_method' => $d['payment_method'] ?: 'cash',
            'items' => array_values($d['items'] ?? []),
            'category_id' => $cat?->id,
            'category_name' => $cat?->name,
            'engine' => $d['engine'],
        ];
    }

    private function guessCategory(string $text): ?string
    {
        $t = strtolower($text);
        foreach (self::CATEGORY_HINTS as $cat => $words) {
            if (Str::contains($t, $words)) {
                return $cat;
            }
        }

        return 'Operasional';
    }
}
