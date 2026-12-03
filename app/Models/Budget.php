<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Budget extends Model
{
    protected $fillable = ['user_id', 'category_id', 'amount', 'period', 'alert_threshold'];

    protected function casts(): array
    {
        return ['amount' => 'float', 'alert_threshold' => 'integer'];
    }

    public function category(): BelongsTo { return $this->belongsTo(Category::class); }

    /** [start, end] periode anggaran yang memuat tanggal acuan. */
    public function range(?\Carbon\Carbon $ref = null): array
    {
        $ref ??= now();

        return $this->period === 'yearly'
            ? [$ref->copy()->startOfYear(), $ref->copy()->endOfYear()]
            : [$ref->copy()->startOfMonth(), $ref->copy()->endOfMonth()];
    }

    public function spent(?\Carbon\Carbon $ref = null): float
    {
        [$s, $e] = $this->range($ref);

        return (float) Transaction::where('user_id', $this->user_id)
            ->where('category_id', $this->category_id)
            ->where('type', 'expense')
            ->between($s, $e)
            ->sum('amount');
    }
}
