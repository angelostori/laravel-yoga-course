<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'lesson_id',
        'name',
        'email',
    ];

    // Ogni prenotazione appartiene a una lezione
    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}
