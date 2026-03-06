<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111827; }
        .container { width: 100%; }
        .header { border-bottom: 2px solid #111827; padding-bottom: 10px; margin-bottom: 14px; }
        .header h1 { margin: 0; font-size: 18px; }
        .header .meta { margin-top: 6px; color: #374151; }
        .row { width: 100%; }
        .muted { color: #6b7280; }
        .block { margin-bottom: 14px; }
        .kv { width: 100%; border-collapse: collapse; }
        .kv td { padding: 3px 0; vertical-align: top; }
        .kv td:first-child { width: 140px; color: #374151; }
        .table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .table th, .table td { border: 1px solid #111827; padding: 6px; }
        .table th { background: #f3f4f6; text-align: left; }
        .right { text-align: right; }
        .center { text-align: center; }
        .total-row td { font-weight: bold; }
        .footer { margin-top: 16px; font-size: 11px; color: #374151; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Quotation / Penawaran Harga</h1>
            <div class="meta">
                <div><strong>{{ $site_title ?? 'IDSpeaker' }}</strong></div>
                @if(!empty($company_address)) <div class="muted">{{ $company_address }}</div> @endif
                <div class="muted">
                    @if(!empty($company_phone)) Telp. {{ $company_phone }} @endif
                    @if(!empty($company_email)) | Email: {{ $company_email }} @endif
                    @if(!empty($company_website)) | Website: {{ $company_website }} @endif
                </div>
            </div>
        </div>

        <div class="block">
            <table class="kv">
                <tr>
                    <td>Diterbitkan</td>
                    <td>: {{ isset($issued_at) ? \\Carbon\\Carbon::parse($issued_at)->locale('id')->isoFormat('D MMMM YYYY, HH:mm') : '-' }}</td>
                </tr>
                <tr>
                    <td>Kepada Yth.</td>
                    <td>: {{ $user['name'] ?? '-' }}</td>
                </tr>
                @if(!empty($user['email']))
                <tr>
                    <td>Email</td>
                    <td>: {{ $user['email'] }}</td>
                </tr>
                @endif
                @if(!empty($user['phone_number']))
                <tr>
                    <td>No. Telepon</td>
                    <td>: {{ $user['phone_number'] }}</td>
                </tr>
                @endif
                <tr>
                    <td>Nama Acara</td>
                    <td>: {{ $reservation['event_name'] ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Bidang Acara</td>
                    <td>: {{ $reservation['event_category_name'] ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="block">
            <div class="muted">Rincian biaya per sesi sesuai pilihan pembicara.</div>

            @foreach(($quotation['items'] ?? []) as $item)
                <div style="margin-top: 12px; font-weight: bold;">
                    Sesi {{ $item['session_index'] }} — {{ $item['session_name'] }}
                </div>
                <div class="muted">Topik: {{ $item['topic_name'] }}</div>

                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 45%;">Pembicara</th>
                            <th style="width: 15%;" class="center">Prioritas</th>
                            <th style="width: 40%;" class="right">Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(($item['lines'] ?? []) as $line)
                            <tr>
                                <td>{{ $line['speaker_name'] ?? '-' }}</td>
                                <td class="center">{{ (int)($line['priority'] ?? 1) === 1 ? 'Utama' : 'Pengganti' }}</td>
                                <td class="right">Rp {{ number_format((int)($line['price'] ?? 0), 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                        <tr class="total-row">
                            <td colspan="2" class="right">Subtotal Sesi {{ $item['session_index'] }}</td>
                            <td class="right">Rp {{ number_format((int)($item['subtotal'] ?? 0), 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            @endforeach

            <table class="table" style="margin-top: 14px;">
                <tbody>
                    <tr class="total-row">
                        <td class="right">TOTAL ESTIMASI</td>
                        <td class="right" style="width: 220px;">Rp {{ number_format((int)($quotation['total'] ?? 0), 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="block">
            <div style="font-weight: bold; margin-bottom: 4px;">Informasi Pembayaran</div>
            <table class="kv">
                <tr>
                    <td>Nomor rekening</td>
                    <td>: {{ $account_number ?: '—' }}</td>
                </tr>
                <tr>
                    <td>Bank</td>
                    <td>: {{ $bank_name ?: '—' }}</td>
                </tr>
            </table>
        </div>

        <div class="footer">
            Dokumen ini dihasilkan otomatis dari sistem. Apabila terdapat perbedaan data, mohon hubungi tim kami.
        </div>
    </div>
</body>
</html>
