<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votre avis nous interesse</title>
</head>
<body style="margin:0; padding:0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color:#f5f5f4;">
<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f5f5f4;">
    <tr>
        <td align="center" style="padding: 40px 20px;">
            <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:16px; overflow:hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -2px rgba(0,0,0,0.1);">

                <!-- Header -->
                <tr>
                    <td style="background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%); padding:40px 30px; text-align:center;">
                        <!-- Stars decoration -->
                        <table cellpadding="0" cellspacing="0" style="margin: 0 auto 20px auto;">
                            <tr>
                                <td style="padding:0 4px;">
                                    <span style="font-size:24px; opacity:0.4;">⭐</span>
                                </td>
                                <td style="padding:0 4px;">
                                    <span style="font-size:28px; opacity:0.6;">⭐</span>
                                </td>
                                <td style="padding:0 4px;">
                                    <span style="font-size:32px;">⭐</span>
                                </td>
                                <td style="padding:0 4px;">
                                    <span style="font-size:28px; opacity:0.6;">⭐</span>
                                </td>
                                <td style="padding:0 4px;">
                                    <span style="font-size:24px; opacity:0.4;">⭐</span>
                                </td>
                            </tr>
                        </table>
                        <h1 style="color:#ffffff; margin:0 0 8px 0; font-size:26px; font-weight:600; letter-spacing:-0.5px;">
                            Votre avis compte !
                        </h1>
                        <p style="color:#c9a227; margin:0; font-size:15px; font-weight:500;">
                            Aidez-nous a nous ameliorer
                        </p>
                    </td>
                </tr>

                <!-- Content -->
                <tr>
                    <td style="padding:40px 35px; color:#333333; font-size:16px; line-height:1.6;">
                        <p style="margin:0 0 20px 0; font-size:17px;">
                            Bonjour{{ isset($guestName) ? ' <strong>' . $guestName . '</strong>' : '' }},
                        </p>

                        <p style="margin:0 0 25px 0; color:#6b7280;">
                            Nous esperons que vous avez passe un agreable moment lors de notre evenement ! Votre retour est precieux pour nous aider a organiser des evenements toujours plus reussis.
                        </p>

                        <!-- Event Reminder Card -->
                        <table width="100%" cellpadding="0" cellspacing="0" style="background:#f9fafb; border:1px solid #e7e5e4; border-radius:16px; margin-bottom:30px;">
                            <tr>
                                <td style="padding:20px 25px;">
                                    <table cellpadding="0" cellspacing="0" width="100%">
                                        <tr>
                                            <td style="vertical-align:middle; padding-right:20px;">
                                                <!-- Date badge -->
                                                <table cellpadding="0" cellspacing="0">
                                                    <tr>
                                                        <td style="background:linear-gradient(135deg, #c9a227 0%, #a68521 100%); border-radius:12px; padding:12px 16px; text-align:center;">
                                                            <div style="font-size:22px; font-weight:700; color:#ffffff; line-height:1;">
                                                                {{ \Carbon\Carbon::parse($event->event_date)->format('d') }}
                                                            </div>
                                                            <div style="font-size:11px; font-weight:600; color:rgba(255,255,255,0.85); text-transform:uppercase; letter-spacing:0.5px;">
                                                                {{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('M') }}
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                            <td style="vertical-align:middle;">
                                                <p style="margin:0 0 4px 0; font-size:11px; font-weight:600; color:#c9a227; text-transform:uppercase; letter-spacing:0.5px;">
                                                    Evenement passe
                                                </p>
                                                <h3 style="margin:0 0 6px 0; font-size:18px; color:#0a0a0a; font-weight:600;">
                                                    {{ $event->title }}
                                                </h3>
                                                <p style="margin:0; font-size:14px; color:#6b7280;">
                                                    📍 {{ $event->location }}
                                                </p>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>

                        <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:15px;">
                            <tr>
                                <td align="center">
                                    <a href="{{$url}}"
                                       style="
                                           background: linear-gradient(135deg, #c9a227 0%, #a68521 100%);
                                           color:#ffffff;
                                           text-decoration:none;
                                           padding:16px 40px;
                                           border-radius:12px;
                                           display:inline-block;
                                           font-weight:600;
                                           font-size:16px;
                                           box-shadow: 0 4px 14px rgba(201,162,39,0.4);
                                       ">
                                        ✍️ Donner mon avis
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Thank you note -->
                <tr>
                    <td style="padding:0 35px 30px 35px;">
                        <table width="100%" cellpadding="0" cellspacing="0" style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:12px;">
                            <tr>
                                <td style="padding:16px 20px;">
                                    <table cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td style="vertical-align:top; padding-right:12px;">
                                                <span style="font-size:20px;">💚</span>
                                            </td>
                                            <td style="vertical-align:middle;">
                                                <p style="margin:0; font-size:14px; color:#166534; line-height:1.5;">
                                                    <strong>Merci d'avance !</strong> Votre retour nous aide a creer des evenements qui vous ressemblent.
                                                </p>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Divider -->
                <tr>
                    <td style="padding:0 35px;">
                        <table width="100%" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="border-top:1px solid #e7e5e4;"></td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="padding:25px 35px; text-align:center;">
                        <p style="margin:0 0 10px 0; font-size:13px; color:#6b7280;">
                            Vous recevez cet email car vous avez participe a cet evenement.
                        </p>
                        <p style="margin:0; font-size:12px; color:#9ca3af;">
                            Ce lien de feedback est valable pendant 7 jours.
                        </p>
                    </td>
                </tr>

                <!-- Brand Footer -->
                <tr>
                    <td style="background-color:#f9fafb; padding:20px; text-align:center;">
                        <table cellpadding="0" cellspacing="0" style="margin:0 auto;">
                            <tr>
                                <td style="padding-right:8px; vertical-align:middle;">
                                    <span style="display:inline-block; width:8px; height:8px; background:linear-gradient(135deg, #c9a227 0%, #a68521 100%); border-radius:2px;"></span>
                                </td>
                                <td style="vertical-align:middle;">
                                    <span style="font-size:13px; font-weight:600; color:#0a0a0a;">{{ config('app.name', 'Events') }}</span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

            </table>

            <!-- Bottom text -->
            <table width="600" cellpadding="0" cellspacing="0" style="margin-top:20px;">
                <tr>
                    <td style="text-align:center; font-size:12px; color:#9ca3af;">
                        &copy; {{ date('Y') }} {{ config('app.name', 'Events') }}. Tous droits reserves.
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
