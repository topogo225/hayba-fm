<?php

namespace App\Providers;

use App\Services\CinetPay\CinetPay;
use App\Services\CinetPay\DonService;
use App\Services\CinetPay\Marchand;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class CinetPayServiceProvider extends ServiceProvider
{
    /**
     * Enregistre les services dans le conteneur
     */
    public function register()
    {
        // Enregistrer DonService comme singleton
        // (une seule instance partagée dans toute l'application)
        $this->app->singleton(DonService::class, function ($app) {
            return new DonService();
        });

        // Enregistrer CinetPay
        $this->app->bind(CinetPay::class, function ($app) {
            return new CinetPay(
                Marchand::getSiteId(),
                Marchand::getApiKey(),
                Marchand::isProduction() // SSL activé en production
            );
        });
    }

    /**
     * Bootstrap des services
     */
    public function boot()
    {
        // Vérifier que les clés sont configurées
        if (empty(config('services.cinetpay.api_key'))) {
            \Log::warning('CinetPay API Key non configurée dans .env');
        }
    }
}