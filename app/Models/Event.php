<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Event extends Model
{
    use HasFactory;
    protected $primaryKey = 'event_id';

    protected $fillable = [
        'organizer_id',
        'title',
        'description',
        'event_date',
        'location',
        'image_url',
        'visibility',
        'max_capacity',
        'status',
    ];



    public function user() {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function registrations() {
        return $this->hasMany(Registration::class, 'event_id', 'event_id');
    }

    public function guests(): HasManyThrough
    {
        return $this->hasManyThrough(
            Guest::class,        // La table finale qu'on veut (les invités)
            Registration::class, // La table intermédiaire (les dossiers d'inscription)
            'event_id',          // Clé étrangère sur la table registrations
            'registration_id',   // Clé étrangère sur la table guests
            'event_id',                // Clé locale sur la table events
            'registration_id'                 // Clé locale sur la table registrations
        );
    }


    public function confirmedRegistrations() {
        return $this->hasMany(Registration::class, 'event_id', 'event_id')
            ->where('status', 'CONFIRMED');
    }
}
