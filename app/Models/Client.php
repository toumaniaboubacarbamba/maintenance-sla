<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $guarded = [];

    public const DEFAULT_SERVICES = [
        'Service Technique',
        'Service Commercial',
        'Service SAP',
        'Service PMO',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function responsables(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'responsable');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}
