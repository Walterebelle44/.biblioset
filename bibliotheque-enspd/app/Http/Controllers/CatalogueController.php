<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    public function index(Request $request)
    {
        $documents = Document::query()
            ->where('actif', true)
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->input('type')))
            ->when($request->filled('filiere'), fn ($q) => $q->where('filiere', 'like', '%'.$request->input('filiere').'%'))
            ->when($request->filled('titre'), fn ($q) => $q->where('titre', 'like', '%'.$request->input('titre').'%'))
            ->when($request->filled('auteur'), fn ($q) => $q->where('auteur', 'like', '%'.$request->input('auteur').'%'))
            ->when($request->filled('annee'), fn ($q) => $q->where('annee', $request->input('annee')))
            ->when($request->filled('disponibilite'), function ($q) use ($request) {
                $request->input('disponibilite') === 'disponible'
                    ? $q->where('disponibles', '>', 0)
                    : $q->where('disponibles', 0);
            })
            ->orderBy('titre')
            ->paginate(12)
            ->withQueryString();

        return view('catalogue.index', [
            'documents' => $documents,
            'types' => Document::TYPES,
            'filieres' => Document::where('actif', true)->whereNotNull('filiere')->distinct()->orderBy('filiere')->pluck('filiere'),
        ]);
    }

    public function show(Document $document)
    {
        abort_unless($document->actif || request()->user()?->estBibliothecaireOuAdmin(), 404);

        return view('catalogue.show', [
            'document' => $document,
            'maReservation' => request()->user()
                ? $document->reservations()->where('user_id', request()->user()->id)->where('statut', 'active')->first()
                : null,
        ]);
    }
}
