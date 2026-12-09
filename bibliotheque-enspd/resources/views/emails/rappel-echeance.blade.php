<!DOCTYPE html>
<html lang="fr">
<body style="font-family: sans-serif;">
    <h2>Rappel de retour — Bibliothèque de l'ENSPD</h2>
    <p>Bonjour {{ $emprunt->user->name }},</p>
    <p>Le document <strong>« {{ $emprunt->document->titre }} »</strong> (cote {{ $emprunt->document->cote }})
       doit être retourné au plus tard le <strong>{{ $emprunt->date_echeance->format('d/m/Y') }}</strong>.</p>
    <p>Au-delà de cette date, une pénalité de retard s'applique et vos nouveaux emprunts seront bloqués.</p>
    <p>— La bibliothèque de l'ENSPD de Douala</p>
</body>
</html>
