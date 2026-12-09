@extends('layouts.app')

@section('titre', 'Paramètres — Bibliothèque ENSPD')

@section('contenu')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="mb-3">Paramètres</h4>
                <form method="post" action="{{ route('admin.parametres.update') }}">
                    @csrf
                    @foreach($parametres as $cle => $libelle)
                        <div class="row align-items-center mb-3">
                            <label class="col-sm-6 col-form-label">{{ $libelle }}</label>
                            <div class="col-sm-6">
                                <input name="{{ $cle }}" class="form-control" value="{{ old($cle, $valeurs[$cle]) }}">
                            </div>
                        </div>
                    @endforeach
                    <button class="btn btn-primary">Enregistrer</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm mt-4">
            <div class="card-body p-4">
                <h5 class="mb-2">QR code de la porte</h5>
                <p class="small text-muted">Le QR affiché à la porte contient un jeton secret. Régénérez-le en cas de fuite (les anciens QR imprimés cesseront de fonctionner).</p>
                <p class="small"><strong>Jeton actuel :</strong> <code>{{ $tokenPorte }}</code></p>
                <form method="post" action="{{ route('admin.parametres.token') }}" onsubmit="return confirm('Invalider tous les QR codes existants ?')">@csrf
                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-arrow-repeat"></i> Régénérer le QR</button>
                </form>
                <a href="{{ route('biblio.porte') }}" class="btn btn-outline-primary btn-sm mt-2">Voir le QR à imprimer</a>
            </div>
        </div>
    </div>
</div>
@endsection
