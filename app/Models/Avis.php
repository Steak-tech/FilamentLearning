<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Avis extends Model
{
    protected $fillable = [
        'event_id',
        'guest_id',
        'message',
        'note',
        'tags'
    ];

    public function event() {
        return $this->belongsTo(Event::class);
    }

    public function guest() {
        return $this->belongsTo(Guest::class);
    }
}
