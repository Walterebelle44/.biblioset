@extends('layouts.app')

@section('titre', 'Emprunts — Bibliothèque ENSPD')

@section('contenu')
<h4 class="mb-3">Emprunts</h4>

<div class="card shadow-sm mb-4">
    <div class="card-header fw-bold"><i class="bi bi-box-arrow-right"></i> Enregistrer un emprunt direct</div>
    <div class="card-body">
        <form method="post" action="{{ route('biblio.emprunts.store') }}" class="row g-2 align-items-end">
            @csrf
            <div class="col-md-5">
                <label class="form-label small">Usager</label>
                <select name="user_id" class="form-select form-select-sm" required>
                    <option value="">— Choisir —</option>
                    @foreach($usagers as $u)
                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->role }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label small">Document disponible</label>
                <select name="document_id" class="form-select form-select-sm" required>
                    <option value="">— Choisir —</option>
                    @foreach(\App\Models\Document::where('actif', true)->where('disponibles', '>', 0)->orderBy('titre')->get() as $d)
                        <option value="{{ $d->id }}">{{ $d->titre }} ({{ $d->cote }} — {{ $d->disponibles }} dispo)</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-sm btn-primary w-100">Enregistrer</button></div>
        </form>
    </div>
</div>

<ul class="nav nav-tabs mb-3">
    <li class="nav-item"><a class="nav-link {{ !request('etat') ? 'active' : '' }}" href="{{ route('biblio.emprunts.index') }}">Tous</a></li>
    <li class="nav-item"><a class="nav-link {{ request('etat') === 'en_cours' ? 'active' : '' }}" href="?etat=en_cours">En cours</a></li>
    <li class="nav-item"><a class="nav-link {{ request('etat') === 'retard' ? 'active' : '' }}" href="?etat=retard">En retard</a></li>
    <li class="nav-item"><a class="nav-link {{ request('etat') === 'retournes' ? 'active' : '' }}" href="?etat=retournes">Retournés</a></li>
</ul>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Usager</th><th>Document</th><th>Emprunté</th><th>Échéance</th><th>Retour</th><th></th></tr></thead>
            <tbody>
            @forelse($emprunts as $e)
                <tr class="{{ $e->enRetard() ? 'table-danger' : '' }}">
                    <td>{{ $e->user->name }}</td>
                    <td>{{ $e->document->titre }}</td>
                    <td>{{ $e->emprunte_at->format('d/m/Y') }}</td>
                    <td>{{ $e->date_echeance->format('d/m/Y') }}</td>
                    <td>{{ $e->retourne_at ? $e->retourne_at->format('d/m/Y') : '—' }}</td>
                    <td class="text-end">
                        @if(!$e->retourne_at)
                            <form method="post" action="{{ route('biblio.emprunts.retour', $e) }}" class="d-inline">@csrf
                                <button class="btn btn-sm btn-success">Enregistrer le retour</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-muted p-3">Aucun emprunt.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $emprunts->links() }}</div>
</div>
@endsection
