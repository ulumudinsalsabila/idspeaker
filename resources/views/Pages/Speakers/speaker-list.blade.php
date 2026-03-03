@php
    use Illuminate\Support\Facades\Crypt;
@endphp

@if($speakers->count())
    @foreach($speakers as $index => $speaker)
    <div class="col-sm-6 col-lg-6 mb-4 speaker-item {{ $index >= 6 ? 'hidden' : '' }}">
        <div class="speaker-item-inner">
            <div class="row">
                <div class="col-lg-6">
                    <div class="si-pic">
                        <img src="{{ $speaker->img_speaker ? asset($speaker->img_speaker) : asset('images/6207bf1db095b5ed03009757b35.jpg') }}">
                        <div class="profession">{{ $speaker->profession }}</div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="si-text">
                        <div class="si-title">
                            <h4>{!! $speaker->speaker_name !!}</h4>
                            <span>@if($speaker->role_name == 'Personal') Personal @else {{ $speaker->under }} @endif</span>
                        </div>
                        <div class="collection-list-12 w-dyn-items">
                            <div class="si-tag-wrapper">
                                @php
                                    // Pisahkan string 'tag' menjadi array berdasarkan koma
                                    $tags = explode(',', $speaker->topic_names);
                                    // Hitung jumlah tag
                                    $totalTags = count($tags);
                                @endphp

                                @if($totalTags > 0 && current($tags) != '')
                                    @foreach($tags as $key => $tag)
                                        @if($key < 2) <!-- Tampilkan hanya 2 tag pertama -->
                                            <div class="si-tag-2">
                                                {{ trim($tag) }} <!-- Tampilkan setiap tag, hapus spasi ekstra -->
                                            </div>
                                        @endif
                                    @endforeach

                                    @if($totalTags > 2)
                                        <!-- Tampilkan badge jika ada lebih dari 2 tag -->
                                        <div class="si-tag-2">
                                            +{{ $totalTags - 2 }} topik lainnya
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                        <div class="desc-speaker"><p>{!! $speaker->description !!}</p></div>
                        <div class="btn-actions">
                            @php 
                                $priority = request()->query('priority');
                                $session = request()->query('session');
                                $params = '';

                                if(!is_null($priority) && !is_null($session)) {
                                    $params = http_build_query([
                                        'priority' => $priority, 
                                        'session' => $session, 
                                        'update' => $eventId ?? 0
                                    ]);
                                }
                            @endphp
                            <a class="btn btn-solid" href="{{ url('speakers', $speaker->slug) . '?' . $params }}">Lihat Profil</a>
                            <button class="btn btn-line reservasi-btn" 
                                data-target="{{ $eventId > 0 ? route('user.update-reservation', ['eventId' => Crypt::Encrypt($eventId)]) : url('/event-planner') }}"
                                data-speaker-id="{{ $speaker->speaker_id }}" 
                                data-speaker-name="{{ $speaker->speaker_name }}" 
                                data-speaker-expertise="{{ $speaker->topic_names }}" 
                                data-speaker-company="{{ $speaker->under }}" 
                                data-speaker-price="{{ $speaker->base_price }}">
                                Reservasi
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
@else
    <p class="text-center" style="margin-top: 2em;">Data pembicara tidak ditemukan</p>
@endif