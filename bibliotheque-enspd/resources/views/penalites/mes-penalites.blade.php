@extends('layouts.app')

@section('titre', 'Mes pénalités — Bibliothèque ENSPD')

@section('contenu')
<h4 class="mb-3">Mes pénalités</h4>
<p class="text-muted small">Les pénalités se paient sur place au comptoir de la bibliothèque (100 FCFA / jour / document de retard).</p>
<div class="card shadow-sm">
    <table class="table table-hover mb-0">
        <thead><tr><th>Document</th><th>Retard</th><th>Montant</th><th>Statut</th></tr></thead>
        <tbody>
        @forelse($penalites as $p)
            <tr>
                <td>{{ $p->emprunt->document->titre }}</td>
                <td>{{ $p->jours_retard }} j</td>
                <td>{{ number_format($p->montant, 0, ',', ' ') }} FCFA</td>
                <td>
                    @if($p->payee)
                        <span class="badge bg-success">Payée le {{ $p->payee_at->format('d/m/Y') }}</span>
                    @else
                        <span class="badge bg-danger">Impayée</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-muted p-3">Aucune pénalité.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="card-footer">{{ $penalites->links() }}</div>
</div>
@endsection
