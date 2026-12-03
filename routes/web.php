<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CashflowController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\RecurringController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('/transactions/export', [TransactionController::class, 'export'])->name('transactions.export');
    Route::resource('transactions', TransactionController::class);
    Route::get('/attachments/{type}/{id}', AttachmentController::class)->name('attachments.show');

    Route::get('/cashflow', CashflowController::class)->name('cashflow');

    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('accounts', AccountController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::post('/debts/{debt}/pay', [DebtController::class, 'pay'])->name('debts.pay');
    Route::resource('debts', DebtController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::resource('budgets', BudgetController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::post('/goals/{goal}/contribute', [GoalController::class, 'contribute'])->name('goals.contribute');
    Route::resource('goals', GoalController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::post('/recurring/run', [RecurringController::class, 'run'])->name('recurring.run');
    Route::patch('/recurring/{recurring}/toggle', [RecurringController::class, 'toggle'])->name('recurring.toggle');
    Route::resource('recurring', RecurringController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['recurring' => 'recurring']);

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export/{format}', [ReportController::class, 'export'])->name('reports.export');

    Route::get('/assistant', [AssistantController::class, 'index'])->name('assistant.index');
    Route::post('/assistant/ask', [AssistantController::class, 'ask'])->name('assistant.ask')->middleware('throttle:30,1');
    Route::post('/assistant/scan', [AssistantController::class, 'scan'])->name('assistant.scan');

    Route::get('/receipts/scan', [ReceiptController::class, 'index'])->name('receipts.scan');
    Route::post('/receipts/upload', [ReceiptController::class, 'upload'])->name('receipts.upload');
    Route::post('/receipts/parse', [ReceiptController::class, 'parse'])->name('receipts.parse');

    Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');
    Route::post('/alerts/read-all', [AlertController::class, 'readAll'])->name('alerts.readAll');
    Route::get('/alerts/{alert}/read', [AlertController::class, 'read'])->name('alerts.read');
    Route::delete('/alerts/{alert}', [AlertController::class, 'destroy'])->name('alerts.destroy');
});
