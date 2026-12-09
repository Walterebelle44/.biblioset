<?php

namespace App\Http\Controllers;

use App\Models\Emprunt;
use App\Models\Penalite;
use App\Models\Reservation;
use App\Models\User;
use App\Services\BibliothequeService;
use Carbon\Carbon;

class AlerteController extends Controller
{
    public function __construct(private BibliothequeService $biblio) {}

    public function index()
    {
        return view('alertes.index', [
            'empruntsEnRetard' => Emprunt::with(['user', 'document'])
                ->whereNull('retourne_at')->where('date_echeance', '<', now())
                ->orderBy('date_echeance')->get(),
            'sortiesManquantes' => $this->biblio->sortiesManquantes(),
            'reservationsExpirant' => Reservation::with(['user', 'document'])
                ->where('statut', 'active')->where('expire_at', '<=', now()->addHours(4))
                ->orderBy('expire_at')->get(),
            'penalitesImpayees' => Penalite::with('user')->where('payee', false)->latest()->limit(20)->get(),
            'justificatifsExpirant' => User::where('statut', 'valide')
                ->whereNotNull('justificatif_expire_at')
                ->where('justificatif_expire_at', '<=', now()->addDays(30))
                ->orderBy('justificatif_expire_at')->get(),
        ]);
    }
}
