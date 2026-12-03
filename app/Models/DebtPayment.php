<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DebtPayment extends Model
{
    protected $fillable = ['debt_id', 'account_id', 'transaction_id', 'amount', 'date', 'notes'];

    protected function casts(): array
    {
        return ['amount' => 'float', 'date' => 'date:Y-m-d'];
    }

    public function debt(): BelongsTo { return $this->belongsTo(Debt::class); }
    public function account(): BelongsTo { return $this->belongsTo(Account::class); }
}
