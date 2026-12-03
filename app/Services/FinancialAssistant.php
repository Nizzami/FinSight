<?php

namespace App\Services;

use App\Models\RecurringTransaction;
use App\Models\User;
use Illuminate\Support\Str;

/**
 * AI Financial Assistant.
 * - Mesin analitik lokal (selalu tersedia): insight, rekomendasi penghematan, proyeksi, tanya-jawab berbasis data.
 * - Bila GEMINI_API_KEY diisi: narasi & jawaban chat dihasilkan LLM menggunakan konteks data aktual yang sama.
 */
class FinancialAssistant
{
    private FinanceService $fs;

    public function __construct(public User $user)
    {
        $this->fs = new FinanceService($user);
    }

    /** Konteks data ringkas (dipakai mesin lokal & dikirim ke LLM). */
    public function context(): array
    {
        $mStart = now()->startOfMonth();
        $mEnd = now()->endOfMonth();
        $prev = now()->subMonthNoOverflow();
        $cur = $this->fs->summary($mStart, now());
        $last = $this->fs->summary($prev->copy()->startOfMonth(), $prev->copy()->endOfMonth());
        $daysPassed = now()->day;
        $daysInMonth = now()->daysInMonth;

        $recurringMonthly = $this->user->recurringTransactions()->where('is_active', true)->where('type', 'expense')->get()
            ->sum(fn (RecurringTransaction $r) => $r->monthlyEquivalent());

        return [
            'today' => now()->toDateString(),
            'total_balance' => $this->fs->totalBalance(),
            'accounts' => $this->fs->accountBalances()->map(fn ($a) => ['name' => $a->name, 'type' => $a->type, 'balance' => $a->current_balance])->values()->all(),
            'this_month' => $cur,
            'last_month' => $last,
            'forecast_month_end' => [
                'expense' => round($this->fs->projectExpense(null, $mStart, $mEnd)),
                // pemasukan: ekstrapolasi setelah ≥7 hari, sebelum itu pakai realisasi bulan lalu
                'income' => round($daysPassed >= 7 ? $cur['income'] / $daysPassed * $daysInMonth : max($cur['income'], $last['income'])),
            ],
            'history' => $this->fs->monthlyHistory(6)->map(fn ($m) => ['month' => $m['month'], 'income' => $m['income'], 'expense' => $m['expense'], 'profit' => $m['profit']])->all(),
            'top_expense_categories_3m' => $this->fs->categoryBreakdown(now()->subMonths(3)->startOfMonth(), now())->take(8)->map(fn ($c) => ['name' => $c['name'], 'total' => $c['total'], 'percent' => $c['percent']])->all(),
            'top_expense_this_month' => $this->fs->categoryBreakdown($mStart, $mEnd)->take(8)->map(fn ($c) => ['name' => $c['name'], 'total' => $c['total'], 'percent' => $c['percent']])->all(),
            'budgets' => $this->fs->budgetStatus()->map(fn ($b) => ['category' => $b['budget']->category->name, 'limit' => $b['budget']->amount, 'spent' => $b['spent'], 'percent' => $b['percent'], 'projected' => round($b['projected'])])->all(),
            'debts' => collect($this->fs->debtSummary())->except('upcoming')->all(),
            'recurring_expense_monthly' => round($recurringMonthly),
            'health' => $this->fs->healthScore(),
            'anomalies' => (new AnomalyDetector($this->user))->detect(30)->take(8)->map(fn ($a) => ['title' => $a['title'], 'detail' => $a['message'], 'severity' => $a['severity']])->all(),
        ];
    }

