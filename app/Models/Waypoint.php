<?php

namespace App\Models;

use App\Http\Controllers\WaypointController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Waypoint extends Model
{
    use HasFactory;

    protected $fillable = [
        'place_name',
        'visited_on',
        'nite',
        'lat',
        'lng',
        'note',
        'address',
    ];

    protected $casts = [
        'visited_on' => 'date',
    ];
    public function trip()
    {
        $this->belongsTo(Trip::class);
    }

}
