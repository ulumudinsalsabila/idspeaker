@php
    use Carbon\Carbon;
    Carbon::setLocale('id');
@endphp

@extends('layouts.main')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/user-profile.css') }}" type="text/css">
<style>
    .pay-confirm-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #0b3a4a 100%);
        border-radius: 18px;
        padding: 26px 28px;
        color: #fff;
        margin: 22px 0 18px 0;
        position: relative;
        overflow: hidden;
    }
    .pay-confirm-hero:after{
        content:'';
        position:absolute;
        right:-120px;
        top:-120px;
        width:280px;
        height:280px;
        background: rgba(255,255,255,.08);
        border-radius: 50%;
        filter: blur(0px);
    }
    /* Force readable hero text (some global CSS overrides heading colors). */
    .pay-confirm-hero h2 {
        margin: 0 0 6px 0;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: #fff !important;
        text-shadow: 0 2px 10px rgba(0,0,0,.35);
        position: relative;
        z-index: 1;
    }
    .pay-confirm-hero p {
        margin: 0;
        opacity: 1;
        max-width: 720px;
        line-height: 1.55;
        color: rgba(255,255,255,.88) !important;
        text-shadow: 0 2px 10px rgba(0,0,0,.35);
        position: relative;
        z-index: 1;
    }

    .pay-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(2,6,23,.06);
        overflow: hidden;
        background: #fff;
    }
    .pay-card .card-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 14px 18px;
        font-weight: 700;
        color: #0f172a;
    }
    .pay-card .card-body { padding: 18px; }
    .pay-muted { color: #64748b; }

    .bank-box {
        border: 1px dashed #cbd5e1;
        border-radius: 14px;
        padding: 14px 16px;
        background: #f8fafc;
    }
    .bank-num {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: 0.04em;
        color: #0f172a;
        word-break: break-all;
    }
    .bank-sub { margin-top: 6px; font-weight: 600; color:#334155; }

    .upload-drop {
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        padding: 16px;
        background: #ffffff;
    }
    .upload-drop .hint { font-size: 13px; color: #64748b; margin-top: 8px; }
    .preview-image { max-width: 100%; border-radius: 14px; border: 1px solid #e2e8f0; }
    .step-pill {
        display:inline-block;
        background:#0ea5e9;
        color:#fff;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        margin-right: 8px;
    }
    .secure-note {
        background: #ecfeff;
        border: 1px solid #a5f3fc;
        color: #0e7490;
        padding: 12px 14px;
        border-radius: 14px;
        font-size: 13px;
        line-height: 1.55;
    }
</style>
@endsection

@section('content')
<section class="search-speaker-section" style="padding: 12px 0 44px;">
    <div class="container">
        <div class="pay-confirm-hero">
            <h2>Konfirmasi Pembayaran</h2>
            <p>Silakan lakukan transfer dan unggah bukti pembayaran. Tautan ini aman (berbasis token) dan hanya berlaku sementara.</p>
            <div class="mt-3 d-flex align-items-center flex-wrap" style="gap: 10px; position: relative; z-index: 1;">
                <a href="{{ route('payment.confirm.quotation', ['token' => $token]) }}"
                   target="_blank"
                   rel="noopener"
                   class="btn btn-line"
                   style="background: rgba(255,255,255,.08); border-color: rgba(255,255,255,.35); color: #fff;">
                    <i class="fa fa-print"></i>&nbsp; Print Quotation (PDF)
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-7 mb-3">
                <div class="pay-card">
                    <div class="card-header">
                        <span class="step-pill">1</span> Upload bukti transfer
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success" style="margin-bottom: 14px;">{{ session('success') }}</div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger" style="margin-bottom: 14px;">{{ session('error') }}</div>
                        @endif

                        <div class="upload-drop">
                            <form id="uploadForm" action="{{ route('payment.confirm.upload') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="token" value="{{ $token }}">

                                <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                                    <input type="file" class="form-control-file" id="paymentProof" style="display: none;" name="paymentProof" accept="image/*" onchange="displayFileName()">
                                    <label for="paymentProof" class="btn btn-line btn-upload mb-0">
                                        <i class="fa fa-upload"></i>&nbsp; Pilih File
                                    </label>
                                    <span id="fileName" class="pay-muted">Belum ada file yang dipilih</span>
                                </div>

                                <div class="hint">Format yang didukung: JPG/PNG. Maksimal 2MB.</div>

                                <div class="preview-container mt-3" id="previewContainer">
                                    <img id="previewImage"
                                         src="{{ $uploadedFileUrl ? asset('assets/images/payment-proof/' . $uploadedFileUrl) : '' }}"
                                         alt="Preview Bukti Pembayaran"
                                         class="preview-image"
                                         style="display: {{ $uploadedFileUrl ? 'block' : 'none' }}">
                                </div>

                                <div class="d-flex align-items-center justify-content-between flex-wrap mt-3" style="gap: 10px;">
                                    <button type="submit" class="btn btn-solid" id="submit-upload" disabled>
                                        <i class="fa fa-paper-plane"></i>&nbsp; Unggah Bukti Pembayaran
                                    </button>
                                    <div class="secure-note">
                                        <strong>Catatan:</strong> Setelah upload, tim kami akan memverifikasi pembayaran Anda.
                                    </div>
                                </div>
                            </form>
                        </div>

                        @if(!empty($uploadedFileUrl))
                            <div class="mt-3 pay-muted" style="font-size: 13px;">
                                Bukti pembayaran sebelumnya sudah tersimpan. Anda bisa upload ulang jika perlu.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-5 mb-3">
                <div class="pay-card mb-3">
                    <div class="card-header">
                        <span class="step-pill">2</span> Detail & instruksi transfer
                    </div>
                    <div class="card-body">
                        <div style="font-weight: 800; font-size: 16px; color:#0f172a;">{{ $event->event_name }}</div>
                        <div class="pay-muted" style="margin-top: 4px;">Silakan transfer sesuai nominal yang diinformasikan oleh tim.</div>

                        @if(!empty($deadlineAt))
                            <div class="mt-3">
                                <div class="pay-muted" style="font-size: 12px; text-transform: uppercase; letter-spacing: .12em; font-weight: 700;">Batas pembayaran</div>
                                <div style="font-weight: 800; color:#0f172a;">{{ Carbon::parse($deadlineAt)->translatedFormat('d F Y') }}</div>
                            </div>
                        @endif

                        <div class="bank-box mt-3">
                            <div class="pay-muted" style="font-size: 12px; text-transform: uppercase; letter-spacing: .12em; font-weight: 700;">Nomor rekening</div>
                            <div class="bank-num">{{ option('BankAccountNumber', '') }}</div>
                            <div class="bank-sub">{{ option('BankName', 'BCA a/n Lifeguru') }}</div>
                            <div class="mt-2">
                                <button class="btn btn-copy" onclick="copyToClipboard(`{{ option('BankAccountNumber', '') }}`)" type="button">
                                    <i class="fa fa-copy"></i>&nbsp; Salin nomor rekening
                                </button>
                            </div>
                        </div>

                        <div class="mt-3 pay-muted" style="font-size: 13px; line-height: 1.55;">
                            <strong style="color:#0f172a;">Tips:</strong> Cantumkan nama acara atau nama pemesan pada keterangan transfer agar verifikasi lebih cepat.
                        </div>

                        <div class="mt-3">
                            <a href="{{ option('WhatsApp', 'https://wa.me/62895411149046') }}" target="_blank" rel="noopener" class="btn btn-line">
                                <i class="fa fa-whatsapp"></i>&nbsp; Hubungi via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>

                <div class="pay-card">
                    <div class="card-header">Keamanan tautan</div>
                    <div class="card-body">
                        <div class="secure-note">
                            Tautan ini dibuat khusus untuk konfirmasi pembayaran reservasi Anda dan memiliki masa berlaku. Jangan membagikan tautan ini ke pihak lain.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script src="{{ asset('assets/js/payment-transfer.js') }}"></script>
@endsection

