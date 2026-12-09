<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titre', 'Bibliothèque ENSPD')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f5f6fa; }
        .navbar-enspd { background: #1b3a6b; }
        .badge-role { font-size: .7rem; }
        .card-stat { border-left: 4px solid #1b3a6b; }
        footer { font-size: .85rem; }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-enspd">
    <div class="container">
        <a class="navbar-brand" href="{{ route('accueil') }}"><i class="bi bi-book-half"></i> Bibliothèque ENSPD</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('catalogue') }}">Catalogue</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('tableau-de-bord') }}">Tableau de bord</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('scanner') }}">Scanner</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('emprunts.mes') }}">Mes emprunts</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('reservations.mes') }}">Mes réservations</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('historique') }}">Historique</a></li>
                    @if(auth()->user()->estBibliothecaireOuAdmin())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#">Bibliothécaire</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('biblio.presences') }}">Présences du jour</a></li>
                                <li><a class="dropdown-item" href="{{ route('biblio.documents.index') }}">Documents</a></li>
                                <li><a class="dropdown-item" href="{{ route('biblio.reservations.index') }}">Réservations</a></li>
                                <li><a class="dropdown-item" href="{{ route('biblio.emprunts.index') }}">Emprunts</a></li>
                                <li><a class="dropdown-item" href="{{ route('biblio.penalites.index') }}">Pénalités</a></li>
                                <li><a class="dropdown-item" href="{{ route('biblio.comptes') }}">Comptes à valider</a></li>
                                <li><a class="dropdown-item" href="{{ route('biblio.alertes') }}">Alertes</a></li>
                                <li><a class="dropdown-item" href="{{ route('biblio.porte') }}">QR de la porte</a></li>
                            </ul>
                        </li>
                    @endif
                    @if(auth()->user()->estAdmin())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#">Admin</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('admin.utilisateurs') }}">Utilisateurs</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.parametres') }}">Paramètres</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.journaux') }}">Journaux</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.statistiques') }}">Statistiques</a></li>
                            </ul>
                        </li>
                    @endif
                @endauth
            </ul>
            <ul class="navbar-nav">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('connexion') }}">Connexion</a></li>
                    <li class="nav-item"><a class="btn btn-outline-light btn-sm ms-lg-2" href="{{ route('inscription') }}">Inscription</a></li>
                @else
                    <li class="nav-item">
                        <span class="nav-link">
                            {{ auth()->user()->name }}
                            <span class="badge bg-secondary badge-role">{{ str_replace('_', ' ', auth()->user()->role) }}</span>
                        </span>
                    </li>
                    <li class="nav-item">
                        <form method="post" action="{{ route('deconnexion') }}">@csrf
                            <button class="btn btn-outline-light btn-sm ms-lg-2">Déconnexion</button>
                        </form>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('succes'))
        <div class="alert alert-success alert-dismissible">{{ session('succes') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('info'))
        <div class="alert alert-info alert-dismissible">{{ session('info') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('contenu')
</main>

<footer class="container text-muted text-center pb-3">
    Bibliothèque de l'ENSPD de Douala — Système de gestion des entrées, sorties et emprunts
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
