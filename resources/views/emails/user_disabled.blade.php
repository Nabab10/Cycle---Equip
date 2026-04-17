<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Compte désactivé</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.5; color:#111;">
<p>Bonjour {{ $user->prenom }} {{ $user->nom }},</p>

<p>Nous vous informons que <strong>votre compte a été désactivé</strong>.</p>

<p>Si vous pensez qu’il s’agit d’une erreur, veuillez contacter votre administrateur.</p>

<p style="margin-top:24px;">Cordialement,<br>{{ config('app.name') }}</p>
</body>
</html>

