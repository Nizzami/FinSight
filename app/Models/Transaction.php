<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Transaction extends Model
{
    public const TYPES = ['income' => 'Pemasukan', 'expense' => 'Pengeluaran', 'transfer' => 'Transfer'];

    public const PAYMENT_METHODS = [
        'cash' => 'Tunai',
        'transfer' => 'Transfer Bank',
        'debit' => 'Kartu Debit',
        'credit_card' => 'Kartu Kredit',
        'ewallet' => 'E-Wallet',
        'qris' => 'QRIS',
        'virtual_account' => 'Virtual Account',
        'other' => 'Lainnya',
    ];

    protected $fillable = [
        'user_id', 'account_id', 'to_account_id', 'category_id', 'recurring_transaction_id', 'type', 'amount', 'date',
        'description', 'payment_method', 'reference', 'notes', 'attachment_path', 'attachment_name',
    ];

    protected function casts(): array
    {
        return ['amount' => 'float', 'date' => 'date:Y-m-d'];
    }

    public function account(): BelongsTo { return $this->belongsTo(Account::class); }
    public function toAccount(): BelongsTo { return $this->belongsTo(Account::class, 'to_account_id'); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function recurring(): BelongsTo { return $this->belongsTo(RecurringTransaction::class, 'recurring_transaction_id'); }

    public function scopeBetween(Builder $q, $start, $end): Builder
    {
        // tanggal disimpan Y-m-d; batas atas pakai string terbesar di hari itu agar aman untuk data lama ber-jam
        return $q->whereBetween($q->qualifyColumn('date'), [$start->toDateString(), $end->toDateString().' 23:59:59']);
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }

    public function getAttachmentUrlAttribute(): ?string
    {
        return $this->attachment_path ? route('attachments.show', ['type' => 'transaction', 'id' => $this->id]) : null;
    }

    public function getAttachmentIsImageAttribute(): bool
    {
        return $this->attachment_path && preg_match('/\.(jpe?g|png|webp|gif)$/i', $this->attachment_path);
    }

    protected static function booted(): void
    {
        static::deleting(function (Transaction $t) {
            if ($t->attachment_path) {
                Storage::disk('local')->delete($t->attachment_path);
            }
        });
    }
}
