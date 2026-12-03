# FinSight — Dashboard Keuangan (Laravel 13)

- Logika bisnis ada di `app/Services` (FinanceService, Period, AlertService, AnomalyDetector, FinancialAssistant, ReceiptScanner, ReportService, RecurringProcessor).
- Setiap query data wajib dibatasi ke user login; gunakan helper `owned($model)` di controller.
- Kolom tanggal disimpan `Y-m-d` (cast `date:Y-m-d`); filter rentang memakai scope `Transaction::between()`.
- Jalankan `php artisan test` setelah perubahan.