    /** Insight terstruktur untuk halaman AI. */
    public function insights(): array
    {
        $ctx = $this->context();
        $cards = [];
        $cur = $ctx['this_month'];
        $last = $ctx['last_month'];
        $fc = $ctx['forecast_month_end'];
        $h = $ctx['health'];

        // Proyeksi akhir bulan
        if ($last['expense'] > 0 && $fc['expense'] > $last['expense'] * 1.1) {
            $cards[] = ['level' => 'warning', 'icon' => '📊', 'title' => 'Proyeksi pengeluaran naik',
                'body' => sprintf('Dengan laju saat ini, pengeluaran bulan ini diproyeksikan Rp %s — %d%% di atas bulan lalu (Rp %s).',
                    $this->rp($fc['expense']), round(($fc['expense'] / $last['expense'] - 1) * 100), $this->rp($last['expense']))];
        }

        // Budget
        foreach ($ctx['budgets'] as $b) {
            if ($b['percent'] >= 100) {
                $cards[] = ['level' => 'danger', 'icon' => '🚨', 'title' => "Anggaran {$b['category']} terlampaui",
                    'body' => sprintf('Terpakai Rp %s dari Rp %s (%s%%). Tahan pengeluaran non-esensial di kategori ini hingga akhir periode.', $this->rp($b['spent']), $this->rp($b['limit']), $b['percent'])];
            } elseif ($b['projected'] > $b['limit'] && $b['percent'] < 100) {
                $cards[] = ['level' => 'warning', 'icon' => '⏳', 'title' => "{$b['category']} diprediksi melewati anggaran",
                    'body' => sprintf('Saat ini %s%%, proyeksi akhir periode Rp %s vs anggaran Rp %s.', $b['percent'], $this->rp($b['projected']), $this->rp($b['limit']))];
            }
        }

        // Runway
        if ($h['runway'] < 3) {
            $cards[] = ['level' => 'danger', 'icon' => '🛟', 'title' => 'Cadangan kas tipis',
                'body' => sprintf('Saldo hanya cukup untuk ±%s bulan operasional (rata-rata biaya Rp %s/bulan). Idealnya 3–6 bulan.', $h['runway'], $this->rp($h['avg_monthly_expense']))];
        }

        // Piutang
        if ($ctx['debts']['overdue_receivable'] > 0) {
            $cards[] = ['level' => 'warning', 'icon' => '📨', 'title' => 'Tagih piutang yang telat',
                'body' => sprintf('Ada Rp %s piutang klien yang sudah lewat jatuh tempo. Menagihnya akan langsung memperkuat arus kas.', $this->rp($ctx['debts']['overdue_receivable']))];
        }

        // Anomali
        foreach (array_slice($ctx['anomalies'], 0, 3) as $a) {
            $cards[] = ['level' => $a['severity'], 'icon' => '🔍', 'title' => $a['title'], 'body' => $a['detail']];
        }

        if ($cur['profit'] > 0 && $last['profit'] > 0 && $cur['profit'] > $last['profit']) {
            $cards[] = ['level' => 'success', 'icon' => '🚀', 'title' => 'Profit bulan berjalan sudah melampaui bulan lalu',
                'body' => sprintf('Laba bersih Rp %s vs Rp %s bulan lalu. Pertimbangkan menyisihkan sebagian ke dana darurat/investasi.', $this->rp($cur['profit']), $this->rp($last['profit']))];
        }

        return [
            'cards' => $cards,
            'savings' => $this->savingsRecommendations($ctx),
            'context' => $ctx,
        ];
    }

