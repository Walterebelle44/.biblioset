@extends('layouts.app')

@section('titre', 'Mes emprunts — Bibliothèque ENSPD')

@section('contenu')
<h4 class="mb-3">Mes emprunts en cours</h4>
<div class="card shadow-sm mb-4">
    <table class="table table-hover mb-0">
        <thead><tr><th>Document</th><th>Emprunté le</th><th>Échéance</th><th>Statut</th></tr></thead>
        <tbody>
        @forelse($emprunts as $e)
            <tr>
                <td>{{ $e->document->titre }}</td>
                <td>{{ $e->emprunte_at->format('d/m/Y') }}</td>
                <td>{{ $e->date_echeance->format('d/m/Y') }}</td>
                <td>
                    @if($e->enRetard())
                        <span class="badge bg-danger">En retard de {{ $e->joursRetard() }} j</span>
                    @else
                        <span class="badge bg-success">En cours</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-muted p-3">Aucun emprunt en cours.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<h5 class="mb-3">Historique des retours</h5>
<div class="card shadow-sm">
    <table class="table table-sm mb-0">
        <thead><tr><th>Document</th><th>Emprunté le</th><th>Retourné le</th></tr></thead>
        <tbody>
        @forelse($historique as $e)
            <tr>
                <td>{{ $e->document->titre }}</td>
                <td>{{ $e->emprunte_at->format('d/m/Y') }}</td>
                <td>{{ $e->retourne_at->format('d/m/Y') }}</td>
            </tr>
        @empty
            <tr><td colspan="3" class="text-muted p-3">Aucun retour.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="card-footer">{{ $historique->links() }}</div>
</div>
@endsection
