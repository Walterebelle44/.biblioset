@extends('layouts.app')

@section('titre', 'Tableau de bord — Bibliothèque ENSPD')

@section('contenu')
<div class="d-flex align-items-center justify-content-between mb-4 fade-up">
    <div>
        <h4 class="fw-bold mb-0">Bonjour {{ $user->name }}</h4>
        <span class="text-muted small">{{ ucfirst(str_replace('_', ' ', $user->role)) }}@if($user->filiere) · {{ $user->filiere }}@endif</span>
    </div>
    <a href="{{ route('scanner') }}" class="btn btn-primary"><i class="bi bi-qr-code-scan me-1"></i> Scanner la porte</a>
</div>

@if($bloque)
    <div class="alert alert-warning shadow-sm fade-up"><i class="bi bi-exclamation-triangle me-1"></i>
        <strong>Emprunts bloqués</strong> : document en retard ou pénalité impayée. Régularisez votre situation au comptoir.
    </div>
@endif

@if($user->justificatif_expire_at && $user->justificatif_expire_at->lte(now()->addDays(30)))
    <div class="alert alert-info shadow-sm fade-up">
        <i class="bi bi-arrow-repeat me-1"></i> Votre justificatif arrive à échéance le <strong>{{ $user->justificatif_expire_at->format('d/m/Y') }}</strong> (année académique).
        <form method="post" action="{{ route('justificatif.renouveler') }}" enctype="multipart/form-data" class="d-flex gap-2 mt-2">
            @csrf
            <input type="file" name="justificatif" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png" required>
            <button class="btn btn-sm btn-primary">Renouveler</button>
        </form>
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6 fade-up">
        <div class="card card-stat {{ $present ? 'success' : '' }} h-100"><div class="card-body d-flex align-items-center gap-3">
            <span class="stat-icon {{ $present ? 'success' : '' }}"><i class="bi bi-{{ $present ? 'door-open' : 'door-closed' }}"></i></span>
            <div>
                <div class="fs-5 fw-bold">{{ $present ? 'Présent' : 'Absent' }}</div>
                <div class="text-muted small">Aujourd'hui</div>
            </div>
        </div></div>
    </div>
    <div class="col-md-3 col-6 fade-up fade-up-1">
        <div class="card card-stat h-100"><div class="card-body d-flex align-items-center gap-3">
            <span class="stat-icon"><i class="bi bi-book"></i></span>
            <div>
                <div class="fs-5 fw-bold">{{ $emprunts->count() }}{{ $user->limiteEmprunts() ? ' / '.$user->limiteEmprunts() : '' }}</div>
                <div class="text-muted small">Emprunts en cours</div>
            </div>
        </div></div>
    </div>
    <div class="col-md-3 col-6 fade-up fade-up-2">
        <div class="card card-stat accent h-100"><div class="card-body d-flex align-items-center gap-3">
            <span class="stat-icon accent"><i class="bi bi-bookmark"></i></span>
            <div>
                <div class="fs-5 fw-bold">{{ $reservations->count() }}</div>
                <div class="text-muted small">Réservations actives</div>
            </div>
        </div></div>
    </div>
    <div class="col-md-3 col-6 fade-up fade-up-3">
        <div class="card card-stat danger h-100"><div class="card-body d-flex align-items-center gap-3">
            <span class="stat-icon danger"><i class="bi bi-cash-coin"></i></span>
            <div>
                <div class="fs-5 fw-bold">{{ number_format($penalites->sum('montant'), 0, ',', ' ') }} F</div>
                <div class="text-muted small">Pénalités impayées</div>
            </div>
        </div></div>
    </div>
</div>

