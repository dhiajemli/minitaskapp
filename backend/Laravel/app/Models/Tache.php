<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tache extends Model
{
    // Les champs qu'on a le droit de remplir avec Tache::create([...]) ou ->update([...])
    protected $fillable = ['libelle', 'terminee'];
    protected $attributes = [
        'terminee' => false,
    ];

    // Convertir automatiquement les types
    protected function casts(): array
    {
        return [
            'terminee' => 'boolean',
        ];
    }
}