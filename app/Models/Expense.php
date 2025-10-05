<?php

namespace App\Models;

use App\Http\Controllers\ExpenseController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'amount','currency','rate','converted_amount',
        'category','note','spent_on'
    ];

    protected $casts = [
        'spent_on' => 'date',
    ];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
}
