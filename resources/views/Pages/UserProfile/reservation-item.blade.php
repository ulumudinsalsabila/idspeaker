@php
    use Carbon\Carbon;
    Carbon::setLocale('id');
@endphp

@if($myReservations->count())
    @foreach($myReservations as $index => $myReservation)
    <div class="reservation-item">
        <div class="preview-container-poster mr-3" id="previewContainer"> <!-- 120x140 smallest -->
            <img id="previewImagePoster" 
                src="{{ $myReservation['event_poster'] ? (str_starts_with($myReservation['event_poster'], 'storage/') ? asset($myReservation['event_poster']) : asset('assets/images/event-poster/' . $myReservation['event_poster'])) : '' }}" 
                alt="Preview Poster" 
                class="preview-image-poster" 
                style="display: {{ isset($myReservation['event_poster']) ? 'block' : 'none' }};">
            <div id="placeholderText" 
                class="placeholder-text" 
                style="display: {{ isset($myReservation['event_poster']) ? 'none' : 'flex' }};">
                Belum ada poster acara
            </div>
        </div>
        <div class="mr-auto reservation-info" style="width: 45%;">
            <table>
                <tr>
                    <th colspan="3" class="title">{{ $myReservation['event_name'] }}</th>
                </tr>
                <tr>
                    <th style="width: 38%;">Tanggal Reservasi</th>
                    <td></td>
                    <td>{{ Carbon::parse($myReservation['reservation_date'])->translatedFormat('d F Y') }}</td>
                </tr>
                <tr>
                    <th>Jenis Acara</th>
                    <td></td>
                    <td>{{ $myReservation['event_category_name'] }}</td>
                </tr>
                <tr>
                    <th>Tanggal Acara</th>
                    <td></td>
                    <td>
                        {{ Carbon::parse($myReservation['start_session_date'])->translatedFormat('d F Y') }} - 
                        {{ Carbon::parse($myReservation['end_session_date'])->translatedFormat('d F Y') }} 
                    </td>
                </tr>
            </table>
        </div>
        <div class="d-flex align-items-start flex-column reservation-actions">
            <div class="mb-auto">
                <span class="status {{ $myReservation['status_color'] }}">{{ $myReservation['status_name'] }}</span>
            </div>
            @if($myReservation['status_id'] > config('system.status.on_process'))
            <div class="mb-auto">                                
                <span class="total-text">Total Harga</span>
                <h4>Rp{{ number_format($myReservation['price'], 0, ',', '.') }}</h4>
            </div>
            @endif
            <div>
                <a href="{{ route('user.reservation-detail', ['eventId' => $myReservation['encrypted_event_id']]) }}" 
                    class="btn btn-underline btn-detail">Lihat Detail Reservasi</a>
                @if($myReservation['status_id'] < config('system.status.waiting_for_payment'))
                <a href="{{ route('user.update-reservation', ['eventId' => $myReservation['encrypted_event_id']]) }}" 
                    class="btn btn-solid ml-4 btn-edit">
                    Ubah Reservasi
                </a>
                @endif
            </div>
        </div>
    </div>
    @endforeach
@else
    <p class="text-center" style="margin-top: 2em;">Data reservasi tidak ditemukan</p>
@endif