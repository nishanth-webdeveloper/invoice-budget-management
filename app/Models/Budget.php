<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Budget extends Model
{
    protected $fillable = [
        'name',
        'period_type',
        'start_date',
        'end_date',
        'amount'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date'
    ];

    // One budget can have many expenses
    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }
}
