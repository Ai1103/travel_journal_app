<?php

namespace App\Models;
use App\Http\Controllers\StayController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stay extends Model
{
    use HasFactory;

    protected $fillable = [
        'place_name','address','check_in','check_out',
        'cost_amount','cost_currency','note', 'trip_id'
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'cost_amount' => 'integer',
    ];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
}
