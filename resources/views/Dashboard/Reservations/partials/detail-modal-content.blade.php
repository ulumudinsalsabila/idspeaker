{{-- UX/UI friendly: event & session as blocks, table only for speaker list --}}
<div class="reservation-detail-modal">

    {{-- Pemesan + kontak --}}
    <div class="card border-0 bg-light mb-4">
        <div class="card-body">
            <h6 class="card-title font-weight-bold mb-3">{{ __('Pemesan') }}</h6>
            <p class="mb-1"><strong>{{ $user['name'] }}</strong></p>
            @if(!empty($user['email']))
            <p class="mb-1 small"><span class="text-muted">{{ __('Email') }}:</span> <a href="mailto:{{ $user['email'] }}">{{ $user['email'] }}</a></p>
            @endif
            @if(!empty($user['phone_number']))
            <p class="mb-0 small"><span class="text-muted">{{ __('No. Telepon') }}:</span> {{ $user['phone_number'] }}</p>
            @endif
        </div>
    </div>
    @if(!empty($user['whatsapp_url']))
    <span id="reservation-wa-url" data-url="{{ $user['whatsapp_url'] }}" style="display:none"></span>
    @endif
    <span id="reservation-current-status" data-code="{{ e($currentStatusCode ?? '') }}" style="display:none"></span>

    {{-- Info acara (bukan table) — status dari sumber yang sama dengan table list --}}
    <div class="card border-0 bg-light mb-4">
        <div class="card-body">
            <h6 class="card-title font-weight-bold mb-3">{{ __('Detail Reservasi') }}</h6>
            <dl class="row mb-0 small">
                <dt class="col-sm-3 text-muted font-weight-normal">{{ __('Nama Acara') }}</dt>
                <dd class="col-sm-9">{{ $reservation['event_name'] }}</dd>
                <dt class="col-sm-3 text-muted font-weight-normal">{{ __('Bidang Acara') }}</dt>
                <dd class="col-sm-9">{{ $reservation['event_category_name'] }}</dd>
                <dt class="col-sm-3 text-muted font-weight-normal">{{ __('Status') }}</dt>
                <dd class="col-sm-9">
                    <span class="badge status-badge d-inline-block px-2 py-1 {{ $currentStatusClass ?? 'status-default' }}">{{ $currentStatusLabel ?? '-' }}</span>
                </dd>
                <dt class="col-sm-3 text-muted font-weight-normal">{{ __('Deskripsi') }}</dt>
                <dd class="col-sm-9">{{ $reservation['description'] ?? '-' }}</dd>
            </dl>
        </div>
    </div>

    {{-- Per sesi: info sesi + table hanya daftar speaker --}}
    @foreach($reservation['schedules'] as $index => $schedule)
    <div class="card border mb-4">
        <div class="card-header py-2 bg-white">
            <h6 class="mb-0 font-weight-bold">{{ __('Sesi') }} {{ $index + 1 }}: {{ $schedule['session_name'] }}</h6>
        </div>
        <div class="card-body">
            <div class="row small mb-3">
                <div class="col-md-6">
                    <span class="text-muted">{{ __('Topik') }}:</span> {{ $schedule['topic_name'] }}
                </div>
                <div class="col-md-6">
                    <span class="text-muted">{{ __('Tipe') }}:</span> {{ isset($schedule['is_offline']) && $schedule['is_offline'] == 1 ? __('Offline') : __('Online') }}
                </div>
                <div class="col-md-6 mt-1">
                    <span class="text-muted">{{ __('Tanggal') }}:</span> {{ \Carbon\Carbon::parse($schedule['date'])->locale('id')->isoFormat('D MMMM YYYY') }}
                </div>
                <div class="col-md-6 mt-1">
                    <span class="text-muted">{{ __('Waktu') }}:</span> {{ $schedule['time_start'] }} – {{ $schedule['time_end'] }}
                </div>
                @if(isset($schedule['is_offline']) && $schedule['is_offline'] && !empty($schedule['address']))
                <div class="col-12 mt-1">
                    <span class="text-muted">{{ __('Alamat') }}:</span> {{ $schedule['address'] }}
                </div>
                @endif
            </div>
            <p class="small font-weight-bold text-muted mb-2">{{ __('Daftar Pembicara') }}</p>
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th style="width: 100px;">{{ __('Prioritas') }}</th>
                            <th>{{ __('Nama') }}</th>
                            <th>{{ __('Keahlian') }}</th>
                            <th>{{ __('Institusi') }}</th>
                            <th class="text-right">{{ __('Harga') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($schedule['speakers'] as $speaker)
                        <tr>
                            <td>@if($speaker['priority'] == 1) <span class="badge badge-primary">{{ __('Utama') }}</span> @else {{ __('Pengganti') }} {{ ($speaker['priority'] ?? 1) - 1 }} @endif</td>
                            <td>{{ $speaker['name'] ?? '-' }}</td>
                            <td>{{ $speaker['expertise'] ?? '-' }}</td>
                            <td>@if(empty($speaker['company']) || (isset($speaker['company']) && $speaker['company'] == ($speaker['name'] ?? ''))) — @else {{ $speaker['company'] }} @endif</td>
                            <td class="text-right">{{ 'Rp ' . number_format($speaker['price'] ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endforeach

    {{-- Pembayaran --}}
    <div class="card border-0 bg-light mb-4">
        <div class="card-body">
            <h6 class="font-weight-bold mb-2">{{ __('Informasi Pembayaran') }}</h6>
            <p class="small mb-1"><strong>{{ __('Estimasi biaya') }}:</strong> {{ isset($reservation['price']) && $reservation['price'] > 0 ? 'Rp ' . number_format($reservation['price'], 0, ',', '.') : __('Akan dikonfirmasi setelah ketersediaan pembicara disetujui.') }}</p>
            <p class="small text-muted mb-0">{{ __('Panduan pembayaran akan kami kirimkan melalui email setelah reservasi dikonfirmasi.') }}</p>
        </div>
    </div>

    {{-- Bukti pembayaran (muncul jika sudah upload) --}}
    <div class="card border-0 bg-light mb-4">
        <div class="card-body">
            <h6 class="font-weight-bold mb-2">{{ __('Bukti Pembayaran') }}</h6>
            @if(!empty($paymentProofUrl))
                <div class="small text-muted mb-2">
                    {{ __('Payment ID') }}: <strong>{{ $paymentId }}</strong>
                    @if(!empty($paymentReceipt) && !empty($paymentReceipt->receipt_id))
                        · {{ __('Receipt ID') }}: <strong>{{ $paymentReceipt->receipt_id }}</strong>
                    @endif
                    @if(!empty($paymentReceipt) && !empty($paymentReceipt->created_at))
                        · {{ __('Uploaded') }}: <strong>{{ \Carbon\Carbon::parse($paymentReceipt->created_at)->locale('id')->isoFormat('D MMM YYYY, HH:mm') }}</strong>
                    @endif
                </div>
                <div class="mb-2">
                    <a href="{{ $paymentProofUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-primary">
                        <i class="fa fa-external-link"></i> {{ __('Lihat Bukti Transfer') }}
                    </a>
                    <a href="{{ $paymentProofUrl }}" download class="btn btn-sm btn-outline-secondary">
                        <i class="fa fa-download"></i> {{ __('Download') }}
                    </a>
                </div>
                <div class="border rounded p-2 bg-white">
                    <img src="{{ $paymentProofUrl }}" alt="Payment proof" style="width:100%; height:auto; display:block;">
                </div>
            @else
                <p class="small text-muted mb-0">
                    {{ __('Belum ada bukti pembayaran yang diunggah.') }}
                </p>
            @endif
        </div>
    </div>

    {{-- Pembatalan --}}
    <div class="small text-muted">
        <strong class="text-dark">{{ __('Pembatalan') }}.</strong> {{ __('Untuk membatalkan atau mengubah reservasi, silakan hubungi tim kami melalui WhatsApp.') }}
    </div>

    {{-- Tombol aksi modal footer (dipindah ke footer oleh JS) — if/else berdasarkan status --}}
    @php
        $code = strtolower(trim($currentStatusCode ?? ''));
        $isRequested = in_array($code, ['requested', 'soon'], true);
        $isOnProcess = in_array($code, ['on_process', 'on_progress'], true);
        $isTransfered = in_array($code, ['transfered', 'paid'], true);
        $isTerminal = in_array($code, ['completed', 'complate', 'cancelled'], true);
    @endphp
    <div id="reservation-modal-footer-actions" style="display:none;">
        @if($isRequested)
            <button type="button" class="btn btn-success btn-approve-reservation"><i class="fa fa-check"></i> {{ __('Approve') }}</button>
            <button type="button" class="btn btn-danger btn-reject-reservation"><i class="fa fa-times"></i> {{ __('Reject') }}</button>
        @elseif($isTransfered)
            <button type="button" class="btn btn-success btn-complete-reservation"><i class="fa fa-check"></i> {{ __('Completed') }}</button>
            <button type="button" class="btn btn-danger btn-reject-reservation"><i class="fa fa-times"></i> {{ __('Reject') }}</button>
        @elseif($isOnProcess)
            <button type="button" class="btn btn-danger btn-reject-reservation"><i class="fa fa-times"></i> {{ __('Reject') }}</button>
        @elseif(!$isTerminal)
            <button type="button" class="btn btn-danger btn-reject-reservation"><i class="fa fa-times"></i> {{ __('Reject') }}</button>
        @endif
    </div>
</div>
