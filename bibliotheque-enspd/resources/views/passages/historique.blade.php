@extends('layouts.app')

@section('titre', 'Mon historique — Bibliothèque ENSPD')

@section('contenu')
<h4 class="mb-3">Mon historique</h4>
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Passages</div>
            <table class="table table-sm mb-0">
                <thead><tr><th>Date</th><th>Heure</th><th>Sens</th></tr></thead>
                <tbody>
                @forelse($passages as $p)
                    <tr>
                        <td>{{ $p->created_at->format('d/m/Y') }}</td>
                        <td>{{ $p->created_at->format('H:i') }}</td>
                        <td><span class="badge bg-{{ $p->sens === 'entree' ? 'success' : 'secondary' }}">{{ ucfirst($p->sens) }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-muted">Aucun passage.</td></tr>
                @endforelse
                </tbody>
            </table>
            <div class="card-footer">{{ $passages->links() }}</div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Emprunts</div>
            <table class="table table-sm mb-0">
                <thead><tr><th>Document</th><th>Emprunté le</th><th>Échéance</th><th>Retour</th></tr></thead>
                <tbody>
                @forelse($emprunts as $e)
                    <tr>
                        <td>{{ $e->document->titre }}</td>
                        <td>{{ $e->emprunte_at->format('d/m/Y') }}</td>
                        <td>{{ $e->date_echeance->format('d/m/Y') }}</td>
                        <td>{{ $e->retourne_at ? $e->retourne_at->format('d/m/Y') : 'En cours' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-muted">Aucun emprunt.</td></tr>
                @endforelse
                </tbody>
            </table>
            <div class="card-footer">{{ $emprunts->links() }}</div>
        </div>
    </div>
</div>
@endsection