    /** Rekomendasi penghematan konkret dengan estimasi nominal. */
    public function savingsRecommendations(?array $ctx = null): array
    {
        $ctx ??= $this->context();
        $recs = [];
        $hist = collect($ctx['top_expense_categories_3m']);

        // Langganan / recurring
        $subs = $this->user->recurringTransactions()->with('category')->where('is_active', true)->where('type', 'expense')->get()
            ->filter(fn ($r) => Str::contains(strtolower(($r->category->name ?? '').' '.$r->description), ['langganan', 'software', 'subscription', 'saas', 'cloud', 'lisensi']));
        if ($subs->count() >= 2) {
            $total = $subs->sum(fn ($r) => $r->monthlyEquivalent());
            $recs[] = ['title' => 'Audit langganan software', 'saving' => round($total * 0.2),
                'body' => sprintf('Ada %d langganan aktif (Rp %s/bulan): %s. Hapus seat yang tidak terpakai atau pindah ke paket tahunan (biasanya hemat 15–20%%).',
                    $subs->count(), $this->rp($total), $subs->pluck('description')->take(5)->implode(', '))];
        }

        // Kategori dengan kenaikan tren
        $history = $this->fs->monthlyHistory(3);
        foreach ($hist->take(5) as $c) {
            $name = strtolower($c['name']);
            $monthly = $c['total'] / 3;
            $tip = match (true) {
                Str::contains($name, ['pemasaran', 'marketing', 'iklan', 'ads']) => ['Optimalkan belanja iklan', 0.15, 'Alihkan 15% anggaran dari channel dengan CAC tertinggi ke channel berkonversi terbaik; ukur ROAS per kampanye.'],
                Str::contains($name, ['operasional', 'utilitas', 'listrik']) => ['Efisiensi operasional', 0.08, 'Negosiasi ulang kontrak vendor, gabungkan pembelian, dan pantau pemakaian listrik/internet.'],
                Str::contains($name, ['makan', 'konsumsi', 'entertain']) => ['Batasi konsumsi & entertainment', 0.25, 'Tetapkan plafon per acara dan wajibkan approval untuk entertainment klien.'],
                Str::contains($name, ['transport', 'perjalanan', 'travel']) => ['Kebijakan perjalanan dinas', 0.15, 'Pesan tiket lebih awal, gunakan meeting online bila memungkinkan.'],
                Str::contains($name, ['atk', 'perlengkapan', 'supplies']) => ['Pengadaan terpusat', 0.1, 'Beli dalam jumlah besar per kuartal untuk diskon volume.'],
                default => null,
            };
            if ($tip && $monthly > 0) {
                $recs[] = ['title' => $tip[0], 'saving' => round($monthly * $tip[1]),
                    'body' => sprintf('%s rata-rata Rp %s/bulan (%s%% dari total pengeluaran). %s', $c['name'], $this->rp($monthly), $c['percent'], $tip[2])];
            }
        }

        // Biaya admin / bunga
        $fees = $this->user->transactions()->where('type', 'expense')->where('date', '>=', now()->subMonths(3)->toDateString())
            ->where(fn ($q) => $q->where('description', 'like', '%admin%')->orWhere('description', 'like', '%bunga%')->orWhere('description', 'like', '%denda%'))->sum('amount');
        if ($fees > 0) {
            $recs[] = ['title' => 'Kurangi biaya admin, bunga & denda', 'saving' => round($fees / 3),
                'body' => sprintf('Rp %s habis untuk biaya admin/bunga/denda dalam 3 bulan. Bayar tagihan sebelum jatuh tempo dan konsolidasikan rekening.', $this->rp($fees))];
        }

        if (($ctx['health']['savings_rate'] ?? 0) < 20 && $ctx['this_month']['income'] > 0) {
            $recs[] = ['title' => 'Terapkan "pay yourself first"', 'saving' => round($ctx['health']['avg_monthly_income'] * 0.1),
                'body' => 'Margin bersih di bawah 20%. Otomatiskan transfer 10% pemasukan ke rekening tabungan/dana darurat di awal bulan melalui transaksi berulang.'];
        }

        return collect($recs)->sortByDesc('saving')->values()->all();
    }

