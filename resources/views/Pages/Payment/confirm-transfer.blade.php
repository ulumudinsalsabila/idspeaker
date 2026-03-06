@php
    use Carbon\Carbon;
    Carbon::setLocale('id');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pembayaran — {{ option('SiteTitle', 'IDSpeaker') }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/user-profile.css') }}" type="text/css">
</head>
<body>
    <section class="search-speaker-section" style="min-height: 100vh; padding: 36px 0;">
        <div class="container">
            <div class="my-reservation-content" style="width: 100%; max-width: 900px; margin: 0 auto;">
                <div class="reservation-header description">
                    <h3 style="margin-bottom: 10px;">Konfirmasi Pembayaran</h3>
                    <p style="margin-bottom: 10px;">
                        Reservasi: <strong>{{ $event->event_name }}</strong>
                    </p>

                    @if(session('success'))
                        <div class="alert alert-success" style="margin-bottom: 14px;">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger" style="margin-bottom: 14px;">{{ session('error') }}</div>
                    @endif

                    <p>
                        Silakan lakukan pembayaran
                        @if(!empty($deadlineAt))
                            sebelum tanggal <strong>{{ Carbon::parse($deadlineAt)->translatedFormat('d F Y') }}</strong>
                        @endif
                        dengan melakukan transfer ke rekening berikut.
                    </p>

                    <h4 style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                        <span>{{ option('BankAccountNumber', '') }}</span>
                        <button class="btn btn-copy" onclick="copyToClipboard(`{{ option('BankAccountNumber', '') }}`)" title="Copy to Clipboard" type="button">
                            <i class="fa fa-copy"></i>
                        </button>
                    </h4>
                    <h5 style="margin-bottom: 10px;">{{ option('BankName', 'BCA a/n Lifeguru') }}</h5>

                    <p style="margin-bottom: 14px;">Setelah melakukan transfer, harap upload bukti pembayaran Anda.</p>

                    <form id="uploadForm" action="{{ route('payment.confirm.upload') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="form-group">
                            <input type="file" class="form-control-file" id="paymentProof" style="display: none;" name="paymentProof" accept="image/*" onchange="displayFileName()">
                            <label for="paymentProof" class="btn btn-line btn-upload">Upload File</label>
                            <span id="fileName" style="margin-left: 10px; vertical-align: text-bottom">Belum ada file yang dipilih</span>
                        </div>

                        <div class="preview-container mb-3" id="previewContainer">
                            <img id="previewImage"
                                 src="{{ $uploadedFileUrl ? asset('assets/images/payment-proof/' . $uploadedFileUrl) : '' }}"
                                 alt="Preview Bukti Pembayaran"
                                 class="preview-image"
                                 style="display: {{ $uploadedFileUrl ? 'block' : 'none' }}">
                        </div>

                        <button type="submit" class="btn btn-solid" id="submit-upload" disabled>Unggah</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <script src="{{ asset('assets/js/payment-transfer.js') }}"></script>
</body>
</html>

