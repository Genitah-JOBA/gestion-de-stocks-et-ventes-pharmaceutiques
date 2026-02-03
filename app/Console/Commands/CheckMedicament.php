<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Medicament;
use App\Models\Notification;
use Carbon\Carbon;
use App\Events\MedicamentNotification;

class CheckMedicament extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'medicament:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Vérifie les stocks et dates des médicaments pour générer des notifications';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Début de la vérification des médicaments...');
        $medicaments = Medicament::all();

        foreach ($medicaments as $med) {
            $causes = [];
            $type = 'info';

            // --- Logique de calcul (Expiration) ---
            $dateExpiration = Carbon::parse($med->date_expiration);
            $joursAvantExpiration = now()->diffInDays($dateExpiration, false);

            if ($joursAvantExpiration <= 30 && $joursAvantExpiration >= 0) {
                $causes[] = "expiration proche";
                $type = 'danger';
            } elseif ($joursAvantExpiration <= 90 && $joursAvantExpiration > 30) {
                $causes[] = "expiration à moyen terme";
                $type = 'warning';
            }

            // --- Logique de calcul (Stock) ---
            $quantite = $med->quantite;
            $frequence = strtolower($med->frequence_utilisation);

            if ($frequence === 'faible' && $quantite <= 30) {
                $causes[] = "stock faible";
                $type = ($type === 'danger') ? 'danger' : 'warning';
            } elseif ($frequence === 'forte' && $quantite <= 100) {
                $causes[] = "stock faible";
                $type = 'danger';
            }

            // Si aucune alerte, on passe au suivant
            if (empty($causes)) {
                continue;
            }

            $message = "Le médicament {$med->nom} présente une alerte : " . implode(', ', $causes) . ".";

            // --- Vérification et Création ---
            if (!Notification::where('message', $message)->where('read', false)->exists()) {
                
                // 1. Création en base de données
                $newNotif = Notification::create([
                    'title' => 'Alerte Médicament',
                    'message' => $message,
                    'type' => $type,
                    'read' => false,
                ]);

                // 2. ENVOI immédiat vers Pusher/Vue.js
                event(new MedicamentNotification($newNotif));

                $this->info("✅ Notification créée et envoyée pour {$med->nom}");
            } else {
                $this->info("ℹ️ Alerte déjà existante pour {$med->nom}.");
            }
        }

        $this->info('Vérification terminée.');
    }
}
