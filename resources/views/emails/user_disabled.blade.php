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

    <div
        style="background-color: #f5f5f5; padding: 20px; font-family: Arial, sans-serif; font-size: 14px; color: #555; text-align: center;">

        <hr style="margin: 15px 0; border: none; border-top: 1px solid #ddd;">
        <p style="margin: 0; font-size: 12px; color: #777;">
            Cet email a été envoyé automatiquement, merci de ne pas y répondre.<br>
            &copy; 2026 <a href="https://www.delcomgroup.com" style="color: #1a73e8; text-decoration: none;">Delcom
                Group</a>. Tous droits réservés.
        </p>
    </div>
</body>

</html>