@extends('layouts.app')

@section('titre', 'Pénalités — Bibliothèque ENSPD')

@section('contenu')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Pénalités</h4>
    <span class="badge bg-danger fs-6">Impayées : {{ number_format($totalImpaye, 0, ',', ' ') }} FCFA</span>
</div>

<ul class="nav nav-tabs mb-3">
    <li class="nav-item"><a class="nav-link {{ !request('etat') ? 'active' : '' }}" href="{{ route('biblio.penalites.index') }}">Toutes</a></li>
    <li class="nav-item"><a class="nav-link {{ request('etat') === 'impayees' ? 'active' : '' }}" href="?etat=impayees">Impayées</a></li>
    <li class="nav-item"><a class="nav-link {{ request('etat') === 'payees' ? 'active' : '' }}" href="?etat=payees">Payées</a></li>
</ul>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Usager</th><th>Document</th><th>Retard</th><th>Montant</th><th>Statut</th><th></th></tr></thead>
            <tbody>
            @forelse($penalites as $p)
                <tr>
                    <td>{{ $p->user->name }}</td>
                    <td>{{ $p->emprunt->document->titre }}</td>
                    <td>{{ $p->jours_retard }} j</td>
                    <td>{{ number_format($p->montant, 0, ',', ' ') }} FCFA</td>
                    <td>
                        @if($p->payee)
                            <span class="badge bg-success">Payée le {{ $p->payee_at->format('d/m/Y') }}</span>
                            @if($p->encaisseePar)<br><small class="text-muted">par {{ $p->encaisseePar->name }}</small>@endif
                        @else
                            <span class="badge bg-danger">Impayée</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @if(!$p->payee)
                            <form method="post" action="{{ route('biblio.penalites.payer', $p) }}" class="d-inline" onsubmit="return confirm('Confirmer le paiement de {{ number_format($p->montant, 0, ',', ' ') }} FCFA ?')">@csrf
                                <button class="btn btn-sm btn-success">Encaisser</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-muted p-3">Aucune pénalité.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $penalites->links() }}</div>
</div>
@endsection
