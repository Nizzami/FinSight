<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Category;
use App\Models\Debt;
use App\Models\RecurringTransaction;
use App\Models\Transaction;
use App\Models\User;
use App\Services\RecurringProcessor;
use App\Services\ReceiptScanner;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FinanceAppTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
        $this->user = User::where('email', 'demo@finsight.test')->first();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertOk();
    }

    public function test_all_pages_render(): void
    {
        $this->actingAs($this->user);
        $tx = $this->user->transactions()->first();
        foreach (['/', '/?period=daily', '/?period=weekly', '/?period=yearly', '/?period=custom&start=2026-01-01&end=2026-06-30',
            '/transactions', '/transactions/create', "/transactions/{$tx->id}", "/transactions/{$tx->id}/edit",
            '/cashflow', '/cashflow?view=week', '/cashflow?view=month', '/cashflow?view=year', '/categories', '/categories?type=income',
            '/accounts', '/debts', '/debts?tab=payable&status=overdue', '/budgets', '/goals', '/recurring',
            '/reports', '/reports?tab=bs', '/reports?tab=cf', '/assistant', '/receipts/scan', '/alerts'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_register_creates_default_categories_and_account(): void
    {
        $this->post('/logout');
        $this->post('/register', ['name' => 'Budi', 'email' => 'budi@test.id', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'])
            ->assertRedirect('/');
        $u = User::where('email', 'budi@test.id')->first();
        $this->assertGreaterThan(10, $u->categories()->count());
        $this->assertSame(1, $u->accounts()->count());
    }

    public function test_create_expense_with_attachment_updates_balance(): void
    {
        Storage::fake('local');
        $this->actingAs($this->user);
        $acc = $this->user->accounts()->where('type', 'cash')->first();
        $before = $acc->balance();
        $cat = $this->user->categories()->where('name', 'Konsumsi')->first();

        $this->post('/transactions', [
            'type' => 'expense', 'amount' => 125000, 'date' => today()->toDateString(), 'description' => 'Kopi meeting',
            'account_id' => $acc->id, 'category_id' => $cat->id, 'payment_method' => 'cash',
            'attachment' => UploadedFile::fake()->image('nota.jpg'),
        ])->assertRedirect();

        $t = Transaction::where('description', 'Kopi meeting')->first();
        $this->assertNotNull($t->attachment_path);
        Storage::disk('local')->assertExists($t->attachment_path);
        $this->assertEquals($before - 125000, $acc->fresh()->balance());
        $this->get($t->attachment_url)->assertOk();
    }

    public function test_transfer_moves_money_between_accounts(): void
    {
        $this->actingAs($this->user);
        [$a, $b] = $this->user->accounts()->take(2)->get();
        [$ba, $bb] = [$a->balance(), $b->balance()];
        $this->post('/transactions', ['type' => 'transfer', 'amount' => 1000000, 'date' => today()->toDateString(), 'description' => 'Pindah dana',
            'account_id' => $a->id, 'to_account_id' => $b->id, 'payment_method' => 'transfer'])->assertRedirect();
        $this->assertEquals($ba - 1000000, $a->balance());
        $this->assertEquals($bb + 1000000, $b->balance());
    }

    public function test_users_cannot_access_each_others_data(): void
    {
        $other = User::factory()->create();
        $tx = $this->user->transactions()->first();
        $this->actingAs($other)->get("/transactions/{$tx->id}")->assertNotFound();
        $this->actingAs($other)->delete("/transactions/{$tx->id}")->assertNotFound();
        $this->actingAs($other)->post('/transactions', ['type' => 'expense', 'amount' => 1, 'date' => today()->toDateString(), 'description' => 'x',
            'account_id' => $this->user->accounts()->first()->id, 'payment_method' => 'cash'])->assertSessionHasErrors('account_id');
    }

    public function test_debt_payment_creates_cash_transaction(): void
    {
        $this->actingAs($this->user);
        $debt = Debt::where('type', 'receivable')->where('paid_amount', 0)->first();
        $acc = $this->user->accounts()->first();
        $this->post("/debts/{$debt->id}/pay", ['amount' => $debt->amount, 'date' => today()->toDateString(), 'account_id' => $acc->id])->assertRedirect();
        $debt->refresh();
        $this->assertSame('paid', $debt->status);
        $this->assertDatabaseHas('transactions', ['type' => 'income', 'amount' => $debt->amount, 'account_id' => $acc->id]);
    }

    public function test_budget_overrun_creates_alert(): void
    {
        $this->actingAs($this->user);
        $cat = $this->user->categories()->where('name', 'Transportasi')->first();
        $this->post('/transactions', ['type' => 'expense', 'amount' => 5000000, 'date' => today()->toDateString(), 'description' => 'Sewa mobil',
            'account_id' => $this->user->accounts()->first()->id, 'category_id' => $cat->id, 'payment_method' => 'transfer']);
        $this->assertDatabaseHas('financial_alerts', ['user_id' => $this->user->id, 'type' => 'budget', 'level' => 'danger', 'title' => 'Anggaran Transportasi terlampaui']);
    }

    public function test_recurring_processor_catches_up_and_advances(): void
    {
        $r = $this->user->recurringTransactions()->create([
            'account_id' => $this->user->accounts()->first()->id, 'type' => 'expense', 'amount' => 100000, 'description' => 'Tes mingguan',
            'payment_method' => 'transfer', 'frequency' => 'weekly', 'interval' => 1,
            'start_date' => today()->subWeeks(3), 'next_run_date' => today()->subWeeks(3),
        ]);
        $n = (new RecurringProcessor)->run($this->user->id);
        $this->assertSame(4, $n);
        $this->assertTrue($r->fresh()->next_run_date->isFuture());
        $this->assertSame(0, (new RecurringProcessor)->run($this->user->id));
    }

    public function test_reports_export_pdf_and_excel(): void
    {
        $this->actingAs($this->user);
        $pdf = $this->get('/reports/export/pdf?period=monthly');
        $pdf->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $pdf->getContent());

        $xls = $this->get('/reports/export/xlsx?period=yearly');
        $xls->assertOk();
        $this->assertStringStartsWith('PK', $xls->streamedContent());
        $this->assertStringStartsWith('PK', $this->get('/transactions/export?period=monthly')->streamedContent());
    }

    public function test_receipt_text_parser(): void
    {
        $text = "INDOMARET\nJl. Sudirman No. 1\nTGL 28/11/2026 14:22\nAQUA 600ML 2 x 3.500 7.000\nROTI TAWAR 15.900\nKOPI SACHET 24.500\nSUBTOTAL 47.400\nPPN 5.214\nTOTAL 52.614\nTUNAI 60.000\nKEMBALI 7.386";
        $r = (new ReceiptScanner($this->user))->parseText($text);
        $this->assertSame('INDOMARET', $r['merchant']);
        $this->assertSame('2026-11-28', $r['date']);
        $this->assertEquals(52614, $r['total']);
        $this->assertSame('cash', $r['payment_method']);
        $this->assertSame('Operasional', $r['category_name']);
        $this->assertGreaterThanOrEqual(3, count($r['items']));
    }

    public function test_receipt_upload_and_save_attaches_image(): void
    {
        Storage::fake('local');
        $this->actingAs($this->user);
        $res = $this->post('/receipts/upload', ['receipt' => UploadedFile::fake()->image('struk.jpg')], ['Accept' => 'application/json'])
            ->assertOk()->assertJson(['needs_ocr' => true]);
        $stored = $res->json('stored');
        $this->post('/transactions', ['type' => 'expense', 'amount' => 52614, 'date' => today()->toDateString(), 'description' => 'Belanja INDOMARET',
            'account_id' => $this->user->accounts()->first()->id, 'payment_method' => 'cash', 'scanned_attachment' => $stored])->assertRedirect();
        $t = Transaction::where('description', 'Belanja INDOMARET')->first();
        $this->assertStringStartsWith('attachments/', $t->attachment_path);
        Storage::disk('local')->assertExists($t->attachment_path);
    }

    public function test_ai_assistant_answers_from_data(): void
    {
        $this->actingAs($this->user);
        foreach (['di mana saya bisa berhemat?', 'pengeluaran terbesar bulan ini', 'ada anomali?', 'status anggaran', 'utang piutang', 'proyeksi akhir bulan', 'berapa saldo saya'] as $q) {
            $r = $this->postJson('/assistant/ask', ['question' => $q])->assertOk();
            $this->assertNotEmpty($r->json('answer'));
            $this->assertSame('local', $r->json('engine'));
        }
        $this->assertStringContainsString('Catering rapat bulanan', $this->postJson('/assistant/ask', ['question' => 'ada transaksi ganda?'])->json('answer'));
    }

    public function test_goal_profit_progress_is_automatic(): void
    {
        $g = $this->user->goals()->where('type', 'profit')->first();
        $this->assertGreaterThan(0, $g->progressAmount());
    }
}
