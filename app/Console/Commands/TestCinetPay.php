<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\CinetPay\Marchand;

class TestCinetPay extends Command
{
    protected $signature = 'cinetpay:test';
    protected $description = 'Teste la configuration CinetPay';

    public function handle()
    {
        $this->info('Configuration CinetPay');
        $this->line('');
        
        $this->info('Mode: ' . config('services.cinetpay.mode'));
        $this->info('Site ID: ' . Marchand::getSiteId());
        $this->info('API Key: ' . substr(Marchand::getApiKey(), 0, 10) . '...');
        $this->info('Secret Key: ' . substr(Marchand::getSecretKey(), 0, 10) . '...');
        $this->info('Base URL: ' . Marchand::getBaseUrl());
        $this->info('Production: ' . (Marchand::isProduction() ? 'OUI' : 'NON'));
        
        $this->line('');
        
        // Vérifications
        if (empty(Marchand::getApiKey())) {
            $this->error('API Key non configurée !');
            return 1;
        }
        
        if (empty(Marchand::getSiteId())) {
            $this->error('Site ID non configuré !');
            return 1;
        }
        
        if (empty(Marchand::getSecretKey())) {
            $this->error('Secret Key non configurée !');
            return 1;
        }
        
        $this->info('Configuration OK !');
        
        return 0;
    }
}