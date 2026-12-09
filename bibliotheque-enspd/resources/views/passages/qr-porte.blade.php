@extends('layouts.app')

@section('titre', 'QR de la porte — Bibliothèque ENSPD')

@section('contenu')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card fade-up text-center overflow-hidden">
            <div class="p-4" style="background:var(--b-grad);color:#fff">
                <i class="bi bi-qr-code display-4"></i>
                <h4 class="fw-bold mt-2 mb-0">QR code de la porte</h4>
            </div>
            <div class="card-body p-4">
                <p class="text-muted small">Imprimez et affichez ce code à l'entrée de la bibliothèque.
                Chaque usager connecté le scanne à l'entrée puis à la sortie.</p>
                <div class="qr-frame my-3"><div id="qr"></div></div>
                <p class="small text-break text-muted">{{ $url }}</p>
                <button class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer me-1"></i> Imprimer</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
new QRCode(document.getElementById('qr'), { text: @json($url), width: 220, height: 220 });
</script>
@endpush
