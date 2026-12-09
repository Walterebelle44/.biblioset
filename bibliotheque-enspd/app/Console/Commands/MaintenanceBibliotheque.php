<?php

namespace App\Console\Commands;

use App\Mail\RappelEcheanceMail;
use App\Models\Emprunt;
use App\Models\Journal;
use App\Models\Parametre;
use App\Services\BibliothequeService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class MaintenanceBibliotheque extends Command
{
    protected $signature = 'biblio:maintenance';

    protected $description = 'Expire les réservations, envoie les rappels et signale les sorties manquantes';

    public function handle(BibliothequeService $biblio): int
    {
        $expirees = $biblio->expirerReservations();
        $this->info("Réservations expirées : {$expirees}");

        $rappels = Emprunt::with(['user', 'document'])
            ->whereNull('retourne_at')
            ->where('rappel_envoye', false)
            ->whereBetween('date_echeance', [now(), now()->addDay()])
            ->get();

        foreach ($rappels as $emprunt) {
            try {
                Mail::to($emprunt->user)->send(new RappelEcheanceMail($emprunt));
            } catch (\Throwable $e) {
                $this->warn("E-mail non envoyé à {$emprunt->user->email} : {$e->getMessage()}");
            }
            $emprunt->update(['rappel_envoye' => true]);
        }
        $this->info("Rappels envoyés : {$rappels->count()}");

        if (now()->format('H:i') >= Parametre::get('heure_fermeture')) {
            $manquantes = $biblio->sortiesManquantes();
            foreach ($manquantes as $passage) {
                $dejaSignale = Journal::where('action', 'sortie_manquante')
                    ->whereDate('created_at', today())
                    ->where('details', 'like', '%#'.$passage->user_id.'%')
                    ->exists();

                if (! $dejaSignale) {
                    Journal::enregistrer(
                        'sortie_manquante',
                        "Sortie non enregistrée à la fermeture : {$passage->user->name} (#{$passage->user_id})",
                        $passage->user_id
                    );
                }
            }
            $this->info("Sorties manquantes signalées : {$manquantes->count()}");
        }

        return self::SUCCESS;
    }
}
