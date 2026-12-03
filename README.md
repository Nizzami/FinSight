# FinSight — Dashboard Keuangan Bisnis (Laravel 13)

Dashboard keuangan dengan visual modern (Tailwind v4, Chart.js, Alpine.js, mode terang/gelap, responsif) dan AI Financial Assistant.

## Fitur

| Modul | Isi |
|---|---|
| **Overview** | Total saldo, pemasukan, pengeluaran, profit, margin, skor kesehatan keuangan (runway, margin, likuiditas, kepatuhan anggaran), arus kas, jatuh tempo, transaksi terbaru |
| **Transaksi** | Pemasukan / pengeluaran / transfer; tanggal, kategori, metode pembayaran, no. referensi, catatan, **lampiran bukti** (JPG/PNG/PDF); filter & pencarian; ekspor Excel |
| **Scan Struk** | Foto struk → total, tanggal, merchant, item, metode bayar & kategori terisi otomatis. OCR Tesseract berjalan di browser (aset di-host sendiri), atau Gemini Vision bila `GEMINI_API_KEY` diisi. Foto otomatis jadi lampiran |
| **Cash Flow** | Grafik masuk/keluar & saldo berjalan per hari, minggu, bulan, tahun; pola harian; arus per rekening |
| **Kategori** | Komposisi, peringkat & perubahan vs periode lalu, tren 6 bulan, transaksi terbesar, kelola kategori |
| **Utang & Piutang** | Tagihan klien & utang, jatuh tempo, status (Belum/Sebagian/Lunas/Jatuh Tempo), aging, riwayat & pencatatan pembayaran (otomatis membuat transaksi kas) |
| **Budgeting** | Anggaran bulanan/tahunan per kategori vs aktual, proyeksi akhir periode, ambang alert, saran anggaran dari rata-rata 3 bulan |
| **Target Keuangan** | Tabungan, dana darurat, investasi (bisa ditautkan ke saldo rekening), target profit (otomatis dari laba bersih), kebutuhan setoran per bulan |
| **Laporan** | Laba rugi, neraca, arus kas (operasi/investasi/pendanaan); ekspor **PDF** & **Excel** (4 sheet) |
| **AI Assistant** | Ringkasan eksekutif, peringatan, deteksi anomali (outlier statistik, lonjakan kategori, transaksi ganda, vendor baru), rekomendasi penghematan bernominal, chat tanya-jawab berbasis data |
| **Multi-account** | Bank, kas, e-wallet, investasi, kartu kredit; saldo & sparkline per rekening; alert saldo minimum |
| **Recurring** | Tagihan/pemasukan rutin (harian/mingguan/bulanan/tahunan + interval) tercatat otomatis, jadwal 30 hari ke depan |
| **Financial Alert** | Notifikasi anggaran hampir/terlampaui, jatuh tempo, saldo rendah, anomali, tagihan rutin tercatat |
| **Filter periode** | Harian, mingguan, bulanan, tahunan, custom (+ navigasi sebelumnya/berikutnya) di semua halaman analitik |

## Instalasi

Butuh PHP 8.3+, Composer, Node 20+.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite        # atau atur DB_CONNECTION=mysql di .env
php artisan migrate --seed             # --seed = data demo 12 bulan
npm install
npm run build
php artisan serve
```

Login demo: **demo@finsight.test / password**

### AI (opsional)
Tanpa konfigurasi, asisten memakai mesin analitik lokal. Untuk jawaban/narasi dari LLM dan scan struk dengan Gemini Vision, isi di `.env`:
```
GEMINI_API_KEY=...
GEMINI_MODEL=gemini-2.5-flash
```

### Otomatisasi (recurring & alert)
Tambahkan cron server:
```
* * * * * cd /path/ke/proyek && php artisan schedule:run >> /dev/null 2>&1
```
- `finance:recurring` (harian 00:10) — mencatat transaksi berulang yang jatuh tempo
- `finance:alerts` (harian 07:00) — memeriksa anggaran, jatuh tempo, saldo & anomali

## Test
```bash
php artisan test
```
