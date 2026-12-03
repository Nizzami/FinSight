<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Goal extends Model
{
    public const TYPES = [
        'savings' => ['label' => 'Tabungan', 'icon' => '🐷'],
        'emergency' => ['label' => 'Dana Darurat', 'icon' => '🛟'],
        'investment' => ['label' => 'Investasi', 'icon' => '📈'],
        'profit' => ['label' => 'Target Profit', 'icon' => '🎯'],
    ];

    protected $fillable = ['user_id', 'account_id', 'name', 'type', 'target_amount', 'current_amount', 'deadline', 'color', 'notes'];

    protected function casts(): array
    {
        return ['target_amount' => 'float', 'current_amount' => 'float', 'deadline' => 'date:Y-m-d'];
    }

    public function account(): BelongsTo { return $this->belongsTo(Account::class); }

    /** Progres aktual: untuk target profit dihitung otomatis dari laba bersih tahun berjalan; untuk yang terhubung rekening dari saldo rekening. */
    public function progressAmount(): float
    {
        if ($this->type === 'profit') {
            $base = Transaction::where('user_id', $this->user_id)->whereYear('date', now()->year);
            $income = (clone $base)->where('type', 'income')->sum('amount');
            $expense = (clone $base)->where('type', 'expense')->sum('amount');

            return max(0, (float) $income - (float) $expense);
        }
        if ($this->account) {
            return max(0, $this->account->balance());
        }

        return $this->current_amount;
    }

    public function percent(): float
    {
        return $this->target_amount > 0 ? min(100, round($this->progressAmount() / $this->target_amount * 100, 1)) : 0;
    }

    /** Setoran per bulan yang dibutuhkan agar target tercapai tepat waktu. */
    public function monthlyNeeded(): ?float
    {
        if (! $this->deadline || $this->deadline->isPast()) {
            return null;
        }
        $months = max(1, now()->diffInMonths($this->deadline));
        $remaining = max(0, $this->target_amount - $this->progressAmount());

        return $remaining / $months;
    }

    public function getTypeLabelAttribute(): string { return self::TYPES[$this->type]['label'] ?? $this->type; }
    public function getIconAttribute(): string { return self::TYPES[$this->type]['icon'] ?? '🎯'; }
}
