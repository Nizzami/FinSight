<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RecurringTransaction extends Model
{
    public const FREQUENCIES = ['daily' => 'Harian', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan', 'yearly' => 'Tahunan'];

    protected $fillable = [
        'user_id', 'account_id', 'category_id', 'type', 'amount', 'description', 'payment_method',
        'frequency', 'interval', 'start_date', 'end_date', 'next_run_date', 'last_run_at', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'float', 'start_date' => 'date:Y-m-d', 'end_date' => 'date:Y-m-d', 'next_run_date' => 'date:Y-m-d',
            'last_run_at' => 'datetime', 'is_active' => 'boolean',
        ];
    }

    public function account(): BelongsTo { return $this->belongsTo(Account::class); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function transactions(): HasMany { return $this->hasMany(Transaction::class); }

    public function advance(Carbon $from): Carbon
    {
        $n = max(1, (int) $this->interval);

        return match ($this->frequency) {
            'daily' => $from->copy()->addDays($n),
            'weekly' => $from->copy()->addWeeks($n),
            'yearly' => $from->copy()->addYearsNoOverflow($n),
            default => $from->copy()->addMonthsNoOverflow($n),
        };
    }

    /** Estimasi nilai bulanan untuk proyeksi. */
    public function monthlyEquivalent(): float
    {
        $n = max(1, (int) $this->interval);

        return match ($this->frequency) {
            'daily' => $this->amount * 30 / $n,
            'weekly' => $this->amount * 52 / 12 / $n,
            'yearly' => $this->amount / 12 / $n,
            default => $this->amount / $n,
        };
    }

    public function getScheduleLabelAttribute(): string
    {
        $f = self::FREQUENCIES[$this->frequency] ?? $this->frequency;

        return $this->interval > 1 ? "Setiap {$this->interval}× ".strtolower($f) : $f;
    }
}
