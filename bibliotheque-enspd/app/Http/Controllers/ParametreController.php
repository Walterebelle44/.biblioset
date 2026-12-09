<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use App\Models\Parametre;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ParametreController extends Controller
{
    public function index()
    {
        return view('admin.parametres', [
            'parametres' => [
                'duree_emprunt_jours' => "Durée d'un emprunt (jours)",
                'expiration_reservation_heures' => "Expiration d'une réservation (heures)",
                'penalite_par_jour' => 'Pénalité de retard (FCFA / jour / document)',
                'limite_etudiant' => 'Limite étudiant / personnel (documents)',
                'limite_enseignant' => 'Limite enseignant (documents)',
                'heure_fermeture' => 'Heure de fermeture',
                'ips_autorisees' => 'Restriction IP du scan (virgule, vide = aucune)',
            ],
            'valeurs' => collect(array_keys(Parametre::DEFAUTS))
                ->mapWithKeys(fn ($cle) => [$cle => Parametre::get($cle)]),
            'tokenPorte' => Parametre::get('token_porte'),
        ]);
    }

    public function update(Request $request)
    {
        $donnees = $request->validate([
            'duree_emprunt_jours' => ['required', 'integer', 'min:1', 'max:90'],
            'expiration_reservation_heures' => ['required', 'integer', 'min:1', 'max:168'],
            'penalite_par_jour' => ['required', 'integer', 'min:0', 'max:10000'],
            'limite_etudiant' => ['required', 'integer', 'min:1', 'max:20'],
            'limite_enseignant' => ['required', 'integer', 'min:1', 'max:20'],
            'heure_fermeture' => ['required', 'date_format:H:i'],
            'ips_autorisees' => ['nullable', 'string', 'max:500'],
        ]);

        foreach ($donnees as $cle => $valeur) {
            Parametre::set($cle, (string) $valeur);
        }

        Journal::enregistrer('parametres_modifies', 'Paramètres mis à jour');

        return back()->with('succes', 'Paramètres enregistrés.');
    }

    public function regenererToken()
    {
        Parametre::set('token_porte', (string) Str::uuid());
        Journal::enregistrer('token_porte_regenere', 'QR code de la porte régénéré — les anciens QR ne fonctionnent plus');

        return back()->with('succes', 'QR code de la porte régénéré.');
    }
}
