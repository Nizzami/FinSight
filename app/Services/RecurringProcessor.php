<?php

namespace App\Services;

use App\Models\FinancialAlert;
use App\Models\RecurringTransaction;
use Illuminate\Support\Facades\DB;

/**
 * Membuat transaksi otomatis dari jadwal recurring yang sudah jatuh waktu.
 */
class RecurringProcessor
{
    public function run(?int $userId = null): int
    {
        $created = 0;
        $q = RecurringTransaction::where('is_active', true)->whereDate('next_run_date', '<=', today());
        if ($userId) {
            $q->where('user_id', $userId);
        }

        foreach ($q->get() as $r) {
            DB::transaction(function () use ($r, &$created) {
                $guard = 0;
                while ($r->next_run_date->lte(today()) && $guard++ < 400) {
                    if ($r->end_date && $r->next_run_date->gt($r->end_date)) {
                        $r->is_active = false;
                        break;
                    }
                    $r->transactions()->create([
                        'user_id' => $r->user_id,
                        'account_id' => $r->account_id,
                        'category_id' => $r->category_id,
                        'type' => $r->type,
                        'amount' => $r->amount,
                        'date' => $r->next_run_date->toDateString(),
                        'description' => $r->description,
                        'payment_method' => $r->payment_method,
                        'notes' => 'Dibuat otomatis dari transaksi berulang',
                    ]);
                    $created++;
                    if ($r->next_run_date->gte(today()->subDays(3))) FinancialAlert::firstOrCreate(
                        ['user_id' => $r->user_id, 'key' => "recurring-{$r->id}-{$r->next_run_date->toDateString()}"],
                        ['type' => 'recurring', 'level' => 'info', 'title' => 'Tagihan rutin dicatat: '.$r->description,
                            'message' => 'Rp '.number_format($r->amount, 0, ',', '.').' dicatat otomatis pada '.$r->next_run_date->translatedFormat('d M Y').'.',
                            'link' => route('recurring.index')],
                    );
                    $r->next_run_date = $r->advance($r->next_run_date);
                    $r->last_run_at = now();
                }
                $r->save();
            });
        }

        return $created;
    }
}
