<?php

namespace App\Console\Commands;

use App\Models\Medicament;
use Illuminate\Console\Command;
use App\Events\MedicamentNotificationEvent;
use Illuminate\Support\Facades\Log;

class VerifierMedicaments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'verifier:medicaments';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Vérifie les stocks de médicaments et génère des notifications si nécessaire.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        Log::info('Début de la vérification des stocks de médicaments...');
        $medicaments = Medicament::all();
        $seuil_minimum_stock = 50; 

        foreach ($medicaments as $medicament) {
            if ($medicament->quantite < $seuil_minimum_stock) {
                $notification = $medicament->notifications()->create([
                    'title' => 'Alerte Stock', 
                    'message' => 'Le stock de ' . $medicament->nom . ' est inférieur au seuil minimum. Stock actuel : ' . $medicament->quantite . ' (' . now() . ')',
                ]);

                $this->info("Notification créée pour le médicament: {$medicament->nom}");
            }
        }
        Log::info('Fin de la vérification des stocks.');
        return 0;
    }
}