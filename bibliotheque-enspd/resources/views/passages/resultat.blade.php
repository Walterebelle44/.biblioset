@extends('layouts.app')

@section('titre', 'Passage — Bibliothèque ENSPD')

@section('contenu')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm text-center">
            <div class="card-body p-5">
                @isset($erreur)
                    <i class="bi bi-x-circle text-danger" style="font-size:3rem"></i>
                    <h4 class="mt-3">Passage refusé</h4>
                    <p>{{ $erreur }}</p>
                @else
                    <i class="bi bi-{{ $present ? 'box-arrow-in-right text-success' : 'box-arrow-right text-primary' }}" style="font-size:3rem"></i>
                    <h4 class="mt-3">{{ $passage->sens === 'entree' ? 'Entrée enregistrée' : 'Sortie enregistrée' }}</h4>
                    <p class="text-muted">{{ $passage->created_at->format('d/m/Y à H:i:s') }}</p>
                    <a href="{{ route('tableau-de-bord') }}" class="btn btn-primary">Retour au tableau de bord</a>
                @endisset
            </div>
        </div>
    </div>
</div>
@endsection
