<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation</title>
    <style>
        /* DomPDF-friendly (no flex/grid). Inspired by provided template. */
        * { box-sizing: border-box; }
        @page {
            /* Keep original look (padding/border) but allow footer space. */
            margin: 14mm 12mm 18mm 0mm; /* top right bottom left */
        }
        :root {
            --ink: #0d0d0d;
            --ink-light: #4a4a4a;
            --rule: #c8b98a;
            --accent: #1a3a4a;
            --paper: #ffffff;
            --serif: "Times-Roman", "Times New Roman", Times, serif;
            --sans: "Helvetica", Arial, sans-serif;
        }
        body {
            margin: 0;
            padding: 0;
            background: var(--paper);
            color: var(--ink);
            font-family: var(--sans);
            font-size: 12px;
        }
        .page {
            width: 100%;
            padding: 26px 28px 22px 28px;
            border: 1px solid #e5e7eb;
        }
        .layout {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto;
        }
        .accent {
            width: 6px;
            background: var(--accent);
        }
        .content {
            padding-left: 16px;
        }
        .doc-header {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .brand-name {
            font-family: var(--serif);
            font-size: 28px;
            font-weight: bold;
            color: var(--accent);
            line-height: 1;
        }
        .brand-tagline {
            font-family: var(--sans);
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--ink-light);
            margin-top: 6px;
        }
        .doc-label {
            font-family: var(--serif);
            font-size: 34px;
            font-style: italic;
            font-weight: normal;
            color: var(--ink);
            line-height: 1;
        }
        .doc-number {
            font-family: var(--sans);
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--rule);
            margin-top: 6px;
        }
        .rule {
            height: 1px;
            background: var(--rule);
            margin: 14px 0 18px 0;
        }
        .info-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .info-col {
            width: 33.33%;
            vertical-align: top;
            padding-right: 12px;
        }
        .info-label {
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--rule);
            margin-bottom: 6px;
        }
        .info-value {
            font-family: var(--serif);
            font-size: 14px;
            color: var(--ink);
            line-height: 1.55;
        }
        .info-small {
            font-family: var(--sans);
            font-size: 11px;
            color: var(--ink-light);
            line-height: 1.5;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            table-layout: auto;
        }
        .table thead th {
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--accent);
            padding: 0 0 10px 0;
            border-bottom: 2px solid var(--accent);
            text-align: left;
        }
        .table thead th.right { text-align: right; }
        .table tbody td {
            padding: 12px 0;
            border-bottom: 1px solid #ede8df;
            vertical-align: top;
            font-family: var(--serif);
            font-size: 14px;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .table tbody td.right { text-align: right; }
        .item-desc {
            font-family: var(--sans);
            font-size: 10px;
            color: var(--ink-light);
            margin-top: 4px;
            line-height: 1.4;
        }
        .totals {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
            margin-bottom: 16px;
        }
        .totals td { vertical-align: top; }
        .totals-box {
            width: 280px;
            margin-left: auto;
            border-collapse: collapse;
        }
        .totals-row {
            border-bottom: 1px solid #ede8df;
        }
        .totals-row td {
            padding: 8px 0;
            font-family: var(--sans);
            font-size: 11px;
            color: var(--ink-light);
        }
        .totals-row td.amount {
            font-family: var(--serif);
            font-size: 13px;
            color: var(--ink);
            text-align: right;
        }
        .totals-grand td {
            padding: 12px 0 0 0;
            border-top: 2px solid var(--accent);
            font-family: var(--serif);
            font-size: 18px;
            font-weight: bold;
            color: var(--accent);
        }
        .totals-grand td.amount { text-align: right; }
        .bottom-grid {
            width: 100%;
            border-collapse: collapse;
            border-top: 1px solid #ede8df;
            margin-top: 14px;
            padding-top: 14px;
        }
        .bottom-grid td {
            width: 50%;
            vertical-align: top;
            padding-top: 14px;
            padding-right: 14px;
        }
        .section-label {
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--rule);
            margin-bottom: 8px;
        }
        .section-text {
            font-family: var(--serif);
            font-size: 13px;
            color: var(--ink-light);
            line-height: 1.7;
        }
        .sig-row {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }
        .sig-row td { vertical-align: bottom; }
        .sig-line {
            border-bottom: 1px solid var(--ink);
            height: 34px;
            margin-bottom: 6px;
        }
        .sig-caption {
            font-family: var(--sans);
            font-size: 9px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--ink-light);
        }
        .badge {
            background: #f0ede6;
            border-left: 3px solid var(--rule);
            padding: 10px 14px;
            font-family: var(--sans);
            font-size: 11px;
            color: var(--ink-light);
            line-height: 1.55;
        }
        .badge strong {
            display: block;
            font-family: var(--serif);
            font-size: 12px;
            color: var(--ink);
            margin-bottom: 2px;
        }
        .page-footer {
            width: 100%;
            border-collapse: collapse;
            border-top: 1px solid #ede8df;
            margin-top: 16px;
            padding-top: 12px;
            position: static;
        }
        .footer-text {
            font-family: var(--sans);
            font-size: 10px;
            color: var(--ink-light);
            letter-spacing: 1px;
        }
        .right { text-align: right; }
    </style>
