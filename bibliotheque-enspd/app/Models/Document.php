<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['type', 'titre', 'auteur', 'filiere', 'annee', 'cote', 'quantite', 'disponibles', 'resume', 'actif'])]
class Document extends Model
{
    public const TYPES = [
        'livre' => 'Livre',
        'memoire' => 'Mémoire',
        'rapport' => 'Rapport',
        'revue' => 'Revue scientifique',
        'support_cours' => 'Support de cours',
    ];

    protected function casts(): array
    {
        return ['actif' => 'boolean'];
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function emprunts(): HasMany
    {
        return $this->hasMany(Emprunt::class);
    }

    public function estDisponible(): bool
    {
        return $this->actif && $this->disponibles > 0;
    }

    public function typeLibelle(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
