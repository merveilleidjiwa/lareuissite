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

    /** Lignes prêtes pour la facture : nom, précision, quantité, prix unitaire (ou null), total. */
    public function lignes(): array
    {
        return array_map(function ($a) {
            $o = $a['options'] ?? [];
            $total = (float) ($a['prix'] ?? 0);
            $detail = (string) ($a['details'] ?? '');
            $n = null;
            $unite = '';
            if (($o['type'] ?? '') === 'viande_vivant') {
                $n = (int) ($o['males'] ?? 0) + (int) ($o['femelles'] ?? 0);
            } elseif (!empty($o['kg'])) {
                $n = (float) $o['kg'];
                $unite = ' kg';
            } elseif (!empty($o['qty'])) {
                $n = (int) $o['qty'];
                $detail = '';
            }
            // Mâles et femelles n'ont pas le même prix : pas de prix unitaire s'il y a les deux
            $mixte = !empty($o['males']) && !empty($o['femelles']);

            return [
                'nom' => $a['product']['nom'] ?? 'Article',
                'detail' => $detail,
                'qte' => $n ? $n.$unite : '—',
                'unitaire' => ($n && !$mixte) ? $total / $n : null,
                'total' => $total,
            ];
        }, $this->details ?? []);
    }

    public function horsZone(): bool
    {
        $max = config('livraison.distance_max_km');

        return $max > 0 && $this->distance_km > $max;
    }

    /** Payée et annulée, ou payée hors zone avant tout départ : la boutique peut la marquer remboursée. */
    public function remboursable(): bool
    {
        $s = \App\Support\StatutCommande::class;

        return $this->paye && ($this->status === $s::ANNULEE
            || ($this->horsZone() && in_array($this->status, [$s::EN_ATTENTE, $s::PREPARATION], true)));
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
        if (in_array($this->status, [\App\Support\StatutCommande::EN_ATTENTE, \App\Support\StatutCommande::ANNULEE, \App\Support\StatutCommande::REMBOURSEE], true)) {
            return null;
        }

        return \Illuminate\Support\Facades\URL::signedRoute('facture', ['commande' => $this->id], null, false);
    }
}
