<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'client_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isResponsable(): bool
    {
        return $this->role === 'responsable';
    }

    public function isTechnicien(): bool
    {
        return $this->role === 'technicien';
    }

    public function isClient(): bool
    {
        return $this->role === 'client';
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'client') {
            return $this->isClient();
        }

        if ($this->isResponsable()) {
            return $this->client_id !== null;
        }

        return in_array($this->role, ['admin', 'technicien', 'client'], true);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
