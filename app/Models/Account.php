<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Account extends Model
{
    public const TYPES = [
        'bank' => 'Rekening Bank',
        'cash' => 'Kas / Tunai',
        'ewallet' => 'E-Wallet',
        'investment' => 'Investasi',
        'credit' => 'Kartu Kredit',
        'other' => 'Lainnya',
    ];

    public const ICONS = [
        'bank' => '🏦', 'cash' => '💵', 'ewallet' => '📱', 'investment' => '📈', 'credit' => '💳', 'other' => '🗂️',
    ];

    protected $fillable = ['user_id', 'name', 'type', 'institution', 'account_number', 'opening_balance', 'low_balance_threshold', 'color', 'is_active'];

    protected function casts(): array
    {
        return ['opening_balance' => 'float', 'low_balance_threshold' => 'float', 'is_active' => 'boolean'];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function transactions(): HasMany { return $this->hasMany(Transaction::class); }
    public function incomingTransfers(): HasMany { return $this->hasMany(Transaction::class, 'to_account_id'); }

    public function getIconAttribute(): string { return self::ICONS[$this->type] ?? '🗂️'; }
    public function getTypeLabelAttribute(): string { return self::TYPES[$this->type] ?? ucfirst($this->type); }

    /** Saldo berjalan sampai tanggal tertentu (inklusif). */
    public function balance(?string $until = null): float
    {
        $q = fn ($query) => $until ? $query->whereDate('date', '<=', $until) : $query;

        $income = $q($this->transactions()->where('type', 'income'))->sum('amount');
        $expense = $q($this->transactions()->where('type', 'expense'))->sum('amount');
        $transferOut = $q($this->transactions()->where('type', 'transfer'))->sum('amount');
        $transferIn = $q($this->incomingTransfers()->where('type', 'transfer'))->sum('amount');

        return round($this->opening_balance + $income - $expense - $transferOut + $transferIn, 2);
    }
}
