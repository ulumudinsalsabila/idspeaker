<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Reservasi — {{ option('SiteTitle', 'IDSpeaker') }}</title>
</head>

<body style="font-family: Arial, sans-serif; color: #334155; background-color: #f1f5f9; margin: 0; padding: 0;">
    <div style="min-height: 100%; padding: 24px 16px;">
        <!-- Header -->
        <div style="text-align: center; padding: 24px 16px; background-color: #fff; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
            <img src="{{ asset(option('logo', 'assets/images/logo.png')) }}" alt="{{ option('SiteTitle', 'IDSpeaker') }}" style="max-width: 160px; height: auto; display: block; margin: 0 auto;">
        </div>

        <!-- Intro -->
        <div style="width: 100%; margin: 0 auto; background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.06); margin-bottom: 20px;">
            <div style="padding: 28px 24px; border-left: 4px solid #dc2626;">
                @if($isUpdate)
                <h1 style="margin: 0 0 12px 0; font-size: 20px; color: #1e293b; font-weight: 600;">Reservasi Anda Telah Diperbarui</h1>
                <p style="margin: 0 0 8px 0; font-size: 14px; color: #475569; line-height: 1.6;">Yth. <strong>{{ $user['name'] }}</strong>,</p>
                <p style="margin: 0; font-size: 14px; color: #475569; line-height: 1.6;">Pembaruan data reservasi Anda telah kami terima. Berikut ringkasan reservasi yang tercatat dalam sistem kami.</p>
                @else
                <h1 style="margin: 0 0 12px 0; font-size: 20px; color: #1e293b; font-weight: 600;">Reservasi Anda Akan Kami Tinjau</h1>
                <p style="margin: 0 0 8px 0; font-size: 14px; color: #475569; line-height: 1.6;">Yth. <strong>{{ $user['name'] }}</strong>,</p>
                <p style="margin: 0 0 12px 0; font-size: 14px; color: #475569; line-height: 1.6;">Terima kasih telah mempercayakan acara Anda kepada kami. Reservasi yang Anda kirimkan telah kami terima dan sedang dalam proses peninjauan.</p>
                <p style="margin: 0; font-size: 13px; color: #64748b; line-height: 1.5;"><strong>Langkah selanjutnya:</strong> Tim kami akan memverifikasi ketersediaan pembicara dan mengirimkan konfirmasi serta panduan pembayaran ke email ini dalam waktu 1–2 hari kerja.</p>
                @endif
            </div>
        </div>

            <!-- Detail Reservasi -->
            <div style="width: 100%; margin: 0 auto; background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.06); margin-bottom: 20px;">
                <div style="padding: 24px;">
                    <h2 style="margin: 0 0 16px 0; font-size: 17px; color: #1e293b; font-weight: 600;">Detail Reservasi</h2>
                    <p style="margin: 0 0 16px 0; font-size: 13px; color: #64748b; line-height: 1.5;">Ringkasan acara dan jadwal yang Anda reservasi.</p>
                    <table class="reservation-detail" cellspacing="0" cellpadding="0" border="0" style="width: 100%;font-size: 14px;color: #333333;line-height: 1.6;border-collapse: collapse;">
                        <tbody>
                            <tr>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 0.6em 0.5em 0.6em 0;vertical-align: top;color: #737373;width: 9em;">Nama Acara</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 0.6em 0;vertical-align: top;color: #000;">{{ $reservation['event_name'] }}</td>
                            </tr>
                            <tr>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 0.6em 0.5em 0.6em 0;vertical-align: top;color: #737373;">Bidang Acara</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 0.6em 0;vertical-align: top;color: #000;">{{ $reservation['event_category_name'] }}</td>
                            </tr>
                            <tr>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 0.6em 0.5em 0.6em 0;vertical-align: top;color: #737373;">Deskripsi</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 0.6em 0;vertical-align: top;color: #000;">{{ $reservation['description'] ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td colspan="2" style="border-bottom: none;padding: 1em 0 0.3em 0;vertical-align: top;color: #333;font-weight: bold;font-size: 11pt;">Jadwal Acara</td>
                            </tr>
                            @foreach($reservation['schedules'] as $index => $schedule)
                            <tr>
                                <td colspan="2" style="border-bottom: none;padding: 0.5em 0 0.2em 0;vertical-align: top;color: #333;font-weight: bold;font-size: 10pt;">Sesi {{ $index + 1 }}</td>
                            </tr>
                            <tr>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 0.6em 0.5em 0.6em 0;vertical-align: top;color: #737373;">Topik</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 0.6em 0;vertical-align: top;color: #000;">{{ $schedule['topic_name'] }}</td>
                            </tr>
                            <tr>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 0.6em 0.5em 0.6em 0;vertical-align: top;color: #737373;">Judul Sesi</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 0.6em 0;vertical-align: top;color: #000;">{{ $schedule['session_name'] }}</td>
                            </tr>
                            <tr>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 0.6em 0.5em 0.6em 0;vertical-align: top;color: #737373;">Tipe</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 0.6em 0;vertical-align: top;color: #000;">{{ isset($schedule['is_offline']) && $schedule['is_offline'] == 1 ? 'Offline' : 'Online' }}</td>
                            </tr>
                            @if(isset($schedule['is_offline']) && $schedule['is_offline'])
                            <tr>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 0.6em 0.5em 0.6em 0;vertical-align: top;color: #737373;">Alamat</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 0.6em 0;vertical-align: top;color: #000;">{{ $schedule['address'] ?? '-' }}</td>
                            </tr>
                            @endif
                            <tr>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 0.6em 0.5em 0.6em 0;vertical-align: top;color: #737373;">Tanggal</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 0.6em 0;vertical-align: top;color: #000;">{{ \Carbon\Carbon::parse($schedule['date'])->locale('id')->isoFormat('D MMMM YYYY') }}</td>
                            </tr>
                            <tr>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 0.6em 0.5em 0.6em 0;vertical-align: top;color: #737373;">Waktu</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 0.6em 0;vertical-align: top;color: #000;">{{ $schedule['time_start'] }} - {{ $schedule['time_end'] }}</td>
                            </tr>
                            <tr>
                                <td style="border-bottom: none;padding: 0.6em 0.5em 0.6em 0;vertical-align: top;color: #737373;">Pembicara</td>
                                <td style="border-bottom: none;padding: 0.6em 0 1em 0;vertical-align: top;color: #000;">
                                    <table class="speaker-detail" cellspacing="0" cellpadding="0" border="0" style="width: 100%;font-size: 12px;color: #000;line-height: 1.5;border-collapse: collapse;border: 1px solid #DCDEE1;">
                                        <tr>
                                            <th style="padding: 0.5em 0.4em;text-align: left;background-color: #64748b;color: #fff;font-size: 10pt;border: 1px solid #475569;">Prioritas</th>
                                            <th style="padding: 0.5em 0.4em;text-align: left;background-color: #64748b;color: #fff;font-size: 10pt;border: 1px solid #475569;">Nama</th>
                                            <th style="padding: 0.5em 0.4em;text-align: left;background-color: #64748b;color: #fff;font-size: 10pt;border: 1px solid #475569;">Keahlian</th>
                                            <th style="padding: 0.5em 0.4em;text-align: left;background-color: #64748b;color: #fff;font-size: 10pt;border: 1px solid #475569;">Institusi</th>
                                            <th style="padding: 0.5em 0.4em;text-align: left;background-color: #64748b;color: #fff;font-size: 10pt;border: 1px solid #475569;">Harga</th>
                                        </tr>
                                        @foreach($schedule['speakers'] as $speaker)
                                        <tr>
                                            <td style="padding: 0.5em 0.4em;border: 1px solid #DCDEE1;background-color: #f8fafc;">@if($speaker['priority'] == 1) Utama @else Pengganti {{ ($speaker['priority'] ?? 1) - 1 }} @endif</td>
                                            <td style="padding: 0.5em 0.4em;border: 1px solid #DCDEE1;background-color: #f8fafc;">{{ $speaker['name'] ?? '-' }}</td>
                                            <td style="padding: 0.5em 0.4em;border: 1px solid #DCDEE1;background-color: #f8fafc;">{{ $speaker['expertise'] ?? '-' }}</td>
                                            <td style="padding: 0.5em 0.4em;border: 1px solid #DCDEE1;background-color: #f8fafc;">@if(empty($speaker['company']) || (isset($speaker['company']) && $speaker['company'] == ($speaker['name'] ?? ''))) Personal @else {{ $speaker['company'] }} @endif</td>
                                            <td style="padding: 0.5em 0.4em;border: 1px solid #DCDEE1;background-color: #f8fafc;">{{ 'Rp' . number_format($speaker['price'] ?? 0, 0, ',', '.') }}</td>
                                        </tr>
                                        @endforeach
                                    </table>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pembayaran -->
            <div style="width: 100%; margin: 0 auto; background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.06); margin-bottom: 20px;">
                <div style="padding: 24px;">
                    <h2 style="margin: 0 0 12px 0; font-size: 17px; color: #1e293b; font-weight: 600;">Informasi Pembayaran</h2>
                    <p style="margin: 0 0 8px 0; font-size: 14px; color: #475569; line-height: 1.6;"><strong>Estimasi biaya:</strong> {{ isset($reservation['price']) && $reservation['price'] > 0 ? 'Rp ' . number_format($reservation['price'], 0, ',', '.') : 'Akan dikonfirmasi setelah ketersediaan pembicara disetujui.' }}</p>
                    <p style="margin: 0; font-size: 13px; color: #64748b; line-height: 1.6;">Panduan pembayaran akan kami kirimkan melalui email setelah reservasi dikonfirmasi. Estimasi di atas mencakup tarif pembicara utama dan PPN; jika menggunakan pembicara pengganti, total akan disesuaikan.</p>
                </div>
            </div>

            <!-- Kebijakan Pembatalan -->
            <div style="width: 100%; margin: 0 auto; background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.06); margin-bottom: 20px;">
                <div style="padding: 24px;">
                    <h2 style="margin: 0 0 12px 0; font-size: 17px; color: #1e293b; font-weight: 600;">Pembatalan</h2>
                    <p style="margin: 0; font-size: 13px; color: #475569; line-height: 1.6;">Untuk membatalkan atau mengubah reservasi, silakan hubungi tim kami melalui WhatsApp: <a href="{{ option('WhatsApp', 'https://wa.me/62895411149046') }}" style="color: #dc2626; text-decoration: none; font-weight: 500;">Hubungi via WhatsApp</a>.</p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div style="text-align: center; padding: 20px 16px; font-size: 12px; color: #94a3b8;">
            <p style="margin: 0;">&copy; {{ date('Y') }} {{ option('SiteTitle', 'IDSpeaker') }}. Semua hak dilindungi.</p>
        </div>
    </div>
</body>

</html>