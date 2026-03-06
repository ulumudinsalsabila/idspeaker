<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Disetujui — {{ option('SiteTitle', 'IDSpeaker') }}</title>
</head>

<body style="font-family: Arial, sans-serif; color: #334155; background-color: #f1f5f9; margin: 0; padding: 0;">
    <div style="min-height: 100%; padding: 24px 16px;">
        <!-- Header -->
        <div style="text-align: center; padding: 24px 16px; background-color: #fff; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
            <img src="{{ asset(option('logo', 'assets/images/logo.png')) }}" alt="{{ option('SiteTitle', 'IDSpeaker') }}" style="max-width: 160px; height: auto; display: block; margin: 0 auto;">
        </div>

        <!-- Intro - Approval -->
        <div style="width: 100%; margin: 0 auto; background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.06); margin-bottom: 20px;">
            <div style="padding: 28px 24px; border-left: 4px solid #16a34a;">
                <h1 style="margin: 0 0 12px 0; font-size: 20px; color: #1e293b; font-weight: 600;">Reservasi Anda Telah Disetujui</h1>
                <p style="margin: 0 0 8px 0; font-size: 14px; color: #475569; line-height: 1.6;">Yth. <strong>{{ $user['name'] }}</strong>,</p>
                <p style="margin: 0 0 12px 0; font-size: 14px; color: #475569; line-height: 1.6;">Terima kasih atas kepercayaan Anda. Kami dengan senang hati memberitahukan bahwa reservasi acara <strong>{{ $reservation['event_name'] }}</strong> telah disetujui oleh tim kami.</p>
                <p style="margin: 0; font-size: 13px; color: #64748b; line-height: 1.5;"><strong>Langkah selanjutnya:</strong> Tim kami akan segera menghubungi Anda melalui email atau nomor telepon yang terdaftar untuk memberikan panduan pembayaran dan konfirmasi jadwal. Apabila ada pertanyaan, jangan ragu untuk menghubungi kami.</p>
            </div>
        </div>

        @if(!empty($payment_confirm_url))
        <!-- CTA: Konfirmasi Pembayaran -->
        <div style="width: 100%; margin: 0 auto; background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.06); margin-bottom: 20px;">
            <div style="padding: 22px 24px; border-left: 4px solid #0ea5e9;">
                <h2 style="margin: 0 0 10px 0; font-size: 16px; color: #1e293b; font-weight: 600;">Konfirmasi Pembayaran</h2>
                <p style="margin: 0 0 14px 0; font-size: 13px; color: #475569; line-height: 1.6;">Setelah melakukan transfer, silakan unggah bukti pembayaran melalui tautan berikut.</p>
                <a href="{{ $payment_confirm_url }}" style="display: inline-block; background: #0ea5e9; color: #fff; text-decoration: none; padding: 10px 14px; border-radius: 6px; font-size: 13px; font-weight: 600;">Buka Halaman Konfirmasi Pembayaran</a>
                <p style="margin: 10px 0 0 0; font-size: 12px; color: #64748b; line-height: 1.5;">Jika tombol tidak bisa diklik, salin tautan ini: <br><span style="word-break: break-all;">{{ $payment_confirm_url }}</span></p>
            </div>
        </div>
        @endif

        <!-- Detail Reservasi -->
        <div style="width: 100%; margin: 0 auto; background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.06); margin-bottom: 20px;">
            <div style="padding: 24px;">
                <h2 style="margin: 0 0 16px 0; font-size: 17px; color: #1e293b; font-weight: 600;">Detail Reservasi</h2>
                <p style="margin: 0 0 16px 0; font-size: 13px; color: #64748b; line-height: 1.5;">Ringkasan acara dan jadwal yang telah disetujui.</p>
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

        <!-- Quotation / Rincian Penawaran -->
        @if(isset($quotation) && !empty($quotation['items']))
        <div style="width: 100%; margin: 0 auto; background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.06); margin-bottom: 20px;">
            <div style="padding: 24px;">
                <h2 style="margin: 0 0 8px 0; font-size: 17px; color: #1e293b; font-weight: 600;">Quotation / Penawaran Harga</h2>
                <p style="margin: 0 0 16px 0; font-size: 13px; color: #64748b;">Rincian biaya per sesi sesuai pemilihan pembicara.</p>
                @foreach($quotation['items'] as $qItem)
                <div style="margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
                    <p style="margin: 0 0 8px 0; font-size: 13px; font-weight: 600; color: #334155;">Sesi {{ $qItem['session_index'] }} — {{ $qItem['session_name'] }}</p>
                    <p style="margin: 0 0 8px 0; font-size: 12px; color: #64748b;">Topik: {{ $qItem['topic_name'] }}</p>
                    <table cellspacing="0" cellpadding="0" border="0" style="width: 100%; font-size: 13px; border-collapse: collapse;">
                        <thead>
                            <tr style="background-color: #f1f5f9;">
                                <th style="padding: 8px 10px; text-align: left; border: 1px solid #e2e8f0;">Pembicara</th>
                                <th style="padding: 8px 10px; text-align: right; border: 1px solid #e2e8f0; width: 100px;">Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($qItem['lines'] as $line)
                            <tr>
                                <td style="padding: 8px 10px; border: 1px solid #e2e8f0;">{{ $line['speaker_name'] }} @if($line['priority'] == 1) (Utama) @else (Pengganti) @endif</td>
                                <td style="padding: 8px 10px; border: 1px solid #e2e8f0; text-align: right;">Rp {{ number_format($line['price'], 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                            <tr style="background-color: #f8fafc;">
                                <td style="padding: 8px 10px; border: 1px solid #e2e8f0; font-weight: 600;">Subtotal Sesi {{ $qItem['session_index'] }}</td>
                                <td style="padding: 8px 10px; border: 1px solid #e2e8f0; text-align: right; font-weight: 600;">Rp {{ number_format($qItem['subtotal'], 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                @endforeach
                <table cellspacing="0" cellpadding="0" border="0" style="width: 100%; font-size: 15px; margin-top: 8px;">
                    <tr>
                        <td style="padding: 12px 0; border-top: 2px solid #334155; font-weight: 700; color: #1e293b;">Total Estimasi</td>
                        <td style="padding: 12px 0; border-top: 2px solid #334155; text-align: right; font-weight: 700; color: #1e293b;">Rp {{ number_format($quotation['total'], 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
        </div>
        @endif

        <!-- Informasi Pembayaran -->
        <div style="width: 100%; margin: 0 auto; background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.06); margin-bottom: 20px;">
            <div style="padding: 24px;">
                <h2 style="margin: 0 0 12px 0; font-size: 17px; color: #1e293b; font-weight: 600;">Informasi Pembayaran</h2>
                <p style="margin: 0 0 8px 0; font-size: 14px; color: #475569; line-height: 1.6;"><strong>Estimasi biaya:</strong> {{ isset($reservation['price']) && $reservation['price'] > 0 ? 'Rp ' . number_format($reservation['price'], 0, ',', '.') : 'Akan dikonfirmasi oleh tim kami.' }}</p>
                <p style="margin: 0 0 6px 0; font-size: 14px; color: #475569; line-height: 1.6;"><strong>Nomor rekening:</strong> {{ ($account_number ?? option('BankAccountNumber')) ?: '—' }}</p>
                <p style="margin: 0 0 12px 0; font-size: 14px; color: #475569; line-height: 1.6;"><strong>Bank:</strong> {{ ($bank_name ?? option('BankName')) ?: 'BCA a/n Lifeguru' }}</p>
                <p style="margin: 0; font-size: 13px; color: #64748b; line-height: 1.6;">Silakan transfer ke rekening di atas sesuai estimasi biaya. Setelah transfer, tim kami akan mengirimkan konfirmasi dan panduan selanjutnya melalui email atau WhatsApp.</p>
            </div>
        </div>

        <!-- Kontak -->
        <div style="width: 100%; margin: 0 auto; background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.06); margin-bottom: 20px;">
            <div style="padding: 24px;">
                <h2 style="margin: 0 0 12px 0; font-size: 17px; color: #1e293b; font-weight: 600;">Butuh Bantuan?</h2>
                <p style="margin: 0; font-size: 13px; color: #475569; line-height: 1.6;">Untuk pertanyaan atau perubahan reservasi, silakan hubungi tim kami: <a href="{{ option('WhatsApp', 'https://wa.me/62895411149046') }}" style="color: #16a34a; text-decoration: none; font-weight: 500;">Hubungi via WhatsApp</a>.</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div style="text-align: center; padding: 20px 16px; font-size: 12px; color: #94a3b8;">
        <p style="margin: 0;">&copy; {{ date('Y') }} {{ option('SiteTitle', 'IDSpeaker') }}. Semua hak dilindungi.</p>
    </div>
</body>

</html>
