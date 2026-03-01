<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invitation a un evenement</title>
</head>
<body style="margin:0; padding:0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color:#f5f5f4;">
<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f5f5f4;">
    <tr>
        <td align="center" style="padding: 40px 20px;">
            <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:16px; overflow:hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -2px rgba(0,0,0,0.1);">

                <!-- Header with gradient -->
                <tr>
                    <td style="background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%); padding:40px 30px; text-align:center;">
                        <!-- Decorative element -->
                        <table cellpadding="0" cellspacing="0" style="margin: 0 auto 20px auto;">
                            <tr>
                                <td style="width:60px; height:60px; background: linear-gradient(135deg, #c9a227 0%, #a68521 100%); border-radius:16px; text-align:center; vertical-align:middle;">
                                    <span style="font-size:28px;">✉️</span>
                                </td>
                            </tr>
                        </table>
                        <h1 style="color:#ffffff; margin:0 0 8px 0; font-size:26px; font-weight:600; letter-spacing:-0.5px;">
                            Vous etes invite !
                        </h1>
                        <p style="color:#c9a227; margin:0; font-size:15px; font-weight:500;">
                            Une invitation speciale vous attend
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
                            Vous avez ete invite a participer a un evenement. Nous serions ravis de vous compter parmi nous !
                        </p>

                        <!-- Event Card -->
                        <table width="100%" cellpadding="0" cellspacing="0" style="background: linear-gradient(135deg, rgba(201,162,39,0.08) 0%, rgba(201,162,39,0.03) 100%); border:1px solid rgba(201,162,39,0.2); border-radius:16px; margin-bottom:30px;">
                            <tr>
                                <td style="padding:25px;">
                                    <h2 style="margin:0 0 20px 0; font-size:22px; color:#0a0a0a; font-weight:600;">
                                        {{ $event->title }}
                                    </h2>

                                    <!-- Date -->
                                    <table cellpadding="0" cellspacing="0" style="margin-bottom:12px;">
                                        <tr>
                                            <td style="width:32px; vertical-align:top; padding-top:2px;">
                                                <span style="color:#c9a227; font-size:18px;">📅</span>
                                            </td>
                                            <td style="color:#6b7280; font-size:15px;">
                                                {{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('l d F Y') }}
                                            </td>
                                        </tr>
                                    </table>

                                    <!-- Time -->
                                    <table cellpadding="0" cellspacing="0" style="margin-bottom:12px;">
                                        <tr>
                                            <td style="width:32px; vertical-align:top; padding-top:2px;">
                                                <span style="color:#c9a227; font-size:18px;">🕐</span>
                                            </td>
                                            <td style="color:#6b7280; font-size:15px;">
                                                {{ \Carbon\Carbon::parse($event->event_date)->format('H:i') }}
                                            </td>
                                        </tr>
                                    </table>

                                    <!-- Location -->
                                    <table cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td style="width:32px; vertical-align:top; padding-top:2px;">
                                                <span style="color:#c9a227; font-size:18px;">📍</span>
                                            </td>
                                            <td style="color:#6b7280; font-size:15px;">
                                                {{ $event->location }}
                                            </td>
                                        </tr>
                                    </table>

                                    @if($event->description)
                                    <!-- Description -->
                                    <table cellpadding="0" cellspacing="0" style="margin-top:20px; border-top:1px solid rgba(201,162,39,0.15); padding-top:20px;">
                                        <tr>
                                            <td style="color:#6b7280; font-size:14px; line-height:1.6;">
                                                {{ Str::limit($event->description, 200) }}
                                            </td>
                                        </tr>
                                    </table>
                                    @endif
                                </td>
                            </tr>
                        </table>

                        <p style="margin:0 0 30px 0; color:#6b7280; text-align:center;">
                            Merci de confirmer votre presence en cliquant sur l'un des boutons ci-dessous :
                        </p>

                        <!-- Action Buttons -->
                        <table width="100%" cellpadding="0" cellspacing="0">
                            <tr>
                                <td align="center" style="padding-bottom:15px;">
                                    <a href="{{ route('events.register', $event->event_id) }}"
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
                                        ✓ Je participe
                                    </a>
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
                            Vous avez recu cet email car quelqu'un vous a invite a cet evenement.
                        </p>
                        <p style="margin:0; font-size:12px; color:#9ca3af;">
                            Si vous pensez avoir recu cet email par erreur, vous pouvez l'ignorer.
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
