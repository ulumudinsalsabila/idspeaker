<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Quotation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            margin: auto;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header img {
            width: 160px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
        }
        .header p {
            margin-bottom: 3px;
            margin-top: 3px;
        }
        .details {
            margin-bottom: 20px;
        }
        .details p {
            margin: 0;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th, .table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }
        .table th {
            background-color: #f2f2f2;
        }
        .footer {
            margin-top: 20px;
        }
        .signature {
            text-align: right;
            margin-top: 50px;
        }
        .signature img {
            width: 100px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="https://life-coach.id/assets/images/logo.png" alt="Lifeguru Logo">
            <h1>{{ config('system.status.company_name') }}</h1>
            <p>{{ config('system.status_desc.company_address') }}</p>
            <p>Telp. {{ config('system.status.company_phone') }} | Email: {{ config('system.status.company_email') }} | Website: {{ config('system.status.company_website') }}</p>
        </div>

        <div class="details">
            <p>Nomor: XXX/ABC/KLM</p>
            <p>Hal: Quotation</p>
            <p>Lampiran: -</p>
            <br>
            <p>Kepada Yth,</p>
            <p><strong>{{ $client_name }}</strong></p>
            <p>{!! nl2br(e($client_address)) !!}</p>
        </div>

        <p>Dengan hormat,</p>
        <p style="text-align: justify;">
            Melalui surat ini kami bermaksud sampaikan penawaran untuk reservasi pembicara melalui website Lifeguru, 
            adapun rincian biaya untuk reservasi sebagai berikut:
        </p>

        <table class="table">
            <thead>
                <tr>
                    <th>Sesi</th>
                    <th>Pembicara</th>
                    <th>Institusi</th>
                    <th>Harga (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($events as $session => $event)
                    <tr>
                        <td>{{ $session + 1 }}</td>
                        <td style="text-align: left;">
                            @php 
                                $speakersArray = explode(',', $event['speakers']);
                                $mainSpeaker = trim($speakersArray[0]);
                                $otherSpeakers = [];
                                foreach ($speakersArray as $index => $speaker) {
                                    if ($index > 0) {
                                        $otherSpeakers[] = trim($speaker);
                                    }
                                }
                            @endphp
                            <strong>Utama :</strong> {{ $mainSpeaker }}<br>
                            <strong>Pengganti : </strong> {{ implode(', ', $otherSpeakers) }}
                        </td>
                        <td>{{ $event['organizer'] }}</td>
                        <td>{{ number_format($event['price'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="3" style="text-align: right;"><strong>TOTAL</strong></td>
                    <td><strong>0</strong></td>
                </tr>
            </tbody>
        </table>

        <p>* Belum termasuk PPN</p>

        <p>Demikian surat penawaran harga ini kami sampaikan. Atas perhatian dan kerjasamanya, Kami ucapkan terima kasih.</p>

        <div class="signature">
            <p>Hormat Kami,</p>
            <img src="signature.png" alt="Tanda Tangan">
            <p>Muhammad Rahmanda</p>
            <p>(Direktur)</p>
        </div>
    </div>
</body>
</html>
