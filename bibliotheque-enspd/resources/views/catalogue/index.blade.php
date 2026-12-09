@extends('layouts.app')

@section('titre', 'Catalogue — Bibliothèque ENSPD')

@section('contenu')
<h4 class="mb-3">Catalogue</h4>

<form method="get" class="card shadow-sm mb-4">
    <div class="card-body row g-2 align-items-end">
        <div class="col-md-2">
            <label class="form-label small">Type</label>
            <select name="type" class="form-select form-select-sm">
                <option value="">Tous</option>
                @foreach($types as $val => $lib)
                    <option value="{{ $val }}" @selected(request('type') === $val)>{{ $lib }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Filière</label>
            <select name="filiere" class="form-select form-select-sm">
                <option value="">Toutes</option>
                @foreach($filieres as $f)
                    <option value="{{ $f }}" @selected(request('filiere') === $f)>{{ $f }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Titre</label>
            <input name="titre" class="form-control form-control-sm" value="{{ request('titre') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Auteur</label>
            <input name="auteur" class="form-control form-control-sm" value="{{ request('auteur') }}">
        </div>
        <div class="col-md-1">
            <label class="form-label small">Année</label>
            <input name="annee" type="number" class="form-control form-control-sm" value="{{ request('annee') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Disponibilité</label>
            <select name="disponibilite" class="form-select form-select-sm">
                <option value="">Toutes</option>
                <option value="disponible" @selected(request('disponibilite') === 'disponible')>Disponible</option>
                <option value="indisponible" @selected(request('disponibilite') === 'indisponible')>Indisponible</option>
            </select>
        </div>
        <div class="col-md-1">
            <button class="btn btn-sm btn-primary w-100"><i class="bi bi-search"></i></button>
        </div>
    </div>
</form>

<div class="row g-3">
    @forelse($documents as $doc)
        <div class="col-md-4 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <span class="badge bg-secondary mb-1">{{ $doc->typeLibelle() }}</span>
                    <h6 class="card-title mb-1">{{ $doc->titre }}</h6>
                    <div class="small text-muted">
                        {{ $doc->auteur ?: 'Auteur inconnu' }}@if($doc->annee) — {{ $doc->annee }}@endif<br>
                        Cote : {{ $doc->cote }}@if($doc->filiere) · {{ $doc->filiere }}@endif
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                    @if($doc->estDisponible())
                        <span class="badge bg-success">Disponible ({{ $doc->disponibles }})</span>
                    @else
                        <span class="badge bg-danger">Indisponible</span>
                    @endif
                    <a href="{{ route('documents.show', $doc) }}" class="btn btn-sm btn-outline-primary">Détails</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-info">Aucun document ne correspond à votre recherche.</div></div>
    @endforelse
</div>

<div class="mt-3">{{ $documents->links() }}</div>
@endsection
