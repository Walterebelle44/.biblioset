@extends('layouts.app')

@section('titre', 'Accueil — Bibliothèque ENSPD')

@section('contenu')
<div class="row align-items-center g-4">
    <div class="col-lg-7">
        <h1 class="display-6 fw-bold" style="color:#1b3a6b">Bibliothèque de l'ENSPD de Douala</h1>
        <p class="lead">Consultez le catalogue, réservez vos documents et enregistrez vos passages à l'entrée et à la sortie grâce au QR code de la porte.</p>
        <div class="d-flex gap-2 flex-wrap">
            @guest
                <a class="btn btn-primary" href="{{ route('inscription') }}">Créer un compte</a>
                <a class="btn btn-outline-primary" href="{{ route('connexion') }}">Se connecter</a>
            @else
                <a class="btn btn-primary" href="{{ route('catalogue') }}"><i class="bi bi-search"></i> Consulter le catalogue</a>
                <a class="btn btn-outline-primary" href="{{ route('scanner') }}"><i class="bi bi-qr-code-scan"></i> Enregistrer un passage</a>
            @endguest
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card card-stat shadow-sm">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-collection"></i> {{ $nbDocuments }} documents au catalogue</h5>
                <p class="text-muted mb-0">Livres, mémoires, rapports, revues scientifiques et supports de cours.</p>
            </div>
        </div>
        <div class="card shadow-sm mt-3">
            <div class="card-body">
                <h6 class="fw-bold"><i class="bi bi-info-circle"></i> Bon à savoir</h6>
                <ul class="small mb-0">
                    <li>Emprunt : 14 jours — pénalité de 100 FCFA / jour / document de retard.</li>
                    <li>Réservation : à retirer sous 24 h au comptoir.</li>
                    <li>3 documents simultanés (étudiant, personnel), 5 pour les enseignants.</li>
                    <li>Scannez le QR code de la porte à chaque entrée et sortie.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
