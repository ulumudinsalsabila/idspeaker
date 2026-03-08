@php
    use Carbon\Carbon;
@endphp
@if($programPackages->count())
    @foreach($programPackages as $index => $programPackage)
        <div class="paket-box">
            <div class="paket-content">
                <div class="preview-container-poster mr-4 mb-3" id="previewContainer">
                    <img id="previewImagePoster" 
                        src="{{ $programPackage['event_poster'] ? (str_starts_with($programPackage['event_poster'], 'storage/') ? asset($programPackage['event_poster']) : asset('assets/images/event-poster/' . $programPackage['event_poster'])) : '' }}" 
                        alt="Preview Poster" 
                        class="preview-image-poster" 
                        style="display: {{ isset($programPackage['event_poster']) ? 'block' : 'none' }};">
                    <div id="placeholderText" 
                        class="placeholder-text" 
                        style="display: {{ isset($programPackage['event_poster']) ? 'none' : 'flex' }};">
                        Belum ada poster acara
                    </div>
                </div>
                
                <div class="paket-header">
                    <h3>{{ $programPackage['event_name'] }}</h3>
                    <h5 class="company">{{ $programPackage['organizer'] }}</h5>
                    <p class="summary">
                        {{ $programPackage['event_category_name'] }}
                        <i class="fa fa-circle dot-separator"></i>
                        {{ $programPackage['summary_schedule'] }} sesi
                        <i class="fa fa-circle dot-separator"></i>
                        {{ $programPackage['summary_days'] }} hari
                        <i class="fa fa-circle dot-separator"></i>
                        {{ $programPackage['summary_type'] }}
                    </p>
                    <p class="package-desc">{{ $programPackage['description'] }}</p>
                </div>

                <div class="price-box">
                    <h3>Rp {{ number_format($programPackage['price'], 0, ',', '.') }},-</h3>
                </div>
            </div>

            <div class="tab-menu">
                <ul>
                    <li><a href="#" class="tab-link" data-tab="jadwal-{{ $counter }}">Jadwal</a></li>
                    <li><a href="#" class="tab-link" data-tab="ketentuan-{{ $counter }}">Ketentuan</a></li>
                    <li>
                        <button type="button" class="btn btn-solid choose-package" 
                            data-event-id="{{ $programPackage['event_id'] }}"
                            data-url-draft="{{ route('event-planner.index') }}">Pilih Paket</button>
                    </li>
                </ul>
            </div>

            <div class="tab-content">
                <!-- Jadwal Tab -->
                <div id="jadwal-{{ $counter }}" class="tab-pane" style="display: none;">
                    <div class="timeline">
                    @if(!empty($programPackage['schedules']))
                        @foreach($programPackage['schedules'] as $indexSchedule => $schedule)
                        <div class="timeline-session">
                            <h5>Sesi {{ $indexSchedule+1 }}</h5>
                        </div>
                        <div class="timeline-middle {{ $indexSchedule+1 < count($programPackage['schedules']) ? '' : 'last' }}">
                            <div class="timeline-circle"></div>
                        </div>
                        <div class="timeline-component timeline-content">
                            <div class="detail-event">

                                {{-- Nama sesi --}}
                                @if(!empty($schedule['session_name']))
                                    <p>
                                        <i class="fa fa-comment" title="Nama Sesi"></i>
                                        &nbsp; {{ $schedule['session_name'] }}
                                    </p>
                                @endif

                                {{-- Durasi sesi --}}
                                @if(!empty($schedule['time_start']) && !empty($schedule['time_end']))
                                    <p>
                                        <i class="fa fa-hourglass" title="Lama Sesi"></i>
                                        &nbsp;

                                        @php
                                            $startTime = \Carbon\Carbon::parse($schedule['time_start']);
                                            $endTime = \Carbon\Carbon::parse($schedule['time_end']);

                                            $diff = $endTime->diff($startTime);
                                            $hours = $diff->h;
                                            $minutes = $diff->i;
                                        @endphp

                                        {{ $hours }} jam @if($minutes > 0) {{ $minutes }} menit @endif
                                        ({{ $schedule['is_offline'] ? 'Offline' : 'Online' }})
                                    </p>
                                @endif

                                {{-- Lokasi --}}
                                @if(!empty($schedule['address']) && $schedule['is_offline'])
                                    <p>
                                        <i class="fa fa-map-marker" title="Lokasi"></i>
                                        &nbsp; {{ $schedule['address'] }}
                                    </p>
                                @endif

                                {{-- Pembicara utama --}}
                                @if(!empty($schedule['main_speaker']))
                                    <p>
                                        <i class="fa fa-user" title="Pembicara Utama"></i>
                                        &nbsp; {{ $schedule['main_speaker'] }}
                                    </p>
                                @endif

                                {{-- Pembicara pengganti --}}
                                @if(!empty($schedule['other_speakers']))
                                    <p>
                                        <i class="fa fa-refresh" title="Pembicara Pengganti"></i>
                                        &nbsp; {{ $schedule['other_speakers'] }}
                                    </p>
                                @endif

                            </div>
                        </div>
                        @endforeach
                    @endif
                    </div>
                </div>
            </div>

            <!-- Ketentuan Paket Tab -->
            <div id="ketentuan-{{ $counter }}" class="tab-pane" style="display: none;">
                <p>Dengan memesan paket ini, Anda dapat:</p>
                    
                <ul>
                    <li>menentukan tanggal dan waktu acara</li>
                    <li>mengubah lokasi acara dengan persetujuan pihak penyelenggara</li>
                </ul>
                </br>
                <p>
                    Harga paket program tertera hanya berlaku untuk biaya pembicara. Tidak termasuk biaya pelaksanaan acara 
                    (sewa lokasi, konsumsi acara, dll)
                    </br>
                    Setelah melakukan reservasi paket, pihak penyelenggara akan mereview reservasi Anda. Kami akan mengirimkan 
                    email pembayaran setelah pihak penyelenggara menyetujui reservasi Anda.
                </p>
            </div>
        </div>
        @php $counter++ @endphp
    @endforeach
@else
    <p class="text-center" style="margin-top: 2em;">Data paket program tidak ditemukan</p>
@endif