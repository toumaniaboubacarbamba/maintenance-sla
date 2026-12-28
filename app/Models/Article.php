<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $guarded = [];

    protected $casts = ['published' => 'boolean'];

    public const CATEGORIES = [
        'Matériel' => 'Matériel',
        'Réseau' => 'Réseau',
        'Logiciel' => 'Logiciel',
        'Messagerie' => 'Messagerie',
        'Autre' => 'Autre',
    ];
}
