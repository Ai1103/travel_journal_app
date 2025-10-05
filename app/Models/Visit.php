<?php

namespace App\Models;

use App\Http\Controllers\VisitController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_id','place_name','visited_on','country','address','transport','note'
    ];

    protected $casts = [
        'visited_on' => 'date'
    ];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
}
