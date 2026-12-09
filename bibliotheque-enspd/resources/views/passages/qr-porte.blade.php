@extends('layouts.app')

@section('titre', 'QR de la porte — Bibliothèque ENSPD')

@section('contenu')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm text-center">
            <div class="card-body p-4">
                <h4><i class="bi bi-qr-code"></i> QR code de la porte</h4>
                <p class="text-muted small">Imprimez et affichez ce code à l'entrée de la bibliothèque.
                Chaque usager connecté le scanne à l'entrée puis à la sortie.</p>
                <div id="qr" class="d-inline-block my-3 border p-3 bg-white"></div>
                <p class="small text-break text-muted">{{ $url }}</p>
                <button class="btn btn-outline-secondary btn-sm" onclick="window.print()"><i class="bi bi-printer"></i> Imprimer</button>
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
