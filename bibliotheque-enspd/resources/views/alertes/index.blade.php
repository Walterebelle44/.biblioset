@extends('layouts.app')

@section('titre', 'Alertes — Bibliothèque ENSPD')

@section('contenu')
<h4 class="mb-3">Alertes</h4>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm border-danger">
            <div class="card-header fw-bold text-danger"><i class="bi bi-exclamation-triangle"></i> Emprunts en retard ({{ $empruntsEnRetard->count() }})</div>
            <ul class="list-group list-group-flush">
                @forelse($empruntsEnRetard as $e)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $e->user->name }} — {{ $e->document->titre }}</span>
                        <span class="badge bg-danger">{{ $e->joursRetard() }} j de retard</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Aucun retard.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm border-warning">
            <div class="card-header fw-bold text-warning"><i class="bi bi-door-open"></i> Sorties manquantes ({{ $sortiesManquantes->count() }})</div>
            <ul class="list-group list-group-flush">
                @forelse($sortiesManquantes as $p)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $p->user->name }}</span>
                        <span class="text-muted small">entrée à {{ $p->created_at->format('H:i') }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Toutes les sorties sont enregistrées.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold"><i class="bi bi-hourglass-split"></i> Réservations expirant bientôt</div>
            <ul class="list-group list-group-flush">
                @forelse($reservationsExpirant as $r)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $r->user->name }} — {{ $r->document->titre }}</span>
                        <span class="text-muted small">{{ $r->expire_at->format('H:i') }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Aucune.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold"><i class="bi bi-file-earmark-person"></i> Justificatifs à renouveler (30 j)</div>
            <ul class="list-group list-group-flush">
                @forelse($justificatifsExpirant as $u)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $u->name }}</span>
                        <span class="text-muted small">{{ $u->justificatif_expire_at->format('d/m/Y') }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Aucun.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