    /** Narasi ringkas (Gemini jika tersedia). */
    public function narrative(array $ctx): string
    {
        if (GeminiClient::enabled()) {
            $text = (new GeminiClient)->generate([['text' => 'Data keuangan (JSON): '.json_encode($ctx)."\n\nBuat ringkasan eksekutif kondisi keuangan dalam 4-6 kalimat Bahasa Indonesia, sebut angka penting, risiko utama, dan 3 langkah prioritas."]], $this->systemPrompt());
            if ($text) {
                return $text;
            }
        }

        $cur = $ctx['this_month'];
        $last = $ctx['last_month'];
        $h = $ctx['health'];
        $top = $ctx['top_expense_this_month'][0] ?? null;
        $chg = FinanceService::change($cur['expense'], $last['expense']);

        $s = sprintf('Skor kesehatan keuangan Anda %d/100 (%s). Total saldo seluruh rekening Rp %s dengan runway ±%s bulan. ',
            $h['score'], $h['label'], $this->rp($ctx['total_balance']), $h['runway']);
        $s .= sprintf('Bulan ini pemasukan Rp %s dan pengeluaran Rp %s, menghasilkan %s Rp %s. ',
            $this->rp($cur['income']), $this->rp($cur['expense']), $cur['profit'] >= 0 ? 'profit' : 'defisit', $this->rp(abs($cur['profit'])));
        if ($top) {
            $s .= sprintf('Pos pengeluaran terbesar adalah %s (%s%%). ', $top['name'], $top['percent']);
        }
        $s .= sprintf('Proyeksi pengeluaran akhir bulan Rp %s', $this->rp($ctx['forecast_month_end']['expense']));
        $s .= $chg !== null ? sprintf(' (bulan lalu Rp %s).', $this->rp($last['expense'])) : '.';
        if (count($ctx['anomalies'])) {
            $s .= sprintf(' Terdeteksi %d pola transaksi tidak biasa yang perlu ditinjau.', count($ctx['anomalies']));
        }

        return $s;
    }

    /** Tanya-jawab. */
    public function ask(string $question, array $history = []): array
    {
        $ctx = $this->context();

        if (GeminiClient::enabled()) {
            $conv = collect($history)->take(-6)->map(fn ($m) => ($m['role'] === 'user' ? 'User: ' : 'Asisten: ').$m['content'])->implode("\n");
            $text = (new GeminiClient)->generate([['text' => "DATA KEUANGAN AKTUAL (JSON):\n".json_encode($ctx)."\n\nRIWAYAT:\n{$conv}\n\nPERTANYAAN: {$question}"]], $this->systemPrompt());
            if ($text) {
                return ['answer' => $text, 'engine' => 'gemini'];
            }
        }

        return ['answer' => $this->localAnswer(strtolower($question), $ctx), 'engine' => 'local'];
    }

