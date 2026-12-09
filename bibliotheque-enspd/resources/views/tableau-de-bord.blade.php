@extends('layouts.app')

@section('titre', 'Tableau de bord — Bibliothèque ENSPD')

@section('contenu')
<h4 class="mb-3">Bonjour {{ $user->name }}</h4>

@if($bloque)
    <div class="alert alert-warning"><i class="bi bi-exclamation-triangle"></i>
        Vos emprunts sont bloqués : document en retard ou pénalité impayée. Régularisez votre situation au comptoir.
    </div>
@endif

@if($user->justificatif_expire_at && $user->justificatif_expire_at->lte(now()->addDays(30)))
    <div class="alert alert-info">
        <i class="bi bi-arrow-repeat"></i> Votre justificatif arrive à échéance le {{ $user->justificatif_expire_at->format('d/m/Y') }} (année académique).
        <form method="post" action="{{ route('justificatif.renouveler') }}" enctype="multipart/form-data" class="d-flex gap-2 mt-2">
            @csrf
            <input type="file" name="justificatif" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png" required>
            <button class="btn btn-sm btn-primary">Renouveler</button>
        </form>
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card card-stat shadow-sm"><div class="card-body">
            <div class="fs-4 fw-bold">{{ $present ? 'Présent' : 'Absent' }}</div>
            <div class="text-muted small">Statut aujourd'hui</div>
            <a href="{{ route('scanner') }}" class="btn btn-sm btn-outline-primary mt-2"><i class="bi bi-qr-code-scan"></i> Scanner la porte</a>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card card-stat shadow-sm"><div class="card-body">
            <div class="fs-4 fw-bold">{{ $emprunts->count() }} / {{ $user->limiteEmprunts() }}</div>
            <div class="text-muted small">Emprunts en cours</div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card card-stat shadow-sm"><div class="card-body">
            <div class="fs-4 fw-bold">{{ $reservations->count() }}</div>
            <div class="text-muted small">Réservations actives</div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card card-stat shadow-sm"><div class="card-body">
            <div class="fs-4 fw-bold">{{ number_format($penalites->sum('montant'), 0, ',', ' ') }} F</div>
            <div class="text-muted small">Pénalités impayées</div>
        </div></div>
    </div>
</div>

@if($user->estBibliothecaireOuAdmin())
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6"><div class="card shadow-sm text-center"><div class="card-body">
            <div class="fs-4 fw-bold text-warning">{{ $comptesEnAttente }}</div>
            <a href="{{ route('biblio.comptes') }}" class="small">Comptes à valider</a>
        </div></div></div>
        <div class="col-md-3 col-6"><div class="card shadow-sm text-center"><div class="card-body">
            <div class="fs-4 fw-bold">{{ $presentsAujourdhui }}</div>
            <a href="{{ route('biblio.presences') }}" class="small">Entrées aujourd'hui</a>
        </div></div></div>
        <div class="col-md-3 col-6"><div class="card shadow-sm text-center"><div class="card-body">
            <div class="fs-4 fw-bold text-danger">{{ $empruntsEnRetard }}</div>
            <a href="{{ route('biblio.emprunts.index', ['etat' => 'retard']) }}" class="small">Emprunts en retard</a>
        </div></div></div>
        <div class="col-md-3 col-6"><div class="card shadow-sm text-center"><div class="card-body">
            <div class="fs-4 fw-bold">{{ number_format($penalitesImpayees, 0, ',', ' ') }} F</div>
            <a href="{{ route('biblio.penalites.index', ['etat' => 'impayees']) }}" class="small">Pénalités impayées</a>
        </div></div></div>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold"><i class="bi bi-book"></i> Mes emprunts en cours</div>
            <ul class="list-group list-group-flush">
                @forelse($emprunts as $e)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            {{ $e->document->titre }}
                            <div class="small text-muted">Échéance : {{ $e->date_echeance->format('d/m/Y') }}</div>
                        </div>
                        @if($e->enRetard()) <span class="badge bg-danger">En retard</span> @endif
                    </li>
                @empty
                    <li class="list-group-item text-muted">Aucun emprunt en cours.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold"><i class="bi bi-clock-history"></i> Mes derniers passages</div>
            <ul class="list-group list-group-flush">
                @forelse($derniersPassages as $p)
                    <li class="list-group-item d-flex justify-content-between">
                        <span><i class="bi bi-{{ $p->sens === 'entree' ? 'box-arrow-in-right' : 'box-arrow-right' }}"></i> {{ ucfirst($p->sens) }}</span>
                        <span class="text-muted small">{{ $p->created_at->format('d/m/Y H:i') }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Aucun passage enregistré.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

<div class="card shadow-sm mt-4">
    <div class="card-body">
        <h6 class="fw-bold"><i class="bi bi-fingerprint"></i> Connexion biométrique (clé d'accès)</h6>
        <p class="small text-muted">Enregistrez l'empreinte ou le visage de cet appareil pour vous connecter sans mot de passe. Les données biométriques restent sur votre appareil.</p>
        <button class="btn btn-outline-dark btn-sm" id="btn-add-passkey"><i class="bi bi-plus-lg"></i> Ajouter une clé sur cet appareil</button>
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
