<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->copierImagesInitiales();
        $this->limiterLesEssais();
    }

    /** Connexions : 5 essais par minute. Emails de réinitialisation : 1 par minute et 5 par heure. */
    private function limiterLesEssais(): void
    {
        $refus = fn (string $message) => fn (Request $r) => back()
            ->withInput($r->only('email'))->with('erreur', $message)->with('error', $message);
        $email = fn (Request $r) => mb_strtolower((string) $r->input('email'));

        RateLimiter::for('connexion', fn (Request $r) => Limit::perMinute(5)
            ->by($r->path().'|'.$email($r).'|'.$r->ip())
            ->response($refus('Trop de tentatives. Réessayez dans une minute.')));

        RateLimiter::for('reinitialisation', fn (Request $r) => [
            Limit::perMinute(1)->by('min|'.$r->path().'|'.$email($r))
                ->response($refus('Un email vient déjà d\'être demandé. Patientez une minute.')),
            Limit::perHour(5)->by('heure|'.$r->path().'|'.$email($r))
                ->response($refus('Trop de demandes. Réessayez dans une heure.')),
        ]);
    }

    /**
     * Le volume des images démarre vide : on y copie une seule fois les images livrées avec le code.
     * Le fichier témoin évite de faire réapparaître une image supprimée ensuite.
     */
    private function copierImagesInitiales(): void
    {
        $source = database_path('images-initiales');
        $cible = public_path('storage');
        if (!is_dir($source) || file_exists($cible.'/.initialise')) {
            return;
        }

        try {
            File::copyDirectory($source, $cible);
            File::put($cible.'/.initialise', '');
        } catch (\Throwable $e) {
            report($e); // le site reste utilisable, la copie sera retentée
        }
    }
}
