<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancialAlert extends Model
{
    protected $fillable = ['user_id', 'key', 'type', 'level', 'title', 'message', 'link', 'read_at'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }
}
