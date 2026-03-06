<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Diterima</title>
</head>
<body style="margin:0; padding:0; background:#f5f5f5; font-family: 'Segoe UI', Arial, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f5f5f5; padding:24px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,.06);">
                    <tr>
                        <td style="background:#1a3a4a; padding:24px 28px;">
                            <h1 style="margin:0; color:#ffffff; font-size:22px; font-weight:600;">Pembayaran Diterima</h1>
                            <p style="margin:8px 0 0; color:rgba(255,255,255,.9); font-size:14px;">{{ $site_title ?? 'IDSpeaker' }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 16px; color:#333; font-size:15px; line-height:1.6;">
                                @php
                                    $resolvedUserName = $user_name ?? ($user['name'] ?? 'Bapak/Ibu');
                                    $resolvedEventName = $event_name ?? ($reservation['event_name'] ?? '-');
                                    $resolvedEventCategoryName = $event_category_name ?? ($reservation['event_category_name'] ?? '');
                                @endphp
                                Halo {{ $resolvedUserName }},
                            </p>
                            <p style="margin:0 0 16px; color:#333; font-size:15px; line-height:1.6;">
                                Kami ingin menginformasikan bahwa <strong>pembayaran Anda telah kami terima dan reservasi telah diselesaikan</strong>.
                            </p>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f8f9fa; border-radius:6px; margin:16px 0;">
                                <tr>
                                    <td style="padding:16px;">
                                        <p style="margin:0 0 8px; color:#555; font-size:13px;"><strong>Acara</strong></p>
                                        <p style="margin:0; color:#333; font-size:15px; font-weight:600;">{{ $resolvedEventName }}</p>
                                        @if(!empty($resolvedEventCategoryName))
                                        <p style="margin:8px 0 0; color:#666; font-size:13px;">{{ $resolvedEventCategoryName }}</p>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                            <p style="margin:20px 0 0; color:#333; font-size:15px; line-height:1.6;">
                                Terima kasih atas kerja sama Anda. Jika ada pertanyaan, silakan hubungi kami melalui email atau telepon yang tercantum di situs kami.
                            </p>
                            <p style="margin:24px 0 0; color:#666; font-size:13px;">
                                Salam hormat,<br>
                                <strong>{{ $site_title ?? 'IDSpeaker' }}</strong>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 28px; border-top:1px solid #eee; background:#fafafa;">
                            <p style="margin:0; color:#999; font-size:11px; text-align:center;">
                                Email ini dikirim otomatis. Mohon tidak membalas ke alamat ini jika tidak ditujukan untuk percakapan.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