    private function localAnswer(string $q, array $ctx): string
    {
        $has = fn (array $w) => Str::contains($q, $w);
        $cur = $ctx['this_month'];

        if ($has(['hemat', 'penghematan', 'kurangi', 'efisien', 'saran', 'rekomendasi'])) {
            $recs = $this->savingsRecommendations($ctx);
            if (! $recs) {
                return 'Pengeluaran Anda sudah cukup efisien berdasarkan data 3 bulan terakhir. Pertahankan disiplin anggaran.';
            }
            $total = collect($recs)->sum('saving');
            $lines = collect($recs)->take(5)->map(fn ($r, $i) => ($i + 1).". **{$r['title']}** (potensi Rp ".$this->rp($r['saving'])."/bln) — {$r['body']}")->implode("\n");

            return "Berikut rekomendasi penghematan berdasarkan data aktual Anda (total potensi ±Rp {$this->rp($total)}/bulan):\n\n{$lines}";
        }
        if ($has(['terbesar', 'paling besar', 'boros', 'kategori', 'habis untuk'])) {
            $lines = collect($ctx['top_expense_this_month'])->take(5)->map(fn ($c, $i) => ($i + 1).". {$c['name']}: Rp {$this->rp($c['total'])} ({$c['percent']}%)")->implode("\n");

            return $lines ? "Pengeluaran terbesar bulan ini:\n\n{$lines}" : 'Belum ada pengeluaran tercatat bulan ini.';
        }
        if ($has(['anomali', 'aneh', 'mencurigakan', 'tidak biasa', 'ganda', 'double'])) {
            if (! $ctx['anomalies']) {
                return '✅ Tidak ada anomali terdeteksi dalam 30 hari terakhir.';
            }

            return "Saya menemukan beberapa transaksi tidak biasa:\n\n".collect($ctx['anomalies'])->map(fn ($a) => "- **{$a['title']}** — {$a['detail']}")->implode("\n");
        }
        if ($has(['anggaran', 'budget'])) {
            if (! $ctx['budgets']) {
                return 'Anda belum membuat anggaran. Buka menu Budgeting untuk menentukan batas per kategori.';
            }

            return "Status anggaran saat ini:\n\n".collect($ctx['budgets'])->map(fn ($b) => sprintf('- %s: %s%% terpakai (Rp %s / Rp %s), proyeksi Rp %s %s', $b['category'], $b['percent'], $this->rp($b['spent']), $this->rp($b['limit']), $this->rp($b['projected']), $b['projected'] > $b['limit'] ? '⚠️' : '✅'))->implode("\n");
        }
        if ($has(['utang', 'piutang', 'tagihan', 'jatuh tempo'])) {
            $d = $ctx['debts'];

            return sprintf("Ringkasan utang-piutang:\n\n- Piutang belum tertagih: Rp %s (lewat jatuh tempo Rp %s)\n- Utang belum dibayar: Rp %s (lewat jatuh tempo Rp %s)\n- Posisi bersih: Rp %s",
                $this->rp($d['receivable']), $this->rp($d['overdue_receivable']), $this->rp($d['payable']), $this->rp($d['overdue_payable']), $this->rp($d['receivable'] - $d['payable']));
        }
        if ($has(['proyeksi', 'prediksi', 'forecast', 'akhir bulan'])) {
            $fc = $ctx['forecast_month_end'];

            return sprintf("Proyeksi akhir bulan dengan laju saat ini:\n\n- Pemasukan: Rp %s\n- Pengeluaran: Rp %s\n- Estimasi profit: Rp %s\n- Biaya rutin terjadwal: Rp %s/bulan",
                $this->rp($fc['income']), $this->rp($fc['expense']), $this->rp($fc['income'] - $fc['expense']), $this->rp($ctx['recurring_expense_monthly']));
        }
        if ($has(['saldo', 'kas', 'rekening', 'uang'])) {
            return sprintf("Total saldo: **Rp %s**\n\n%s", $this->rp($ctx['total_balance']),
                collect($ctx['accounts'])->map(fn ($a) => "- {$a['name']}: Rp {$this->rp($a['balance'])}")->implode("\n"));
        }
        if ($has(['profit', 'laba', 'untung', 'rugi'])) {
            return "Riwayat profit 6 bulan:\n\n".collect($ctx['history'])->map(fn ($m) => sprintf('- %s: Rp %s %s', $m['month'], $this->rp($m['profit']), $m['profit'] >= 0 ? '🟢' : '🔴'))->implode("\n");
        }
        if ($has(['sehat', 'kesehatan', 'kondisi', 'skor'])) {
            $h = $ctx['health'];

            return sprintf("Skor kesehatan: **%d/100 (%s)**\n\n- Runway kas: %s bulan\n- Margin bersih: %s%%\n- Rasio likuiditas: %s×\n- Anggaran on-track: %s%%",
                $h['score'], $h['label'], $h['runway'], $h['savings_rate'], $h['liquidity'], $h['budget_ok']);
        }

        return $this->narrative($ctx)."\n\nAnda bisa bertanya misalnya: *\"di mana saya bisa berhemat?\"*, *\"pengeluaran terbesar?\"*, *\"ada anomali?\"*, *\"status anggaran\"*, *\"proyeksi akhir bulan\"*, atau *\"utang piutang\"*.";
    }

    private function systemPrompt(): string
    {
        return 'Anda adalah AI Financial Assistant untuk dashboard keuangan bisnis di Indonesia. Jawab dalam Bahasa Indonesia, ringkas, berbasis HANYA pada data JSON yang diberikan, gunakan format Rupiah (Rp 1.234.567), dan berikan rekomendasi yang dapat ditindaklanjuti. Gunakan markdown sederhana (bullet, bold). Jangan mengarang angka.';
    }

    private function rp(float $v): string
    {
        return number_format($v, 0, ',', '.');
    }
}
