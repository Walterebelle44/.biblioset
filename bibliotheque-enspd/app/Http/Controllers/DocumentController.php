<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Journal;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $documents = Document::query()
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w
                ->where('titre', 'like', '%'.$request->input('q').'%')
                ->orWhere('auteur', 'like', '%'.$request->input('q').'%')
                ->orWhere('cote', 'like', '%'.$request->input('q').'%')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('bibliothecaire.documents.index', compact('documents'));
    }

    public function create()
    {
        return view('bibliothecaire.documents.form', ['document' => new Document, 'types' => Document::TYPES]);
    }

    public function store(Request $request)
    {
        $donnees = $this->valider($request);
        $donnees['disponibles'] = $donnees['quantite'];
        $document = Document::create($donnees);

        Journal::enregistrer('document_ajoute', "Document « {$document->titre} » ({$document->cote}) ajouté");

        return redirect()->route('biblio.documents.index')->with('succes', 'Document ajouté.');
    }

    public function edit(Document $document)
    {
        return view('bibliothecaire.documents.form', ['document' => $document, 'types' => Document::TYPES]);
    }

    public function update(Request $request, Document $document)
    {
        $donnees = $this->valider($request, $document->id);
        $document->update($donnees);

        Journal::enregistrer('document_modifie', "Document « {$document->titre} » ({$document->cote}) modifié");

        return redirect()->route('biblio.documents.index')->with('succes', 'Document modifié.');
    }

    public function destroy(Document $document)
    {
        if ($document->emprunts()->whereNull('retourne_at')->exists()
            || $document->reservations()->where('statut', 'active')->exists()) {
            return back()->withErrors(['document' => 'Impossible : ce document a des emprunts ou réservations en cours. Désactivez-le à la place.']);
        }

        $document->update(['actif' => false]);
        Journal::enregistrer('document_retire', "Document « {$document->titre} » ({$document->cote}) retiré du catalogue");

        return back()->with('succes', 'Document retiré du catalogue.');
    }

    private function valider(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'type' => ['required', Rule::in(array_keys(Document::TYPES))],
            'titre' => ['required', 'string', 'max:255'],
            'auteur' => ['nullable', 'string', 'max:255'],
            'filiere' => ['nullable', 'string', 'max:120'],
            'annee' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'cote' => ['required', 'string', 'max:60', Rule::unique('documents', 'cote')->ignore($id)],
            'quantite' => ['required', 'integer', 'min:1', 'max:500'],
            'disponibles' => ['nullable', 'integer', 'min:0', 'lte:quantite'],
            'resume' => ['nullable', 'string', 'max:2000'],
            'actif' => ['boolean'],
        ]) + ['actif' => $request->boolean('actif', true)];
    }
}
