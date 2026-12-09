<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Emprunt;
use App\Models\Passage;
use App\Models\Penalite;
use App\Models\Reservation;
use App\Models\User;

class AccueilController extends Controller
{
    public function accueil()
    {
        return view('accueil', [
            'nbDocuments' => Document::where('actif', true)->count(),
        ]);
    }

    public function tableauDeBord()
    {
        $user = request()->user();

        $donnees = [
            'user' => $user,
            'emprunts' => $user->empruntsEnCours()->with('document')->latest('emprunte_at')->get(),
            'reservations' => $user->reservations()->with('document')->where('statut', 'active')->latest()->get(),
            'penalites' => $user->penalites()->with('emprunt.document')->where('payee', false)->get(),
            'derniersPassages' => $user->passages()->latest('id')->limit(8)->get(),
            'present' => $user->passages()->whereDate('created_at', today())->latest('id')->first()?->sens === 'entree',
            'bloque' => $user->aBlocage(),
        ];

        if ($user->estBibliothecaireOuAdmin()) {
            $donnees += [
                'comptesEnAttente' => User::where('statut', 'en_attente')->count(),
                'presentsAujourdhui' => Passage::whereDate('created_at', today())->where('sens', 'entree')->count(),
                'empruntsEnRetard' => Emprunt::whereNull('retourne_at')->where('date_echeance', '<', now())->count(),
                'reservationsActives' => Reservation::where('statut', 'active')->count(),
                'penalitesImpayees' => Penalite::where('payee', false)->sum('montant'),
            ];
        }

        if ($user->estAdmin()) {
            $donnees['nbUtilisateurs'] = User::count();
            $donnees['nbPassagesAujourdhui'] = Passage::whereDate('created_at', today())->count();
        }

        return view('tableau-de-bord', $donnees);
    }
}
