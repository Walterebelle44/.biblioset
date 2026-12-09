@extends('layouts.app')

@section('titre', 'Scanner la porte — Bibliothèque ENSPD')

@section('contenu')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4 text-center">
                <h4><i class="bi bi-qr-code-scan"></i> Enregistrer un passage</h4>
                <p class="text-muted small">Scannez le QR code affiché à la porte de la bibliothèque.
                Le sens (entrée ou sortie) est détecté automatiquement.</p>

                <div id="lecteur" class="mx-auto" style="max-width:400px"></div>
                <div id="resultat-scan" class="mt-3"></div>
                <p class="small text-muted mt-2">Ne photographiez pas le QR code : scannez-le directement à la porte.</p>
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