@if($user->estBibliothecaireOuAdmin())
    <h6 class="fw-bold text-muted text-uppercase small mb-2">Espace bibliothécaire</h6>
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6 fade-up"><a href="{{ route('biblio.comptes') }}" class="text-decoration-none"><div class="card card-lift h-100 text-center"><div class="card-body">
            <div class="fs-3 fw-bold text-warning">{{ $comptesEnAttente }}</div>
            <div class="small text-muted">Comptes à valider</div>
        </div></div></a></div>
        <div class="col-md-3 col-6 fade-up fade-up-1"><a href="{{ route('biblio.presences') }}" class="text-decoration-none"><div class="card card-lift h-100 text-center"><div class="card-body">
            <div class="fs-3 fw-bold" style="color:var(--b-primary)">{{ $presentsAujourdhui }}</div>
            <div class="small text-muted">Entrées aujourd'hui</div>
        </div></div></a></div>
        <div class="col-md-3 col-6 fade-up fade-up-2"><a href="{{ route('biblio.emprunts.index', ['etat' => 'retard']) }}" class="text-decoration-none"><div class="card card-lift h-100 text-center"><div class="card-body">
            <div class="fs-3 fw-bold text-danger">{{ $empruntsEnRetard }}</div>
            <div class="small text-muted">Emprunts en retard</div>
        </div></div></a></div>
        <div class="col-md-3 col-6 fade-up fade-up-3"><a href="{{ route('biblio.penalites.index', ['etat' => 'impayees']) }}" class="text-decoration-none"><div class="card card-lift h-100 text-center"><div class="card-body">
            <div class="fs-3 fw-bold" style="color:var(--b-success)">{{ number_format($penalitesImpayees, 0, ',', ' ') }} F</div>
            <div class="small text-muted">Pénalités impayées</div>
        </div></div></a></div>
    </div>
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('biblio.documents.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> Ajouter un document</a>
        <a href="{{ route('biblio.documents.index') }}" class="btn btn-outline-secondary"><i class="bi bi-journal-bookmark me-1"></i> Gérer le catalogue</a>
        <a href="{{ route('biblio.reservations.index') }}" class="btn btn-outline-secondary"><i class="bi bi-bookmark me-1"></i> Réservations</a>
        <a href="{{ route('biblio.porte') }}" class="btn btn-outline-secondary"><i class="bi bi-qr-code me-1"></i> QR de la porte</a>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-6 fade-up">
        <div class="card h-100">
            <div class="card-header py-3"><i class="bi bi-book me-1" style="color:var(--b-primary)"></i> Mes emprunts en cours</div>
            <ul class="list-group list-group-flush">
                @forelse($emprunts as $e)
                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <div>
                            <div class="fw-semibold">{{ $e->document->titre }}</div>
                            <div class="small text-muted"><i class="bi bi-calendar-event"></i> Échéance : {{ $e->date_echeance->format('d/m/Y') }}</div>
                        </div>
                        @if($e->enRetard()) <span class="badge rounded-pill text-bg-danger">En retard</span>
                        @else <span class="badge rounded-pill text-bg-success">En cours</span> @endif
                    </li>
                @empty
                    <li class="list-group-item text-muted py-4 text-center">Aucun emprunt en cours.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-lg-6 fade-up fade-up-1">
        <div class="card h-100">
            <div class="card-header py-3"><i class="bi bi-clock-history me-1" style="color:var(--b-primary)"></i> Mes derniers passages</div>
            <ul class="list-group list-group-flush">
                @forelse($derniersPassages as $p)
                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span>
                            <i class="bi bi-{{ $p->sens === 'entree' ? 'box-arrow-in-right' : 'box-arrow-right' }} me-1" style="color:{{ $p->sens === 'entree' ? 'var(--b-success)' : 'var(--b-primary)' }}"></i>
                            {{ ucfirst($p->sens) }}
                        </span>
                        <span class="text-muted small">{{ $p->created_at->format('d/m/Y H:i') }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted py-4 text-center">Aucun passage enregistré.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

<div class="card mt-4 fade-up fade-up-2">
    <div class="card-body p-4">
        <div class="d-flex align-items-start gap-3">
            <span class="stat-icon"><i class="bi bi-fingerprint"></i></span>
            <div class="flex-grow-1">
                <h6 class="fw-bold mb-1">Connexion biométrique (clé d'accès)</h6>
                <p class="small text-muted mb-2">Enregistrez l'empreinte ou le visage de cet appareil pour vous connecter sans mot de passe. Les données biométriques restent sur votre appareil.</p>
                <button class="btn btn-outline-primary btn-sm" id="btn-add-passkey"><i class="bi bi-plus-lg me-1"></i> Ajouter une clé sur cet appareil</button>
                <span id="passkey-msg" class="small ms-2"></span>
                <ul class="mt-2 small mb-0">
                    @foreach($user->webauthnCredentials as $c)
                        <li>{{ $c->nom }} — ajoutée le {{ $c->created_at->format('d/m/Y') }}
                            <form method="post" action="{{ route('passkeys.detruire', $c) }}" class="d-inline">@csrf @method('DELETE')
                                <button class="btn btn-link btn-sm text-danger p-0">supprimer</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const btn = document.getElementById('btn-add-passkey');
const msg = document.getElementById('passkey-msg');
const csrf = document.querySelector('meta[name=csrf-token]').content;
const b64ToBuf = b => Uint8Array.from(atob(b.replace(/-/g, '+').replace(/_/g, '/')), c => c.charCodeAt(0));
const bufToB64 = b => btoa(String.fromCharCode(...new Uint8Array(b))).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');

btn.addEventListener('click', async () => {
    msg.textContent = '';
    try {
        const optRes = await fetch('{{ route('passkeys.options-creation') }}', {
            method: 'POST', headers: { 'X-CSRF-TOKEN': csrf }
        });
        const options = await optRes.json();
        if (options.erreur) throw new Error(options.erreur);

        options.challenge = b64ToBuf(options.challenge);
        options.user.id = b64ToBuf(options.user.id);
        if (options.excludeCredentials) {
            options.excludeCredentials = options.excludeCredentials.map(c => ({ ...c, id: b64ToBuf(c.id) }));
        }

        const cred = await navigator.credentials.create({ publicKey: options });
        const res = await fetch('{{ route('passkeys.enregistrer') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({
                nom: 'Appareil du ' + new Date().toLocaleDateString('fr-FR'),
                credential: JSON.stringify({
                    id: cred.id,
                    rawId: bufToB64(cred.rawId),
                    type: cred.type,
                    response: {
                        clientDataJSON: bufToB64(cred.response.clientDataJSON),
                        attestationObject: bufToB64(cred.response.attestationObject),
                    },
                    clientExtensionResults: cred.getClientExtensionResults(),
                })
            })
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.erreur || 'Échec');
        location.reload();
    } catch (e) {
        msg.textContent = e.message || 'Enregistrement impossible sur cet appareil.';
    }
});
</script>
@endpush
