@extends('layouts.app')

@section('titre', 'Passage — Bibliothèque ENSPD')

@section('contenu')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card fade-up text-center overflow-hidden">
            @isset($erreur)
                <div class="p-5" style="background:linear-gradient(135deg,#e11d48,#fb7185);color:#fff">
                    <i class="bi bi-x-circle display-2"></i>
                    <h4 class="fw-bold mt-3 mb-1">Passage refusé</h4>
                </div>
                <div class="card-body p-4">
                    <p>{{ $erreur }}</p>
                    <a href="{{ route('accueil') }}" class="btn btn-outline-primary">Retour à l'accueil</a>
                </div>
            @else
                <div class="p-5" style="background:{{ $present ? 'linear-gradient(135deg,#059669,#34d399)' : 'var(--b-grad)' }};color:#fff">
                    <i class="bi bi-{{ $present ? 'box-arrow-in-right' : 'box-arrow-right' }} display-2"></i>
                    <h4 class="fw-bold mt-3 mb-1">{{ $passage->sens === 'entree' ? 'Entrée enregistrée' : 'Sortie enregistrée' }}</h4>
                    <div class="opacity-75">{{ $passage->created_at->format('d/m/Y à H:i:s') }}</div>
                </div>
                <div class="card-body p-4">
                    <a href="{{ route('tableau-de-bord') }}" class="btn btn-primary">Retour au tableau de bord</a>
                </div>
            @endisset
        </div>
    </div>
</div>
@endsection