</head>
<body>
    @php
        $site = $site_title ?? 'IDSpeaker';
        $qNo = $quotation_number ?? '';
        $issued = isset($issued_at) ? \Carbon\Carbon::parse($issued_at) : null;
        $until = isset($valid_until) ? \Carbon\Carbon::parse($valid_until) : null;
        $subtotal = (int) (($quotation['total'] ?? 0));
        $rows = [];
        foreach (($quotation['items'] ?? []) as $item) {
            foreach (($item['lines'] ?? []) as $line) {
                $rows[] = [
                    'session_index' => $item['session_index'] ?? '',
                    'session_name' => $item['session_name'] ?? '',
                    'topic_name' => $item['topic_name'] ?? '',
                    'speaker_name' => $line['speaker_name'] ?? '-',
                    'priority' => (int) ($line['priority'] ?? 1),
                    'price' => (int) ($line['price'] ?? 0),
                ];
            }
        }
    @endphp

    <div class="page">
        <table class="layout">
            <tr>
                <td class="accent">&nbsp;</td>
                <td class="content">
                    <table class="doc-header">
                        <tr>
                            <td style="width: 60%; vertical-align: top;">
                                <div class="brand-name">{{ $site }}</div>
                                <div class="brand-tagline">Speaker &amp; Event Services</div>
                            </td>
                            <td style="width: 40%; vertical-align: top;" class="right">
                                <div class="doc-label">Quotation</div>
                                @if(!empty($qNo))
                                    <div class="doc-number">{{ $qNo }}</div>
                                @endif
                            </td>
                        </tr>
                    </table>

                    <div class="rule"></div>

                    <table class="info-grid">
                        <tr>
                            <td class="info-col">
                                <div class="info-label">Prepared For</div>
                                <div class="info-value">{{ $user['name'] ?? '-' }}</div>
                                @if(!empty($user['email'])) <div class="info-small">{{ $user['email'] }}</div> @endif
                                @if(!empty($user['phone_number'])) <div class="info-small">{{ $user['phone_number'] }}</div> @endif
                            </td>
                            <td class="info-col">
                                <div class="info-label">Prepared By</div>
                                <div class="info-value">{{ $site }}</div>
                                @if(!empty($company_address)) <div class="info-small">{{ $company_address }}</div> @endif
                                <div class="info-small">
                                    @if(!empty($company_email)) {{ $company_email }} @endif
                                    @if(!empty($company_phone)) @if(!empty($company_email)) · @endif {{ $company_phone }} @endif
                                </div>
                            </td>
                            <td class="info-col" style="padding-right: 0;">
                                <div class="info-label">Details</div>
                                <div class="info-small">
                                    @if($issued) Date: {{ $issued->format('d M Y') }} @endif<br>
                                    @if($until) Valid Until: {{ $until->format('d M Y') }} @endif<br>
                                    Currency: IDR
                                </div>
                            </td>
                        </tr>
                    </table>

                    <div class="info-small" style="margin-bottom: 10px;">
                        Reservation: <strong>{{ $reservation['event_name'] ?? '-' }}</strong>
                        @if(!empty($reservation['event_category_name'])) <span class="muted">({{ $reservation['event_category_name'] }})</span> @endif
                    </div>

                    <table class="table">
                        <thead>
                            <tr>
                                <th style="width: 45%;">Description</th>
                                <th style="width: 12%;" class="right">Qty</th>
                                <th style="width: 18%;" class="right">Unit Price</th>
                                <th style="width: 25%;" class="right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rows as $r)
                                <tr>
                                    <td>
                                        Sesi {{ $r['session_index'] }} — {{ $r['speaker_name'] }} ({{ $r['priority'] === 1 ? 'Utama' : 'Pengganti' }})
                                        <div class="item-desc">{{ $r['session_name'] }} · Topic: {{ $r['topic_name'] }}</div>
                                    </td>
                                    <td class="right">1</td>
                                    <td class="right">{{ number_format($r['price'], 0, ',', '.') }}</td>
                                    <td class="right">{{ number_format($r['price'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="info-small">No line items.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <table class="totals">
                        <tr>
                            <td>&nbsp;</td>
                            <td class="right">
                                <table class="totals-box">
                                    <tr class="totals-row">
                                        <td>Subtotal</td>
                                        <td class="amount">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr class="totals-grand">
                                        <td>Total Due</td>
                                        <td class="amount">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>

                    <table class="bottom-grid">
                        <tr>
                            <td>
                                <div class="section-label">Payment Terms</div>
                                <div class="section-text">
                                    Payment via bank transfer to:<br>
                                    <strong style="color: var(--ink); font-family: var(--serif);">{{ ($bank_name ?: 'Bank') }} — {{ ($account_number ?: '—') }}</strong><br>
                                    <span class="muted">Please include the quotation number in transfer notes.</span>
                                </div>
                            </td>
                            <td style="padding-right: 0;">
                                <div class="section-label">Notes</div>
                                <div class="section-text">
                                    Quotation values are estimates based on selected speakers and sessions.<br>
                                    Taxes (PPN) are not included unless stated otherwise.
                                </div>
                            </td>
                        </tr>
                    </table>

                    <table class="sig-row">
                        <tr>
                            <td style="width: 50%;">
                                <div class="sig-line"></div>
                                <div class="sig-caption">Authorized Signature · {{ $site }}</div>
                            </td>
                            <td style="width: 50%; padding-left: 14px;">
                                <div class="badge">
                                    <strong>Quotation Valid for 30 Days</strong>
                                    To accept this quotation, please reply in writing or sign and return this document by
                                    <em>{{ $until ? $until->format('d M Y') : '-' }}</em>.
                                </div>
                            </td>
                        </tr>
                    </table>

                    <table class="page-footer">
                        <tr>
                            <td class="footer-text">
                                {{ $site }}
                                @if(!empty($company_email)) · {{ $company_email }} @endif
                                @if(!empty($company_phone)) · {{ $company_phone }} @endif
                            </td>
                            <td class="footer-text right">&nbsp;</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <script type="text/php">
        // Use DomPDF footer text so long tables don't get "cut off".
        if (isset($pdf) && isset($fontMetrics)) {
            $text = "Page {PAGE_NUM} of {PAGE_COUNT}";
            $size = 9;
            $font = $fontMetrics->get_font("Helvetica", "normal");
            $width = $fontMetrics->get_text_width($text, $font, $size);
            $x = $pdf->get_width() - $width - 28;
            $y = $pdf->get_height() - 18;
            $pdf->page_text($x, $y, $text, $font, $size, array(74/255, 74/255, 74/255));
        }
    </script>
</body>
</html>
