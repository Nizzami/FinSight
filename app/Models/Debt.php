<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Debt extends Model
{
    protected $fillable = ['user_id', 'type', 'contact_name', 'invoice_number', 'description', 'amount', 'paid_amount', 'issue_date', 'due_date', 'attachment_path', 'attachment_name'];

    protected function casts(): array
    {
        return ['amount' => 'float', 'paid_amount' => 'float', 'issue_date' => 'date:Y-m-d', 'due_date' => 'date:Y-m-d'];
    }

    public function payments(): HasMany { return $this->hasMany(DebtPayment::class)->latest('date'); }

    public function getRemainingAttribute(): float { return max(0, round($this->amount - $this->paid_amount, 2)); }

    public function getStatusAttribute(): string
    {
        if ($this->remaining <= 0) {
            return 'paid';
        }
        if ($this->due_date->lt(today())) {
            return 'overdue';
        }

        return $this->paid_amount > 0 ? 'partial' : 'unpaid';
    }

    public function getStatusLabelAttribute(): string
    {
        return ['paid' => 'Lunas', 'overdue' => 'Jatuh Tempo', 'partial' => 'Sebagian', 'unpaid' => 'Belum Dibayar'][$this->status];
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === 'receivable' ? 'Piutang' : 'Utang';
    }

    public function getDaysToDueAttribute(): int
    {
        return (int) today()->diffInDays($this->due_date, false);
    }
}
