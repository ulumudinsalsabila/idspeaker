<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body style="font-family: Arial, sans-serif;color: #333;background-color: #f2f2f2;margin: 0;padding: 0;">
    <div class="">
        <!-- Header -->
        <div class="content" style="padding: 0;">
            <div class="header" style="text-align: center;padding: 1.5em;">
                <img src="https://life-coach.id/assets/images/logo.png" alt="Lifeguru Logo" style="max-width: 170px;">
            </div>
        </div>

        <!-- Content -->
        <div class="content" style="padding: 0;">
            <div class="container" style="max-width: 45%;margin: 0 auto;background-color: #fff;border-radius: 8px;overflow: hidden;box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);margin-bottom: 20px;">
                <div class="booking-content" style="padding: 1.5em;border-radius: 3px;box-shadow: inset 0px 7px 0px 0px #f76363;font-size: 11pt;color: #555;line-height: 1.6;text-align: center;">
                    @if($isUpdate)
                    <h2 style="margin: 0;color: #f76363;margin-bottom: 1em;text-align: center;">Reservasi Anda Telah Diperbarui</h2>
                    <p style="padding: 0;margin: 0 0 0.5em 0;">Halo <strong>{{ $user['name'] }}</strong>,</p>
                    <p style="padding: 0;margin: 0 0 0.5em 0;">Kami telah mendeteksi adanya pembaruan data pada reservasi Anda dengan detail sebagai berikut.</p>
                    @else
                    <h2 style="margin: 0;color: #f76363;margin-bottom: 1em;text-align: center;">Reservasi Anda akan kami tinjau</h2>
                    <p style="padding: 0;margin: 0 0 0.5em 0;">Halo <strong>{{ $user['name'] }}</strong>,</p>
                    <p style="padding: 0;margin: 0 0 0.5em 0;">Terima kasih telah melakukan reservasi di platform kami. Kami akan segera meninjau reservasi Anda dengan detail sebagai berikut.</p>
                    @endif
                    <!-- Button untuk link ke reservasi saya. Lihat, edit, dan batalkan untuk user login -->
                    <!-- <a href="#" class="button" style="display: inline-block;padding: 10px 20px;background-color: #f76363;color: #fff;text-decoration: none;border-radius: 4px;font-weight: bold;margin-top: 1em;">Reservasi Saya</a> -->
                </div>
            </div>

            <div class="container" style="max-width: 45%;margin: 0 auto;background-color: #fff;border-radius: 8px;overflow: hidden;box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);margin-bottom: 20px;"> 
                <div class="booking-info" style="padding: 1.5em;border-radius: 8px;">
                    <h2 style="margin: 0 0 10px;font-size: 18px;color: #333;">Detail Reservasi</h2>
                    <table class="reservation-detail" cellspacing="0" style="font-size: 14px;color: #333333;line-height: 1.6;">
                        <tbody>
                            <tr>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #737373;width: 10em;">Nama Acara</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #000;">&nbsp;</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #000;">{{ $reservation['event_name'] }}</td>
                            </tr>
                            <tr>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #737373;width: 10em;">Bidang Acara</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #000;">&nbsp;</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #000;">{{ $reservation['event_category_name'] }}</td>
                            </tr>
                            <tr class="end-session">
                                <td style="border-bottom: none;padding: 1em 0;vertical-align: top;color: #737373;width: 10em;">Deskripsi</td>
                                <td style="border-bottom: none;padding: 1em 0;vertical-align: top;color: #000;">&nbsp;</td>
                                <td style="border-bottom: none;padding: 1em 0;vertical-align: top;color: #000;">{{ $reservation['description'] ?? '' }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-jadwal" style="border-bottom: none;padding: 1em 0;vertical-align: top;color: #333333;width: 10em;font-weight: bold;font-size: 11pt;padding-top: 2em;padding-bottom: 0;">
                                    Jadwal Acara
                                </td>
                            </tr>
                            @foreach($reservation['schedules'] as $index => $schedule)
                            <tr>
                                <td colspan="3" class="text-session" style="border-bottom: none;padding: 1em 0;vertical-align: top;color: #333333;width: 10em;font-weight: bold;padding-bottom: 0;">Sesi {{ $index+1 }}</td>
                            </tr>
                            <tr>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #737373;width: 10em;">Topik</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #000;">&nbsp;</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #000;">{{ $schedule['topic_name'] }}</td>
                            </tr>
                            <tr>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #737373;width: 10em;">Judul Sesi</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #000;">&nbsp;</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #000;">{{ $schedule['session_name'] }}</td>
                            </tr>
                            <tr>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #737373;width: 10em;">Tipe</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #000;">&nbsp;</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #000;">{{ $schedule['is_offline'] == true ? 'Offline' : 'Online' }}</td>
                            </tr>
                            @if($schedule['is_offline'])
                            <tr>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #737373;width: 10em;">Alamat</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #000;">&nbsp;</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #000;">{{ $schedule['address'] }}</td>
                            </tr>
                            @endif
                            <tr>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #737373;width: 10em;">Tanggal</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #000;">&nbsp;</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #000;">{{ \Carbon\Carbon::parse($schedule['date'])->locale('id')->isoFormat('D MMMM YYYY') }}</td>
                            </tr>
                            <tr>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #737373;width: 10em;">Waktu</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #000;">&nbsp;</td>
                                <td style="border-bottom: 1px solid #DCDEE1;padding: 1em 0;vertical-align: top;color: #000;">{{ $schedule['time_start'] }} - {{ $schedule['time_end'] }}</td>
                            </tr>
                            <tr class="end-session">
                                <td style="border-bottom: none;padding: 1em 0;vertical-align: top;color: #737373;width: 10em;">Pembicara</td>
                                <td style="border-bottom: none;padding: 1em 0;vertical-align: top;color: #000;">&nbsp;</td>
                                <td style="border-bottom: none;padding: 1em 0;vertical-align: top;color: #000;">
                                    <table class="speaker-detail" cellspacing="0" cellpadding="0" style="font-size: 14px;color: #000;line-height: 1.6;">
                                        <tr>
                                            <td style="width: 6em;vertical-align: top;padding: 0.5em 1em;background-color: #ebebeb;font-size: 10pt; color: #fff; background-color: #919191;">Prioritas</td>
                                            <td style="width: 7em;vertical-align: top;padding: 0.5em 1em;background-color: #ebebeb;font-size: 10pt; color: #fff; background-color: #919191;">Nama</td>
                                            <td style="vertical-align: top;padding: 0.5em 1em;background-color: #ebebeb;font-size: 10pt; color: #fff; background-color: #919191;">Keahlian</td>
                                            <td style="width: 6em;vertical-align: top;padding: 0.5em 1em;background-color: #ebebeb;font-size: 10pt; color: #fff; background-color: #919191;">Institusi</td>
                                            <td style="vertical-align: top;padding: 0.5em 1em;background-color: #ebebeb;font-size: 10pt; color: #fff; background-color: #919191;">Harga</td>
                                        </tr>
                                        @foreach($schedule['speakers'] as $speaker)
                                        <tr>
                                            <td style="vertical-align: top;padding: 0.5em 1em;background-color: #ebebeb;font-size: 10pt;">@if($speaker['priority'] == 1) Utama @else Pengganti {{ $speaker['priority'] - 1 }} @endif</td>
                                            <td style="vertical-align: top;padding: 0.5em 1em;background-color: #ebebeb;font-size: 10pt;">{{ $speaker['name'] }}</td>
                                            <td style="vertical-align: top;padding: 0.5em 1em;background-color: #ebebeb;font-size: 10pt;">{{ $speaker['expertise'] }}</td>
                                            <td style="vertical-align: top;padding: 0.5em 1em;background-color: #ebebeb;font-size: 10pt;">@if($speaker['company'] == $speaker['name']) Personal @else {{ $speaker['company'] }} @endif</td>
                                            <td style="vertical-align: top;padding: 0.5em 1em;background-color: #ebebeb;font-size: 10pt;">{{ 'Rp' . number_format($speaker['price'], 0, ',', '.') }}</td>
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

            <!-- Pricing Information -->
            <div class="container" style="max-width: 45%;margin: 0 auto;background-color: #fff;border-radius: 8px;overflow: hidden;box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);margin-bottom: 20px;"> 
                <div class="policy" style="padding: 1.5em;border-radius: 8px;">
                    <h3 style="font-size: 18px;margin: 0 0 10px;color: #333;">Pembayaran</h3>
                    <p style="padding: 0;margin: 0 0 0.5em 0;font-size: 14px;color: #333333;line-height: 1.6;"><strong>Estimasi biaya:</strong> Rp1.000.000</p>
                    <p style="padding: 0;margin: 0 0 0.5em 0;font-size: 14px;color: #333333;line-height: 1.6;">Kami akan mengirimkan panduan pembayaran setelah pembicara mengonfirmasi reservasi Anda.</p>
                    <p style="padding: 0;margin: 0 0 0.5em 0;font-size: 14px;color: #333333;line-height: 1.6;"><strong>Estimasi biaya</strong> adalah perkiraan total yang mencakup tarif pembicara utama dan PPN. 
                        Apabila pembicara utama tidak tersedia, maka total pembayaran akan disesuaikan 
                        berdasarkan tarif pembicara pengganti.</p>
                </div>
            </div>

            <!-- Cancellation Policy -->
            <div class="container" style="max-width: 45%;margin: 0 auto;background-color: #fff;border-radius: 8px;overflow: hidden;box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);margin-bottom: 20px;"> 
                <div class="policy" style="padding: 1.5em;border-radius: 8px;">
                    <h3 style="font-size: 18px;margin: 0 0 10px;color: #333;">Kebijakan Pembatalan</h3>
                    <p style="padding: 0;margin: 0 0 0.5em 0;font-size: 14px;color: #333333;line-height: 1.6;">
                        Jika Anda perlu membatalkan reservasi, Anda dapat menghubungi admin kami melalui WhatsApp. Silakan klik tautan berikut untuk memulai percakapan: 
                        <a class="highlight" href="wa.me/+62895411149046" style="color: #f76363;">Hubungi Admin di WhatsApp</a>.</p>
                    <!-- Kebijakan untuk user login -->
                    <!-- <p style="padding: 0;margin: 0 0 0.5em 0;font-size: 14px;color: #333333;line-height: 1.6;">Anda dapat membatalkan reservasi langsung melalui aplikasi selama status reservasi masih 
                        <strong>Requested</strong> atau <strong>On Process</strong>.</p> 
                    <p style="padding: 0;margin: 0 0 0.5em 0;font-size: 14px;color: #333333;line-height: 1.6;">Apabila status reservasi telah melewati tahap <strong>On Process</strong>, 
                        Anda dapat mengajukan pembatalan dengan menghubungi admin melalui WhatsApp di <a class="highlight" href="wa.me/+62895411149046" style="color: #f76363;">+62 895 4111 49046</a>.</p> -->
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer" style="text-align: center;padding: 15px;font-size: 12px;color: #666;">
            <p style="padding: 0;margin: 0 0 0.5em 0;">&copy; 2024 Lifeguru. Hak cipta dilindungi.</p>
        </div>
    </div>
</body>

</html>