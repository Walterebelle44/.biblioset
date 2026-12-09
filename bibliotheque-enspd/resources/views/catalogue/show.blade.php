@extends('layouts.app')

@section('titre', $document->titre.' — Bibliothèque ENSPD')

@section('contenu')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <span class="badge bg-secondary">{{ $document->typeLibelle() }}</span>
                <h4 class="mt-2">{{ $document->titre }}</h4>
                <table class="table table-sm mt-3">
                    <tr><th style="width:35%">Auteur</th><td>{{ $document->auteur ?: '—' }}</td></tr>
                    <tr><th>Filière</th><td>{{ $document->filiere ?: '—' }}</td></tr>
                    <tr><th>Année</th><td>{{ $document->annee ?: '—' }}</td></tr>
                    <tr><th>Cote</th><td>{{ $document->cote }}</td></tr>
                    <tr><th>Exemplaires</th><td>{{ $document->disponibles }} disponible(s) sur {{ $document->quantite }}</td></tr>
                </table>
                @if($document->resume)<p>{{ $document->resume }}</p>@endif

                @guest
                    <a href="{{ route('connexion') }}" class="btn btn-primary">Connectez-vous pour réserver</a>
                @else
                    @if($maReservation)
                        <div class="alert alert-success mb-0">Réservé jusqu'au {{ $maReservation->expire_at->format('d/m/Y à H:i') }} — retirez-le au comptoir.</div>
                    @elseif($document->estDisponible())
                        <form method="post" action="{{ route('reservations.reserver', $document) }}">@csrf
                            <button class="btn btn-primary"><i class="bi bi-bookmark-plus"></i> Réserver (24 h)</button>
                        </form>
                    @else
                        <div class="alert alert-secondary mb-0">Document indisponible pour le moment.</div>
                    @endif
                @endguest
            </div>
        </div>
    </div>
</div>
@endsection
