<div style="font-family: Arial, sans-serif; color: #333; line-height: 1.6; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 10px; background-color: #f9f9f9;">
    <h2 style="color: #0073e6;">Bonjour {{ $user->prenom }},</h2>

    <p>Votre mot de passe sur la plateforme de suivi des équipements a été réinitialisé avec succès.</p>
    
    <table style="width: 100%; margin-top: 20px; border-collapse: collapse;">
        <tr>
            <td style="padding: 10px; font-weight: bold; width: 150px;">Email :</td>
            <td style="padding: 10px;">{{ $user->email }}</td>
        </tr>
        <tr style="background-color: #f1f1f1;">
            <td style="padding: 10px; font-weight: bold;">Nouveau mot de passe :</td>
            <td style="padding: 10px;">{{ $password }}</td>
        </tr>
    </table>
    
    <p style="margin-top: 30px;">Nous vous invitons à vous connecter et à changer votre mot de passe si vous le souhaitez.</p>

    <p style="margin-top: 30px;">Cordialement,<br><strong>Notre équipe</strong></p>
</div>