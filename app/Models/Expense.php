<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = ['budget_id', 'title', 'category', 'expense_date', 'amount', 'notes'];
    protected $casts = ['expense_date' => 'date'];

    public function budget()
    {
        return $this->belongsTo(Budget::class);
    }
}
