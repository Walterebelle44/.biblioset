@extends('layouts.app')

@section('titre', 'Scanner la porte — Bibliothèque ENSPD')

@section('contenu')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card fade-up overflow-hidden">
            <div class="text-center p-4" style="background:var(--b-grad);color:#fff">
                <i class="bi bi-qr-code-scan display-4"></i>
                <h4 class="fw-bold mt-2 mb-1">Enregistrer un passage</h4>
                <p class="small opacity-75 mb-0">Scannez le QR code affiché à la porte.<br>Le sens (entrée ou sortie) est détecté automatiquement.</p>
            </div>
            <div class="card-body p-4 text-center">
                <div id="lecteur" class="mx-auto scan-pulse overflow-hidden" style="max-width:400px;border-radius:1rem"></div>
                <div id="resultat-scan" class="mt-3"></div>
                <p class="small text-muted mt-3 mb-0"><i class="bi bi-shield-check me-1"></i> Ne photographiez pas le QR code : scannez-le directement à la porte.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
const csrf = document.querySelector('meta[name=csrf-token]').content;
const resultat = document.getElementById('resultat-scan');
let traite = false;

function extraireToken(texte) {
    const m = texte.match(/\/porte\/([0-9a-fA-F-]{36})/);
    return m ? m[1] : null;
}

async function surScan(texte) {
    if (traite) return;
    const token = extraireToken(texte);
    if (!token) {
        resultat.innerHTML = '<div class="alert alert-warning">Ce QR code ne correspond pas à la porte de la bibliothèque.</div>';
        return;
    }
    traite = true;
    try {
        const res = await fetch('{{ route('passages.enregistrer') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ token })
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.erreur || 'Erreur');
        resultat.innerHTML = `<div class="alert alert-${data.sens === 'entree' ? 'success' : 'info'} fs-5">
            <i class="bi bi-check-circle"></i> ${data.message} à ${data.heure}.</div>`;
        setTimeout(() => location.href = '{{ route('tableau-de-bord') }}', 2000);
    } catch (e) {
        traite = false;
        resultat.innerHTML = `<div class="alert alert-danger">${e.message}</div>`;
    }
}

const scanner = new Html5Qrcode('lecteur');
Html5Qrcode.getCameras().then(cams => {
    if (cams.length) {
        scanner.start({ facingMode: 'environment' }, { fps: 8, qrbox: 240 }, surScan, () => {});
    } else {
        resultat.innerHTML = '<div class="alert alert-warning">Aucune caméra détectée.</div>';
    }
}).catch(() => {
    resultat.innerHTML = '<div class="alert alert-warning">Caméra inaccessible — autorisez l\'accès à la caméra.</div>';
});
</script>
@endpush
