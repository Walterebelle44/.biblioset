<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use App\Models\Parametre;
use App\Models\Passage;
use App\Models\User;
use App\Services\BibliothequeService;
use Illuminate\Http\Request;

class PassageController extends Controller
{
    public function __construct(private BibliothequeService $biblio) {}

    private function ipAutorisee(Request $request): bool
    {
        $ips = trim((string) Parametre::get('ips_autorisees', ''));
        if ($ips === '') {
            return true;
        }

        $ip = $request->ip();
        foreach (explode(',', $ips) as $plage) {
            $plage = trim($plage);
            if ($plage === $ip || ($plage !== '' && str_starts_with($ip, rtrim($plage, '.*').'.'))) {
                return true;
            }
        }

        return false;
    }

    public function scanner()
    {
        return view('passages.scanner', [
            'tokenPorte' => Parametre::get('token_porte'),
        ]);
    }

    public function porte(Request $request, string $token)
    {
        abort_unless(hash_equals((string) Parametre::get('token_porte'), $token), 404);

        if (! $request->user()) {
            return redirect()->route('connexion')->with('info', 'Connectez-vous pour enregistrer votre passage.');
        }

        if (! $this->ipAutorisee($request)) {
            return view('passages.resultat', [
                'erreur' => "Le scan n'est autorisé que depuis le réseau de la bibliothèque.",
            ]);
        }

        $passage = $this->biblio->enregistrerPassage($request->user());

        return view('passages.resultat', [
            'passage' => $passage,
            'present' => $passage->sens === 'entree',
        ]);
    }

    public function enregistrerDepuisScanner(Request $request)
    {
        $request->validate(['token' => ['required', 'string']]);
        abort_unless(hash_equals((string) Parametre::get('token_porte'), $request->input('token')), 422);

        if (! $this->ipAutorisee($request)) {
            return response()->json(['erreur' => 'Scan autorisé uniquement depuis le réseau de la bibliothèque.'], 403);
        }

        $passage = $this->biblio->enregistrerPassage($request->user());

        return response()->json([
            'ok' => true,
            'sens' => $passage->sens,
            'heure' => $passage->created_at->format('H:i'),
            'message' => $passage->sens === 'entree' ? 'Entrée enregistrée' : 'Sortie enregistrée',
        ]);
    }

    public function qrPorte()
    {
        return view('passages.qr-porte', [
            'url' => route('porte', ['token' => Parametre::get('token_porte')]),
        ]);
    }

    public function presences()
    {
        return view('passages.presences', [
            'presents' => $this->biblio->presents(),
            'passages' => Passage::with('user')->whereDate('created_at', today())->latest()->paginate(30),
            'heureFermeture' => Parametre::get('heure_fermeture'),
        ]);
    }

    public function correction(Request $request)
    {
        $donnees = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'sens' => ['required', 'in:entree,sortie'],
            'note' => ['required', 'string', 'max:255'],
        ]);

        $usager = User::findOrFail($donnees['user_id']);
        $operateur = $request->user();

        Passage::create([
            'user_id' => $usager->id,
            'sens' => $donnees['sens'],
            'enregistre_par' => $operateur->id,
            'correction' => true,
            'note' => $donnees['note'],
        ]);

        Journal::enregistrer(
            'passage_correction',
            "Correction : {$donnees['sens']} pour {$usager->name} par {$operateur->name} — motif : {$donnees['note']}"
        );

        return back()->with('succes', "Passage « {$donnees['sens']} » enregistré pour {$usager->name}.");
    }

    public function monHistorique()
    {
        $user = request()->user();

        return view('passages.historique', [
            'passages' => $user->passages()->latest()->paginate(25),
            'emprunts' => $user->emprunts()->with('document')->latest('emprunte_at')->paginate(25, ['*'], 'emprunts'),
        ]);
    }
}
