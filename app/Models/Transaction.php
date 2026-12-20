<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Tranzacție: un venit sau o cheltuială (spec 3.5).
 */
class Transaction extends Model
{
    protected $fillable = ['user_id', 'category_id', 'type', 'amount', 'date', 'description'];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'date' => 'date',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function isExpense(): bool
    {
        return $this->type === Category::EXPENSE;
    }
}
