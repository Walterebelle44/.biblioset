@extends('layouts.app')

@section('titre', 'Présences — Bibliothèque ENSPD')

@section('contenu')
<h4 class="mb-3">Présences du {{ now()->format('d/m/Y') }} <span class="text-muted small">(fermeture à {{ $heureFermeture }})</span></h4>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header fw-bold"><i class="bi bi-people"></i> Actuellement présents ({{ $presents->count() }})</div>
            <ul class="list-group list-group-flush">
                @forelse($presents as $p)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $p->user->name }}</span>
                        <span class="text-muted small">depuis {{ $p->created_at->format('H:i') }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Personne dans la bibliothèque.</li>
                @endforelse
            </ul>
        </div>

        <div class="card shadow-sm mt-3">
            <div class="card-header fw-bold"><i class="bi bi-pencil-square"></i> Enregistrement manuel / correction</div>
            <div class="card-body">
                <p class="small text-muted">Téléphone absent ou déchargé, oubli de scan : enregistrez le passage ici. Toute correction est journalisée.</p>
                <form method="post" action="{{ route('biblio.passages.correction') }}">
                    @csrf
                    <div class="mb-2">
                        <select name="user_id" class="form-select form-select-sm" required>
                            <option value="">— Usager —</option>
                            @foreach(\App\Models\User::where('statut', 'valide')->orderBy('name')->get() as $u)
                                <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->role }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <select name="sens" class="form-select form-select-sm" required>
                            <option value="entree">Entrée</option>
                            <option value="sortie">Sortie</option>
                        </select>
                    </div>
                    <div class="mb-2"><input name="note" class="form-control form-control-sm" placeholder="Motif (obligatoire)" required></div>
                    <button class="btn btn-sm btn-primary">Enregistrer</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header fw-bold"><i class="bi bi-list-check"></i> Tous les passages du jour</div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead><tr><th>Heure</th><th>Usager</th><th>Sens</th><th>Mode</th></tr></thead>
                    <tbody>
                    @forelse($passages as $p)
                        <tr>
                            <td>{{ $p->created_at->format('H:i:s') }}</td>
                            <td>{{ $p->user->name }}</td>
                            <td><span class="badge bg-{{ $p->sens === 'entree' ? 'success' : 'secondary' }}">{{ ucfirst($p->sens) }}</span></td>
                            <td class="small">
                                @if($p->correction)
                                    <span class="text-warning">Manuel — {{ $p->enregistrePar?->name }}</span>
                                    @if($p->note)<br><span class="text-muted">{{ $p->note }}</span>@endif
                                @else
                                    Scan QR
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Aucun passage aujourd'hui.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">{{ $passages->links() }}</div>
        </div>
    </div>
</div>
@endsection
