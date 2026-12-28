<?php

namespace App\Providers;

use Illuminate\Support\Facades\File;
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
