<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Vérification d'une transaction Kkiapay côté serveur (POST /api/v1/transactions/status).
 * Renvoie null si les clés ne sont pas configurées ou si l'API est injoignable :
 * le paiement reste alors « à vérifier » et l'admin le confirme à la main.
 */
class Kkiapay
{
    public static function configure(): bool
    {
        return (bool) (config('services.kkiapay.private_key') && config('services.kkiapay.secret'));
    }

    /** @return array{status: string, amount: float}|null */
    public static function verifier(string $transactionId): ?array
    {
        if (!self::configure()) {
            return null;
        }

        $base = config('services.kkiapay.base_url')
            ?: (config('services.kkiapay.sandbox') ? 'https://api-sandbox.kkiapay.me' : 'https://api.kkiapay.me');

        try {
            $r = Http::timeout(10)->acceptJson()->withHeaders([
                'X-API-KEY' => config('services.kkiapay.public_key'),
                'X-PRIVATE-KEY' => config('services.kkiapay.private_key'),
                'X-SECRET-KEY' => config('services.kkiapay.secret'),
            ])->post($base.'/api/v1/transactions/status', ['transactionId' => $transactionId]);

            if (!$r->successful()) {
                Log::warning('Kkiapay vérification HTTP '.$r->status().' : '.$r->body());

                return null;
            }

            $j = $r->json();

            return ['status' => strtoupper((string) ($j['status'] ?? '')), 'amount' => (float) ($j['amount'] ?? 0)];
        } catch (\Throwable $e) {
            Log::warning('Kkiapay vérification impossible : '.$e->getMessage());

            return null;
        }
    }
}
