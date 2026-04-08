<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'alliance_permissions',
        'corporation_id',
        'pilot_id',
        'discord_webhook_url',
        'eve_character_id',
        'eve_character_name',
        'eve_access_token',
        'eve_refresh_token',
        'corporation_access_token',
        'corporation_refresh_token',
        'corporation_access_token_expires_at',
        'corporation_permissions',
        'corporation_authorized_at',
        'eve_access_token_expires_at',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'eve_access_token',
        'eve_refresh_token',
        'corporation_access_token',
        'corporation_refresh_token',
    ];

    protected function casts(): array
    {
        return [
            'alliance_permissions' => 'array',
            'corporation_permissions' => 'array',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'eve_access_token_expires_at' => 'datetime',
            'corporation_access_token_expires_at' => 'datetime',
            'corporation_authorized_at' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    public function corporation(): BelongsTo
    {
        return $this->belongsTo(Corporation::class);
    }

    public function pilot(): BelongsTo
    {
        return $this->belongsTo(Pilot::class);
    }

    public function structureAccessSources(): HasMany
    {
        return $this->hasMany(StructureAccessSource::class);
    }
}
