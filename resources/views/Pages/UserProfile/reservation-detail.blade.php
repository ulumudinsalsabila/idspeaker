@php
    use Carbon\Carbon;
    Carbon::setLocale('id');
@endphp

@extends('layouts.main')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/user-profile.css') }}" type="text/css">
@endsection

@section('content')
<!-- ========================= Content Start ================================================ -->
<span class="display-zero" hidden>{{ $Locale = LaravelLocalization::getCurrentLocale() }}</span>
<!-- ===========================================  content =================================== -->

<section class="search-speaker-section">
    <div class="container">
        <div class="c-2panel">
            <div class="menu">
                <ul>
                    <li><a href="{{ route('user.profile') }}">Profil</a></li>
                    <li class="active"><a href="{{ route('user.reservation') }}">Reservasi Saya</a></li>
                    <li><a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Logout</a></li>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="display-zero">
                        @csrf
                    </form>
                </ul>
            </div>
            <div class="my-reservation-content">
                <div class="back-link">
                    <a onclick="window.history.back();"><i class="fa fa-chevron-left"></i>&nbsp; Kembali</a>
                </div>
                <div class="reservation-header">
                    <div class="header-info mb-3">
                        <div class="preview-container-poster mb-3" id="previewContainer">
                            <img id="previewImagePoster" 
                                src="{{ $event->event_poster ? (str_starts_with($event->event_poster, 'storage/') ? asset($event->event_poster) : asset('assets/images/event-poster/' . $event->event_poster)) : '' }}" 
                                alt="Preview Poster" 
                                class="preview-image-poster" 
                                style="display: {{ isset($event->event_poster) ? 'block' : 'none' }};">
                            <div id="placeholderText" 
                                class="placeholder-text" 
                                style="display: {{ isset($event->event_poster) ? 'none' : 'flex' }};">
                                Belum ada poster acara
                            </div>
                        </div>

                        <div class="header-info-detail">
                            <h1 class="event-title">{{ $event['event_name'] }}</h1>

                            <div class="mr-auto align-self-start">
                                <table>
                                    <tr>
                                        <th>Topik</th>
                                        <td>&emsp;</td>
                                        <td>{{ $event['topic_name'] }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Reservasi</th>
                                        <td>&emsp;</td>
                                        <td>{{ Carbon::parse($event['reservation_date'])->translatedFormat('l, d F Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Jenis Acara</th>
                                        <td>&emsp;</td>
                                        <td>{{ $event['event_category_name'] }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>&emsp;</td>
                                        <td><span class="status {{ $event['status_color'] }}">{{ $event['status_name'] }}</span></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="align-self-start total-price mt-4">
                                <span class="total-text">Total Harga</span>
                                <h4>Rp{{ number_format($event['price'], 0, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="description">
                    <h2>Deskripsi</h2>
                    <p>
                        {{ $event['description'] }}
                    </p>
                </div>

                <div class="schedule">
                    <h2>Jadwal Acara</h2>
                    <div class="timeline">
                    @if(!empty($eventDetail))
                        @foreach($eventDetail as $indexSchedule => $schedule)
                        <div class="timeline-session">
                            <h5>Sesi {{ $indexSchedule+1 }}</h5>
                        </div>
                        <div class="timeline-middle {{ $indexSchedule+1 < count($eventDetail) ? '' : 'last' }}">
                            <div class="timeline-circle"></div>
                        </div>
                        <div class="timeline-component timeline-content">
                            <div class="detail-event">
                                <p><i class="fa fa-comment" title="Nama Sesi"></i> &nbsp; {{ $schedule['session_name'] }}</p>
                                <p>
                                    <i class="fa fa-calendar-o" aria-hidden="true" title="Tanggal"></i> &nbsp; 
                                    {{ Carbon::parse($schedule['session_date'])->translatedFormat('l, d F Y') }} 
                                </p>
                                <p>
                                    <i class="fa fa-clock-o" aria-hidden="true" title="Waktu"></i> &nbsp; 
                                    {{ Carbon::parse($schedule['time_start'])->translatedFormat('H:i') }} - 
                                    {{ Carbon::parse($schedule['time_end'])->translatedFormat('H:i') }} 
                                </p>
                                @if($schedule['is_offline']) <p><i class="fa fa-map-marker" aria-hidden="true" title="Lokasi"></i> &nbsp; {{ $schedule['address'] }}</p> @endif
                            </div>

                            <div class="speaker">
                                <p><i class="fa fa-user" title="Pembicara Utama"></i> &nbsp; {{ $schedule['main_speaker'] }}</p>
                                <p><i class="fa fa-refresh" title="Pembicara Pengganti"></i> &nbsp; 
                                    @if(!empty($schedule['other_speakers']))
                                        {{ $schedule['other_speakers'] }}
                                    @else 
                                        -
                                    @endif
                                </p>
                            </div>
                        </div>
                        @endforeach
                    @endif
                    </div>
                </div>
                <hr>
                <div class="reservation-detail-actions">
                    <p class="reservation-detail-next-step text-muted small mb-2">
                        @if($event['status_id'] < config('system.status.waiting_for_payment'))
                            Langkah berikutnya: lengkapi rancangan lalu submit, atau tunggu admin mengubah status ke &quot;Menunggu pembayaran&quot;.
                        @elseif($event['status_id'] == config('system.status.waiting_for_payment'))
                            Langkah berikutnya: lakukan pembayaran lalu upload bukti transfer di bawah.
                        @else
                            Pembayaran telah diproses. Hubungi admin jika ada pertanyaan.
                        @endif
                    </p>
                    <div class="actions d-flex flex-wrap gap-2">
                        @if($event['status_id'] < config('system.status.waiting_for_payment'))
                        <a href="{{ route('user.update-reservation', ['eventId' => $event['encrypted_event_id']]) }}" class="btn btn-solid">
                            Ubah Reservasi
                        </a>
                        @endif
                        @if($event['status_id'] == config('system.status.waiting_for_payment'))
                        <button class="btn btn-solid" id="btn-payment-method"><i class="fa fa-credit-card" aria-hidden="true"></i> Pembayaran / Upload Bukti</button>
                        @elseif($event['status_id'] > config('system.status.waiting_for_payment'))
                            @if(isset($event['payment_method']) && $event['payment_method'] == 'transfer')
                            <button class="btn btn-line" 
                                id="btn-receipt" 
                                data-bs-toggle="modal" 
                                data-bs-target="#zoomModal">
                                <i class="fa fa-file-image-o" aria-hidden="true"></i> Lihat Bukti Pembayaran
                            </button>
                            @elseif(isset($event['payment_method']) && $event['payment_method'] == 'quotation')
                            <button class="btn btn-line" id="btn-download-quotation" data-url="{{ route('download.quotation', ['eventId' => $event['event_id']]) }}">
                                <i class="fa fa-download" aria-hidden="true"></i> Unduh Surat Penawaran
                            </button>
                            @endif
                        @endif
                        <a href="{{ option('WhatsApp', 'https://wa.me/62895411149046') }}" target="_blank" rel="noopener" class="btn btn-line"><i class="fa fa-whatsapp" aria-hidden="true"></i> Hubungi Admin</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('Pages.Payment.modal-payment-method')
@include('Pages.Payment.modal-receipt', ['uploadedFileUrl' => $uploadedFileUrl])

@section('scripts')
<script>
    var eventId = `{{ $event['event_id'] }}`;
    var encryptedEventId = `{{ $event['encrypted_event_id'] }}`;
</script>
<script src="{{ asset('assets/js/my-reservation.js') }}"></script>
@endsection

@endsection
