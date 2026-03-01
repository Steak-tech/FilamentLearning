<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmation de participation</title>
</head>
<body style="margin:0; padding:0; font-family: Arial, Helvetica, sans-serif; background-color:#f5f5f5;">
<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td align="center" style="padding: 40px 0;">
            <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:8px; overflow:hidden;">

                <!-- Header -->
                <tr>
                    <td style="background-color:#111827; padding:20px; text-align:center;">
                        <h1 style="color:#ffffff; margin:0; font-size:22px;">
                            Confirmation de participation 🎉
                        </h1>
                    </td>
                </tr>

                <!-- Content -->
                <tr>
                    <td style="padding:30px; color:#333333; font-size:16px; line-height:1.5;">
                        <p style="margin-top:0;">
                            Bonjour <strong>{{ $name }}</strong>,
                        </p>

                        <p>
                            Merci d’avoir confirmé votre présence à notre événement 🎉
                            Nous sommes ravis de vous compter parmi nous !
                        </p>

                        <p>
                            En cas d’imprévu, vous avez la possibilité d’annuler votre participation à tout moment via le bouton ci-dessous :
                        </p>

                        <p style="text-align:center; margin:30px 0;">
                            <a href="{{ url('/invitation/decline/' . $guestId) }}"
                               style="
                                       background-color:#ef4444;
                                       color:#ffffff;
                                       text-decoration:none;
                                       padding:12px 24px;
                                       border-radius:6px;
                                       display:inline-block;
                                       font-weight:bold;
                                   ">
                                Annuler ma participation
                            </a>
                        </p>

                        <p>
                            À très bientôt,<br>
                            <strong>L’équipe de l’événement</strong>
                        </p>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="background-color:#f3f4f6; padding:15px; text-align:center; font-size:12px; color:#6b7280;">
                        Cet email a été envoyé automatiquement, merci de ne pas y répondre.
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>
</body>
</html>
