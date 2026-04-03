<div style="font-family: Arial, sans-serif; background-color: #f5f5f5; padding: 20px;">
    
    <div style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 6px; overflow: hidden; border: 1px solid #ddd;">
        
        <!-- Header -->
        <div style="background-color: #e9efec; padding: 20px; text-align: center;">
            <h2 style="margin: 0; color: #000;">Informations de connexion</h2>
        </div>
        <div style="height: 6px; background-color: #6bb3d6;"></div>

        <!-- Content -->
        <div style="padding: 20px; color: #333; line-height: 1.6;">
            
            <p>Bonjour Madame/Monsieur {{ $user->prenom }} {{ $user->nom }},</p>

            <p>
                Votre mot de passe sur la plateforme de suivi des équipements a été réinitialisé avec succès. Merci de trouver ci-joint vos paramètres de connexion à la plateforme
                de suivi des équipements.
            </p>

            <p><strong>Vos paramètres de connexion :</strong></p>

            <p>
                <strong>Email :</strong><br>
                <span style="color: #1a73e8;">{{ $user->email }}</span>
            </p>

            <p>
                <strong>Nouveau mot de passe : :</strong>
                {{ $password }}
            </p>
            <p>
                <strong>Poste :</strong><br>
                <span style="color: #1a73e8;">{{ $user->poste }}</span>
            </p>

            <p style="margin-top: 20px;">
                Notez que votre adresse email et votre mot de passe vous permettent de vous connecter à la plateforme à chaque utilisation.
                <br><br>
                En cas d’oubli de votre mot de passe, veuillez contacter notre équipe afin de procéder à sa réinitialisation.
            </p>
        </div>

        <!-- Footer section -->
        <div style="height: 6px; background-color: #6bb3d6;"></div>
        <div style="background-color: #e9efec; padding: 15px; text-align: center;">
            <strong>Plateforme de Suivi des Équipements</strong>
        </div>

    </div>

</div>