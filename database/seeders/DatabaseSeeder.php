<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\User;
use App\Services\AlertService;
use App\Services\RecurringProcessor;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(42);
        $user = User::updateOrCreate(['email' => 'demo@finsight.test'], [
            'name' => 'Demo Owner', 'company_name' => 'PT Kreasi Digital Nusantara', 'password' => 'password',
        ]);
        DefaultCategorySeeder::seedFor($user);
        $cat = $user->categories()->get()->keyBy('name');

        $bca = $user->accounts()->create(['name' => 'BCA Operasional', 'type' => 'bank', 'institution' => 'BCA', 'account_number' => '****4821', 'opening_balance' => 185000000, 'low_balance_threshold' => 25000000, 'color' => '#2563eb']);
        $mandiri = $user->accounts()->create(['name' => 'Mandiri Payroll', 'type' => 'bank', 'institution' => 'Mandiri', 'account_number' => '****0917', 'opening_balance' => 60000000, 'low_balance_threshold' => 10000000, 'color' => '#f59e0b']);
        $kas = $user->accounts()->create(['name' => 'Kas Kecil', 'type' => 'cash', 'opening_balance' => 5000000, 'low_balance_threshold' => 1000000, 'color' => '#10b981']);
        $gopay = $user->accounts()->create(['name' => 'GoPay Bisnis', 'type' => 'ewallet', 'institution' => 'GoPay', 'opening_balance' => 1500000, 'color' => '#06b6d4']);
        $inv = $user->accounts()->create(['name' => 'Reksa Dana Pasar Uang', 'type' => 'investment', 'institution' => 'Bibit', 'opening_balance' => 50000000, 'color' => '#8b5cf6']);
        $cc = $user->accounts()->create(['name' => 'Kartu Kredit Corporate', 'type' => 'credit', 'institution' => 'BNI', 'opening_balance' => 0, 'color' => '#ef4444']);

        $start = now()->subMonths(11)->startOfMonth();
        $tx = function (array $d) use ($user) {
            if (Carbon::parse($d['date'])->isFuture()) {
                return;
            }
            Transaction::create($d + ['user_id' => $user->id, 'payment_method' => 'transfer']);
        };

        $clients = ['PT Sinar Jaya', 'CV Maju Bersama', 'Toko Berkah Online', 'PT Global Logistik', 'Klinik Sehat Sentosa', 'Startup Kopi Kita', 'Hotel Nusa Indah', 'PT Agro Lestari'];
        $products = ['Paket Website Company Profile', 'Retainer Social Media', 'Aplikasi Mobile', 'Maintenance Sistem', 'Konsultasi Digital', 'Desain Branding'];

        for ($m = 0; $m < 12; $m++) {
            $month = $start->copy()->addMonths($m);
            $growth = 1 + $m * 0.035;
            $isCurrent = $month->isSameMonth(now());
            $maxDay = $isCurrent ? now()->day : $month->daysInMonth; // bulan berjalan: hanya sampai hari ini
            $scale = $isCurrent ? max(0.25, now()->day / $month->daysInMonth) : 1;
            $rd = fn () => $month->copy()->addDays(mt_rand(0, $maxDay - 1))->toDateString();

            // Pemasukan jasa (4-7 invoice/bulan)
            for ($i = 0, $n = max(1, (int) round(mt_rand(4, 6) * $scale)); $i < $n; $i++) {
                $tx(['account_id' => $bca->id, 'category_id' => $cat['Pendapatan Jasa']->id, 'type' => 'income',
                    'amount' => round(mt_rand(10, 36) * 1000000 * $growth, -5), 'date' => $rd(),
                    'description' => $products[array_rand($products)].' — '.$clients[array_rand($clients)], 'reference' => 'INV/'.$month->format('Ym').'/'.str_pad($i + 1, 3, '0', STR_PAD_LEFT)]);
            }
            // Penjualan produk digital (harian kecil via e-wallet)
            for ($i = 0, $n = max(1, (int) round(mt_rand(6, 12) * $scale)); $i < $n; $i++) {
                $tx(['account_id' => $gopay->id, 'category_id' => $cat['Penjualan']->id, 'type' => 'income', 'payment_method' => 'qris',
                    'amount' => round(mt_rand(150, 900) * 1000, -3), 'date' => $rd(),
                    'description' => 'Penjualan template & e-book']);
            }
            // Bunga reksa dana
            $tx(['account_id' => $inv->id, 'category_id' => $cat['Bunga & Investasi']->id, 'type' => 'income', 'amount' => 210000 + $m * 4000, 'date' => $month->copy()->endOfMonth()->toDateString(), 'description' => 'Imbal hasil reksa dana pasar uang']);

            // Transfer ke payroll sebelum gajian
            $tx(['account_id' => $bca->id, 'to_account_id' => $mandiri->id, 'type' => 'transfer', 'amount' => 70000000, 'date' => $month->copy()->day(24)->toDateString(), 'description' => 'Top-up rekening payroll']);
            // Isi kas kecil
            $tx(['account_id' => $bca->id, 'to_account_id' => $kas->id, 'type' => 'transfer', 'amount' => 3000000, 'date' => $month->copy()->day(2)->toDateString(), 'description' => 'Pengisian kas kecil']);

            // Operasional variabel
            for ($i = 0, $n = max(2, (int) round(mt_rand(5, 9) * $scale)); $i < $n; $i++) {
                $items = [['Konsumsi', 'Makan siang tim', 150, 650, $kas, 'cash'], ['Transportasi', 'Bensin & parkir', 100, 450, $kas, 'cash'], ['Transportasi', 'Grab ke klien', 60, 180, $gopay, 'ewallet'], ['Perlengkapan', 'ATK & printer', 120, 900, $kas, 'cash'], ['Operasional', 'Kebutuhan pantry', 200, 800, $kas, 'cash'], ['Konsumsi', 'Meeting klien di cafe', 250, 900, $gopay, 'qris']];
                [$c, $d, $lo, $hi, $acc, $pm] = $items[array_rand($items)];
                $tx(['account_id' => $acc->id, 'category_id' => $cat[$c]->id, 'type' => 'expense', 'payment_method' => $pm,
                    'amount' => mt_rand($lo, $hi) * 1000, 'date' => $rd(), 'description' => $d]);
            }
            // Pemasaran
            $ads = round(mt_rand(6, 11) * 1000000 * ($isCurrent ? 2.4 : 1), -4); // lonjakan bulan berjalan
            $tx(['account_id' => $cc->id, 'category_id' => $cat['Pemasaran']->id, 'type' => 'expense', 'payment_method' => 'credit_card', 'amount' => round($ads * 0.6, -3), 'date' => $month->copy()->day(5)->toDateString(), 'description' => 'Meta Ads campaign']);
            $tx(['account_id' => $cc->id, 'category_id' => $cat['Pemasaran']->id, 'type' => 'expense', 'payment_method' => 'credit_card', 'amount' => round($ads * 0.4, -3), 'date' => $month->copy()->day(min(18, now()->day))->toDateString(), 'description' => 'Google Ads campaign']);
            // Bayar tagihan kartu kredit
            $tx(['account_id' => $bca->id, 'to_account_id' => $cc->id, 'type' => 'transfer', 'amount' => round($ads, -3) + 5500000, 'date' => $month->copy()->day(min(25, $month->daysInMonth))->toDateString(), 'description' => 'Pembayaran tagihan kartu kredit']);
            // Biaya admin bank
            $tx(['account_id' => $bca->id, 'category_id' => $cat['Lain-lain']->id, 'type' => 'expense', 'amount' => 30000, 'date' => $month->copy()->endOfMonth()->toDateString(), 'description' => 'Biaya admin bank', 'payment_method' => 'other']);
            // Pajak triwulan
            if ($m % 3 === 2) {
                $tx(['account_id' => $bca->id, 'category_id' => $cat['Pajak']->id, 'type' => 'expense', 'amount' => round(mt_rand(6, 9) * 1000000, -5), 'date' => $month->copy()->day(15)->toDateString(), 'description' => 'Setoran PPh & PPN', 'payment_method' => 'virtual_account']);
            }
        }

        // Anomali sengaja (untuk demo AI): pembelian besar & transaksi ganda
        $tx(['account_id' => $bca->id, 'category_id' => $cat['Perlengkapan']->id, 'type' => 'expense', 'amount' => 14750000, 'date' => now()->subDays(4)->toDateString(), 'description' => 'Pembelian kursi ergonomis & monitor', 'payment_method' => 'debit']);
        $tx(['account_id' => $gopay->id, 'category_id' => $cat['Konsumsi']->id, 'type' => 'expense', 'amount' => 685000, 'date' => now()->subDays(2)->toDateString(), 'description' => 'Catering rapat bulanan', 'payment_method' => 'ewallet']);
        $tx(['account_id' => $gopay->id, 'category_id' => $cat['Konsumsi']->id, 'type' => 'expense', 'amount' => 685000, 'date' => now()->subDays(1)->toDateString(), 'description' => 'Catering rapat bulanan', 'payment_method' => 'ewallet']);

        // Transaksi berulang (backfill 12 bulan otomatis via processor)
        $rec = fn (array $d) => $user->recurringTransactions()->create($d + ['interval' => 1, 'payment_method' => 'transfer', 'next_run_date' => $d['start_date']]);
        $rec(['account_id' => $mandiri->id, 'category_id' => $cat['Gaji & Tunjangan']->id, 'type' => 'expense', 'amount' => 68500000, 'description' => 'Gaji karyawan (12 orang)', 'frequency' => 'monthly', 'start_date' => $start->copy()->day(25)]);
        $rec(['account_id' => $bca->id, 'category_id' => $cat['Sewa Kantor']->id, 'type' => 'expense', 'amount' => 12000000, 'description' => 'Sewa kantor coworking', 'frequency' => 'monthly', 'start_date' => $start->copy()->day(1)]);
        $rec(['account_id' => $bca->id, 'category_id' => $cat['Utilitas']->id, 'type' => 'expense', 'amount' => 1850000, 'description' => 'Internet dedicated & listrik', 'frequency' => 'monthly', 'start_date' => $start->copy()->day(10), 'payment_method' => 'virtual_account']);
        $rec(['account_id' => $cc->id, 'category_id' => $cat['Langganan Software']->id, 'type' => 'expense', 'amount' => 2350000, 'description' => 'Google Workspace (12 seat)', 'frequency' => 'monthly', 'start_date' => $start->copy()->day(3), 'payment_method' => 'credit_card']);
        $rec(['account_id' => $cc->id, 'category_id' => $cat['Langganan Software']->id, 'type' => 'expense', 'amount' => 1450000, 'description' => 'Adobe Creative Cloud', 'frequency' => 'monthly', 'start_date' => $start->copy()->day(7), 'payment_method' => 'credit_card']);
        $rec(['account_id' => $cc->id, 'category_id' => $cat['Langganan Software']->id, 'type' => 'expense', 'amount' => 980000, 'description' => 'Figma Professional', 'frequency' => 'monthly', 'start_date' => $start->copy()->day(8), 'payment_method' => 'credit_card']);
        $rec(['account_id' => $cc->id, 'category_id' => $cat['Langganan Software']->id, 'type' => 'expense', 'amount' => 720000, 'description' => 'Slack Pro', 'frequency' => 'monthly', 'start_date' => $start->copy()->day(12), 'payment_method' => 'credit_card']);
        $rec(['account_id' => $bca->id, 'category_id' => $cat['Langganan Software']->id, 'type' => 'expense', 'amount' => 4200000, 'description' => 'AWS Cloud hosting', 'frequency' => 'monthly', 'start_date' => $start->copy()->day(4)]);
        $rec(['account_id' => $bca->id, 'category_id' => $cat['Pendapatan Jasa']->id, 'type' => 'income', 'amount' => 15000000, 'description' => 'Retainer bulanan — PT Sinar Jaya', 'frequency' => 'monthly', 'start_date' => $start->copy()->day(5)]);
        $rec(['account_id' => $bca->id, 'category_id' => $cat['Lain-lain']->id, 'type' => 'expense', 'amount' => 3500000, 'description' => 'Asuransi kesehatan karyawan', 'frequency' => 'yearly', 'start_date' => now()->addDays(20)]);
        (new RecurringProcessor)->run($user->id);

        // Anggaran
        foreach (['Pemasaran' => 14000000, 'Konsumsi' => 2200000, 'Operasional' => 3000000, 'Transportasi' => 1500000, 'Langganan Software' => 10500000, 'Perlengkapan' => 3000000, 'Gaji & Tunjangan' => 70000000, 'Utilitas' => 2000000] as $name => $amt) {
            $user->budgets()->create(['category_id' => $cat[$name]->id, 'amount' => $amt, 'period' => 'monthly', 'alert_threshold' => 80]);
        }

        // Target
        $user->goals()->create(['name' => 'Dana Darurat 6 Bulan', 'type' => 'emergency', 'target_amount' => 600000000, 'current_amount' => 0, 'account_id' => $inv->id, 'deadline' => now()->addMonths(14)->endOfMonth(), 'color' => '#f59e0b']);
        $user->goals()->create(['name' => 'Target Profit '.now()->year, 'type' => 'profit', 'target_amount' => 450000000, 'deadline' => now()->endOfYear(), 'color' => '#10b981']);
        $user->goals()->create(['name' => 'Upgrade Laptop Tim', 'type' => 'savings', 'target_amount' => 90000000, 'current_amount' => 38500000, 'deadline' => now()->addMonths(5), 'color' => '#6366f1']);
        $user->goals()->create(['name' => 'Portofolio Saham & Obligasi', 'type' => 'investment', 'target_amount' => 250000000, 'current_amount' => 72000000, 'deadline' => now()->addYears(2), 'color' => '#8b5cf6']);

        // Utang & Piutang
        $debts = [
            ['receivable', 'PT Global Logistik', 'INV/2026/118', 'Pengembangan aplikasi tracking armada', 85000000, 30000000, -50, -20],
            ['receivable', 'Hotel Nusa Indah', 'INV/2026/131', 'Redesign website & booking engine', 42000000, 0, -25, 5],
            ['receivable', 'Klinik Sehat Sentosa', 'INV/2026/140', 'Sistem antrian online', 27500000, 0, -10, 20],
            ['receivable', 'CV Maju Bersama', 'INV/2026/097', 'Retainer social media Q3', 18000000, 18000000, -90, -60],
            ['receivable', 'Startup Kopi Kita', 'INV/2026/126', 'Branding & packaging', 15500000, 5000000, -70, -40],
            ['payable', 'Vendor Server Indo', 'PO-7781', 'Sewa server colocation 6 bulan', 24000000, 12000000, -40, 4],
            ['payable', 'Freelancer — Andi (Illustrator)', 'FL-0921', 'Ilustrasi kampanye', 6500000, 0, -15, 2],
            ['payable', 'Bank BRI — KUR', 'KUR-2025-01', 'Cicilan pinjaman modal kerja', 120000000, 60000000, -300, 65],
            ['payable', 'Percetakan Mitra', 'PO-7802', 'Cetak brosur & banner', 3800000, 0, -35, -5],
        ];
        foreach ($debts as [$type, $name, $inv_, $desc, $amt, $paid, $issue, $due]) {
            $d = $user->debts()->create(['type' => $type, 'contact_name' => $name, 'invoice_number' => $inv_, 'description' => $desc, 'amount' => $amt, 'paid_amount' => $paid, 'issue_date' => now()->addDays($issue), 'due_date' => now()->addDays($due)]);
            if ($paid > 0) {
                $d->payments()->create(['amount' => $paid, 'date' => now()->addDays($issue + 10), 'account_id' => $bca->id, 'notes' => 'Pembayaran awal']);
            }
        }

        (new AlertService($user))->refresh();
    }
}
