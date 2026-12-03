<?php

use App\Models\User;
use App\Services\AlertService;
use App\Services\RecurringProcessor;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('finance:recurring', function () {
    $n = (new RecurringProcessor)->run();
    $this->info("{$n} transaksi berulang dicatat.");
})->purpose('Catat transaksi berulang yang sudah jatuh tempo');

Artisan::command('finance:alerts', function () {
    $n = 0;
    User::each(function (User $u) use (&$n) { $n += (new AlertService($u))->refresh(); });
    $this->info("{$n} peringatan baru dibuat.");
})->purpose('Periksa anggaran, jatuh tempo, saldo rendah & anomali');

Schedule::command('finance:recurring')->dailyAt('00:10');
Schedule::command('finance:alerts')->dailyAt('07:00');
