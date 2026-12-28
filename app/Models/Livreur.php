<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Livreur extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'phone', 'password', 'statut', 'disponible', 'photo_id', 'photo_selfie', 'motif_refus', 'identite_verifiee_at', 'identite_verifiee_par',
        'derniere_lat', 'derniere_lon', 'derniere_precision', 'derniere_position_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password' => 'hashed',
        'disponible' => 'boolean',
        'identite_verifiee_at' => 'datetime',
        'derniere_position_at' => 'datetime',
    ];

    public function commandes()
    {
        return $this->hasMany(Commande::class);
    }

    public function isActif(): bool
    {
        return $this->statut === 'actif';
    }

    /** Supprime les pièces d'identité (fichiers et références) : elles ne sont pas conservées après vérification. */
    public function supprimerDocuments(): void
    {
        \Illuminate\Support\Facades\Storage::disk('local')->deleteDirectory("livreurs/{$this->id}");
        $this->forceFill(['photo_id' => null, 'photo_selfie' => null])->save();
    }
}
