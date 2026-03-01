<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;
    protected $primaryKey = 'guest_id';

    protected $fillable = [
        'registration_id',
        'invited_by_id',
        'full_name',
        'dietary_notes',
        'is_primary',
        'email',
        'status',
    ];


    protected $casts = [
        'is_primary' => 'boolean',
        'status' => \App\Enums\InvitationEnum::class,
    ];

    public function registration(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Registration::class, 'registration_id', 'registration_id');
    }

    public function inviter() : \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Guest::class, 'invited_by_id');
    }

    public function invitees() : \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Guest::class, 'invited_by_id');
    }

}
