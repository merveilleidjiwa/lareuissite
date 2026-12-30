<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $fillable = [
        'reference', 'user_id', 'livreur_id', 'total_amount', 'sous_total', 'frais_livraison',
        'distance_km', 'status', 'paye', 'mode_paiement', 'transaction_id', 'paiement_verifie_at',
        'shipping_address', 'latitude', 'longitude', 'details', 'code_confirmation',
        'accepte_at', 'a_la_boutique_at', 'recupere_at', 'livree_at',
    ];

    protected $casts = [
        'details' => 'array',
        'paye' => 'boolean',
        'paiement_verifie_at' => 'datetime',
        'accepte_at' => 'datetime',
        'a_la_boutique_at' => 'datetime',
        'recupere_at' => 'datetime',
        'livree_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function livreur()
    {
        return $this->belongsTo(Livreur::class);
    }

    /** Paiement Mobile Money déclaré mais pas encore confirmé. */
    public function paiementAVerifier(): bool
    {
        return $this->mode_paiement === 'mobile_money' && !$this->paye && $this->status !== 'Annulée';
    }

    public function lienPdf(): ?string
    {
        return $this->lienFacture()
            ? \Illuminate\Support\Facades\URL::signedRoute('facture.pdf', ['commande' => $this->id], null, false)
            : null;
    }

    /** Lien signé vers la facture : disponible dès que la commande n'est plus annulable. */
    public function lienFacture(): ?string
    {
        if (in_array($this->status, [\App\Support\StatutCommande::EN_ATTENTE, \App\Support\StatutCommande::ANNULEE], true)) {
            return null;
        }

        return \Illuminate\Support\Facades\URL::signedRoute('facture', ['commande' => $this->id], null, false);
    }
}
