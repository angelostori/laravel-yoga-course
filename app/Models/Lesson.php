<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = [
        'title',
        'description',
        'date_time',
        'max_partecipants',
    ];

    // Relazione 1 a N
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    //
    public function isFull()
    {
        return $this->bookings()->count() >= $this->max_partecipants;
    }
}
