<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'started_on',
        'ended_on',
        'cover_image',
    ];

    protected $casts = [
        'started_on' => 'date',
        'ended_on' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function waypoints()
    {
        return $this->hasMany(Waypoint::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function stays()
    {
        return $this->hasMany(Stay::class);
    }

    public function visits()
    {
        return $this->hasMany(Visit::class);
    }

    public function photos()
    {
        return $this->hasMany(Photo::class);
    }


}
