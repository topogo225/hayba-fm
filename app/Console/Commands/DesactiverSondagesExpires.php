<?php

namespace App\Console\Commands;

use App\Models\Sondage;
use Illuminate\Console\Command;

class DesactiverSondagesExpires extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sondages:desactiver';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Désactive les sondages dont la date de fin est dépassée';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expires = Sondage::where('actif', true)
            ->whereDate('date_fin', '<', now()->toDateString())
            ->update(['actif' => false]);

        $this->info("Sondages désactivés : $expires");
    }
}
