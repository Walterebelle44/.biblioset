@extends('layouts.app')

@section('titre', 'Accueil — Bibliothèque ENSPD')

@section('contenu')
<div class="hero mb-4 fade-up">
    <span class="badge badge-pill rounded-pill px-3 py-2 mb-3"><i class="bi bi-geo-alt me-1"></i> ENSPD — Douala</span>
    <h1 class="hero-title display-5">La bibliothèque,<br>à portée de scan.</h1>
    <p class="lead opacity-75 mb-4" style="max-width:34rem">
        Consultez le catalogue, réservez vos documents et enregistrez vos passages
        à l'entrée et à la sortie grâce au QR code de la porte.
    </p>
    <div class="d-flex gap-2 flex-wrap">
        @guest
            <a class="btn btn-light-hero px-4" href="{{ route('inscription') }}"><i class="bi bi-person-plus me-1"></i> Créer un compte</a>
            <a class="btn btn-glass px-4" href="{{ route('connexion') }}">Se connecter</a>
        @else
            <a class="btn btn-light-hero px-4" href="{{ route('catalogue') }}"><i class="bi bi-search me-1"></i> Consulter le catalogue</a>
            <a class="btn btn-glass px-4" href="{{ route('scanner') }}"><i class="bi bi-qr-code-scan me-1"></i> Scanner la porte</a>
        @endguest
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4 fade-up fade-up-1">
        <div class="card card-lift h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <span class="stat-icon"><i class="bi bi-collection"></i></span>
                <div>
                    <div class="fs-3 fw-bold">{{ $nbDocuments }}</div>
                    <div class="text-muted small">Documents au catalogue</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 fade-up fade-up-2">
        <div class="card card-lift h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <span class="stat-icon success"><i class="bi bi-qr-code-scan"></i></span>
                <div>
                    <div class="fs-3 fw-bold">QR</div>
                    <div class="text-muted small">Entrées & sorties tracées</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 fade-up fade-up-3">
        <div class="card card-lift h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <span class="stat-icon accent"><i class="bi bi-phone"></i></span>
                <div>
                    <div class="fs-3 fw-bold">24 h</div>
                    <div class="text-muted small">Pour retirer une réservation</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card fade-up fade-up-3">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-1" style="color:var(--b-primary)"></i> Bon à savoir</h6>
        <div class="row g-3 small">
            <div class="col-md-4 d-flex gap-2">
                <i class="bi bi-calendar-check fs-5" style="color:var(--b-primary)"></i>
                <span>Emprunt de <strong>14 jours</strong> — pénalité de <strong>100 FCFA / jour</strong> par document de retard.</span>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <i class="bi bi-stack fs-5" style="color:var(--b-success)"></i>
                <span><strong>3 documents</strong> simultanés (étudiant, personnel), <strong>5</strong> pour les enseignants.</span>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <i class="bi bi-upc-scan fs-5" style="color:var(--b-accent)"></i>
                <span>Scannez le QR code de la porte <strong>à chaque entrée et sortie</strong>.</span>
            </div>
        </div>
    </div>
</div>
@endsection
