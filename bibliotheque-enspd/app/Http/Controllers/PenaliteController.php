<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use App\Models\Penalite;
use Illuminate\Http\Request;

class PenaliteController extends Controller
{
    public function mesPenalites()
    {
        return view('penalites.mes-penalites', [
            'penalites' => request()->user()->penalites()->with('emprunt.document')->latest()->paginate(15),
        ]);
    }

    public function index(Request $request)
    {
        $penalites = Penalite::with(['user', 'emprunt.document'])
            ->when($request->input('etat') === 'impayees', fn ($q) => $q->where('payee', false))
            ->when($request->input('etat') === 'payees', fn ($q) => $q->where('payee', true))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('bibliothecaire.penalites', [
            'penalites' => $penalites,
            'totalImpaye' => Penalite::where('payee', false)->sum('montant'),
        ]);
    }

    public function payer(Request $request, Penalite $penalite)
    {
        abort_if($penalite->payee, 422);

        $penalite->update([
            'payee' => true,
            'payee_at' => now(),
            'encaissee_par' => $request->user()->id,
        ]);

        Journal::enregistrer('penalite_payee', "Pénalité #{$penalite->id} de {$penalite->montant} FCFA encaissée auprès de {$penalite->user->name}");

        return back()->with('succes', "Pénalité de {$penalite->montant} FCFA enregistrée comme payée.");
    }
}
