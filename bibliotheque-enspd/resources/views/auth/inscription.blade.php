@extends('layouts.app')

@section('titre', 'Inscription — Bibliothèque ENSPD')

@section('contenu')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="mb-1">Créer un compte</h4>
                <p class="text-muted small">Votre compte sera activé après validation par le bibliothécaire. Joignez un justificatif (carte d'étudiant ou attestation).</p>
                <form method="post" action="{{ route('inscription') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nom complet</label>
                        <input name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Adresse e-mail</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Profil</label>
                            <select name="role" class="form-select" required>
                                <option value="etudiant" @selected(old('role') === 'etudiant')>Étudiant</option>
                                <option value="personnel" @selected(old('role') === 'personnel')>Personnel</option>
                                <option value="enseignant" @selected(old('role') === 'enseignant')>Enseignant</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Filière / service</label>
                            <input name="filiere" class="form-control" value="{{ old('filiere') }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Téléphone (facultatif)</label>
                        <input name="telephone" class="form-control" value="{{ old('telephone') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Justificatif <span class="text-muted">(carte d'étudiant, attestation — PDF, JPG, PNG, max 4 Mo)</span></label>
                        <input type="file" name="justificatif" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Mot de passe</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirmation</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <button class="btn btn-primary w-100">Envoyer ma demande d'inscription</button>
                </form>
                <p class="text-center small mt-3 mb-0">Déjà inscrit ? <a href="{{ route('connexion') }}">Se connecter</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
