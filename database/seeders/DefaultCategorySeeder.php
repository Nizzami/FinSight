<?php

namespace Database\Seeders;

use App\Models\User;

class DefaultCategorySeeder
{
    public const INCOME = [
        ['Penjualan', '#10b981', '🛒'],
        ['Pendapatan Jasa', '#06b6d4', '💼'],
        ['Pendapatan Lain', '#84cc16', '✨'],
        ['Bunga & Investasi', '#14b8a6', '📈'],
        ['Modal / Pinjaman', '#22c55e', '🏛️'],
    ];

    public const EXPENSE = [
        ['Gaji & Tunjangan', '#6366f1', '👥'],
        ['Operasional', '#f59e0b', '⚙️'],
        ['Pemasaran', '#ec4899', '📣'],
        ['Langganan Software', '#8b5cf6', '💻'],
        ['Sewa Kantor', '#0ea5e9', '🏢'],
        ['Utilitas', '#eab308', '💡'],
        ['Transportasi', '#f97316', '🚗'],
        ['Konsumsi', '#ef4444', '🍱'],
        ['Pajak', '#64748b', '🧾'],
        ['Perlengkapan', '#a855f7', '📦'],
        ['Pembayaran Utang', '#475569', '💳'],
        ['Investasi Aset', '#0d9488', '🖥️'],
        ['Lain-lain', '#94a3b8', '•'],
    ];

    public static function seedFor(User $user): void
    {
        foreach (self::INCOME as [$n, $c, $i]) {
            $user->categories()->firstOrCreate(['name' => $n, 'type' => 'income'], ['color' => $c, 'icon' => $i]);
        }
        foreach (self::EXPENSE as [$n, $c, $i]) {
            $user->categories()->firstOrCreate(['name' => $n, 'type' => 'expense'], ['color' => $c, 'icon' => $i]);
        }
    }
}
