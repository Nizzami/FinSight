<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Deteksi anomali berbasis statistik (tanpa API eksternal):
 *  1. Transaksi tunggal yang jauh di atas kebiasaan kategorinya (z-score / IQR).
 *  2. Kategori yang melonjak dibanding rata-rata 3 bulan sebelumnya.
 *  3. Transaksi duplikat (nominal + deskripsi sama dalam 3 hari).
 *  4. Pengeluaran baru yang belum pernah muncul (vendor/langganan baru bernilai besar).
 */
class AnomalyDetector
{
    public function __construct(public User $user) {}

    public function detect(int $days = 30): Collection
    {
        $since = now()->subDays($days)->startOfDay();
        $history = $this->user->transactions()->with('category')
            ->where('type', 'expense')
            ->where('date', '>=', now()->subMonths(6)->startOfMonth()->toDateString())
            ->get();

        $recent = $history->filter(fn (Transaction $t) => $t->date->gte($since));
        $out = collect();

        // 1. outlier per kategori
        $byCat = $history->groupBy('category_id');
        foreach ($recent as $t) {
            $peers = $byCat->get($t->category_id, collect())->where('id', '!=', $t->id)->pluck('amount');
            if ($peers->count() < 4) {
                continue;
            }
            $mean = $peers->avg();
            $std = sqrt($peers->map(fn ($v) => ($v - $mean) ** 2)->avg());
            $z = $std > 0 ? ($t->amount - $mean) / $std : 0;
            if ($z >= 2.5 && $t->amount > $mean * 1.8) {
                $out->push([
                    'type' => 'outlier', 'severity' => $z >= 4 ? 'danger' : 'warning',
                    'title' => 'Transaksi tidak biasa: '.$t->description,
                    'message' => sprintf('Rp %s di kategori %s, %.1f× lebih besar dari rata-rata (Rp %s).',
                        number_format($t->amount, 0, ',', '.'), $t->category->name ?? 'Tanpa Kategori',
                        $t->amount / max(1, $mean), number_format($mean, 0, ',', '.')),
                    'transaction_id' => $t->id, 'date' => $t->date->toDateString(), 'amount' => $t->amount,
                ]);
            }
        }

        // 2. lonjakan kategori bulan ini vs rata-rata 3 bulan
        $thisMonth = now()->startOfMonth();
        $dayFactor = now()->day / now()->daysInMonth; // normalisasi bulan berjalan
        $variable = $history->whereNull('recurring_transaction_id'); // biaya tetap terjadwal bukan anomali
        $cur = $variable->filter(fn ($t) => $t->date->gte($thisMonth))->groupBy('category_id');
        $prev = $variable->filter(fn ($t) => $t->date->lt($thisMonth) && $t->date->gte($thisMonth->copy()->subMonths(3)))->groupBy('category_id');
        foreach ($cur as $catId => $items) {
            $now = $items->sum('amount');
            $avg = ($prev->get($catId, collect())->sum('amount')) / 3;
            $expectedSoFar = $avg * max(0.5, $dayFactor);
            if ($avg > 0 && $now > $expectedSoFar * 1.5 && $now - $expectedSoFar > 500000) {
                $name = $items->first()->category->name ?? 'Tanpa Kategori';
                $out->push([
                    'type' => 'spike', 'severity' => $now > $avg ? 'danger' : 'warning',
                    'title' => "Lonjakan pengeluaran {$name}",
                    'message' => sprintf('Bulan ini sudah Rp %s, sementara rata-rata 3 bulan terakhir Rp %s/bulan (+%d%% dari pola normal).',
                        number_format($now, 0, ',', '.'), number_format($avg, 0, ',', '.'), round(($now / $expectedSoFar - 1) * 100)),
                    'category_id' => $catId, 'amount' => $now,
                ]);
            }
        }

        // 3. duplikat
        $sorted = $recent->sortBy('date')->values();
        foreach ($sorted as $i => $a) {
            for ($j = $i + 1; $j < $sorted->count(); $j++) {
                $b = $sorted[$j];
                if ($b->date->diffInDays($a->date) > 3) {
                    break;
                }
                if ($a->amount == $b->amount && strtolower(trim($a->description)) === strtolower(trim($b->description)) && $a->account_id === $b->account_id && ! $a->recurring_transaction_id) {
                    $out->push([
                        'type' => 'duplicate', 'severity' => 'warning',
                        'title' => 'Kemungkinan transaksi ganda',
                        'message' => sprintf('"%s" Rp %s tercatat 2× (%s dan %s). Periksa apakah ini double charge.',
                            $a->description, number_format($a->amount, 0, ',', '.'), $a->date->format('d/m'), $b->date->format('d/m')),
                        'transaction_id' => $b->id, 'amount' => $b->amount,
                    ]);
                }
            }
        }

        // 4. pengeluaran besar dari deskripsi baru
        $older = $history->filter(fn ($t) => $t->date->lt($since))->map(fn ($t) => strtolower(trim($t->description)))->unique();
        $median = $history->pluck('amount')->median() ?: 0;
        foreach ($recent as $t) {
            if ($median > 0 && $t->amount > $median * 5 && ! $older->contains(strtolower(trim($t->description))) && ! $out->firstWhere('transaction_id', $t->id)) {
                $out->push([
                    'type' => 'new_vendor', 'severity' => 'info',
                    'title' => 'Pengeluaran besar baru: '.$t->description,
                    'message' => sprintf('Rp %s ke penerima/keperluan yang belum pernah tercatat sebelumnya.', number_format($t->amount, 0, ',', '.')),
                    'transaction_id' => $t->id, 'amount' => $t->amount,
                ]);
            }
        }

        $rank = ['danger' => 0, 'warning' => 1, 'info' => 2];

        return $out->sortBy(fn ($a) => $rank[$a['severity']].'-'.str_pad((string) (PHP_INT_MAX - (int) ($a['amount'] ?? 0)), 20, '0', STR_PAD_LEFT))->values();
    }
}
