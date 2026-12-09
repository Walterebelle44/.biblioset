<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Emprunt;
use App\Models\Reservation;
use App\Models\User;
use App\Services\BibliothequeService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class EmpruntController extends Controller
{
    public function __construct(private BibliothequeService $biblio) {}

    public function mesEmprunts()
    {
        return view('emprunts.mes-emprunts', [
            'emprunts' => request()->user()->empruntsEnCours()->with('document')->latest('emprunte_at')->get(),
            'historique' => request()->user()->emprunts()->with('document')->whereNotNull('retourne_at')->latest('retourne_at')->paginate(15),
        ]);
    }

    public function index(Request $request)
    {
        $emprunts = Emprunt::with(['user', 'document'])
            ->when($request->input('etat') === 'en_cours', fn ($q) => $q->whereNull('retourne_at'))
            ->when($request->input('etat') === 'retard', fn ($q) => $q->whereNull('retourne_at')->where('date_echeance', '<', now()))
            ->when($request->input('etat') === 'retournes', fn ($q) => $q->whereNotNull('retourne_at'))
            ->latest('emprunte_at')
            ->paginate(20)
            ->withQueryString();

        return view('bibliothecaire.emprunts', [
            'emprunts' => $emprunts,
            'usagers' => User::where('statut', 'valide')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'document_id' => ['required', 'exists:documents,id'],
        ]);

        try {
            $emprunt = $this->biblio->emprunter(
                User::findOrFail($donnees['user_id']),
                Document::findOrFail($donnees['document_id']),
                $request->user()
            );
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        return back()->with('succes', "Emprunt #{$emprunt->id} enregistré — échéance ".$emprunt->date_echeance->format('d/m/Y').'.');
    }

    public function retirerReservation(Request $request, Reservation $reservation)
    {
        try {
            $emprunt = $this->biblio->emprunter($reservation->user, $reservation->document, $request->user(), $reservation);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return redirect()->route('biblio.emprunts.index')
            ->with('succes', "Retrait enregistré : emprunt #{$emprunt->id}, échéance ".$emprunt->date_echeance->format('d/m/Y').'.');
    }

    public function retour(Request $request, Emprunt $emprunt)
    {
        abort_if($emprunt->retourne_at !== null, 422);

        $penalite = $this->biblio->retourner($emprunt, $request->user());

        return back()->with('succes', 'Retour enregistré.'.($penalite
            ? " Retard de {$penalite->jours_retard} j : pénalité de {$penalite->montant} FCFA."
            : ''));
    }
}
