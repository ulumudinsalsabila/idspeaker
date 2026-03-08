@php
    use Illuminate\Support\Facades\Crypt;
@endphp

@if($speakers->count())
    @foreach($speakers as $index => $speaker)
    @php
        $tags = array_filter(array_map('trim', explode(',', $speaker->topic_names ?? '')));
        $location = $speaker->location ?? 'Jakarta';
        $rating = '4.9';
        $price = isset($speaker->base_price) && $speaker->base_price ? number_format($speaker->base_price, 0, ',', '.') : '15.000.000';
        $detailUrl = url('speakers', $speaker->slug);
        $params = request()->only(['priority', 'session']);
        if (!empty($params['priority']) && !empty($params['session'])) {
            $detailUrl .= '?' . http_build_query(array_merge($params, ['update' => $eventId ?? 0]));
        }
        $shortDesc = $speaker->description ? \Illuminate\Support\Str::limit(strip_tags($speaker->description), 100) : null;
    @endphp
    <div class="col-12 col-sm-6 col-lg-4 mb-4 speaker-item">
        <article class="speaker-card-v2">
            <a href="{{ $detailUrl }}" class="speaker-card-v2-photo">
                <img src="{{ $speaker->img_speaker ? asset($speaker->img_speaker) : asset('images/6207bf1db095b5ed03009757b35.jpg') }}" alt="{{ $speaker->speaker_name }}">
                <!-- <span class="speaker-card-v2-badge"><i class="fa fa-certificate" aria-hidden="true"></i> Verified Expert</span> -->
            </a>
            <div class="speaker-card-v2-body">
                <h3 class="speaker-card-v2-name">{!! $speaker->speaker_name !!}</h3>
                <p class="speaker-card-v2-profession">{{ $speaker->profession ?? 'Speaker' }}</p>
                @if($shortDesc)
                <p class="speaker-card-v2-desc">{{ $shortDesc }}</p>
                @endif
                <div class="speaker-card-v2-meta">
                    <span class="speaker-card-v2-loc"><i class="fa fa-map-marker" aria-hidden="true"></i> {{ $location }}</span>
                    <span class="speaker-card-v2-rating"><i class="fa fa-star" aria-hidden="true"></i> {{ $rating }}</span>
                </div>
                @if(count($tags) > 0)
                <div class="speaker-card-v2-tags">
                    @foreach(array_slice($tags, 0, 5) as $tag)
                    <span class="speaker-card-v2-tag">{{ trim($tag) }}</span>
                    @endforeach
                </div>
                @endif
                <div class="speaker-card-v2-divider" aria-hidden="true"></div>
                <div class="speaker-card-v2-price-row">
                    <div class="speaker-card-v2-price-col">
                        <span class="speaker-card-v2-price-label">Mulai dari</span>
                        <span class="speaker-card-v2-price">Rp {{ $price }}</span>
                    </div>
                    <a href="{{ $detailUrl }}" class="speaker-card-v2-detail-link">Lihat Detail <i class="fa fa-arrow-right speaker-card-v2-detail-arrow" aria-hidden="true"></i></a>
                </div>
                <button type="button" class="btn reservasi-btn speaker-card-v2-reservasi"
                    data-target="{{ $eventId > 0 ? route('user.update-reservation', ['eventId' => Crypt::Encrypt($eventId)]) : url('/event-planner') }}"
                    data-speaker-id="{{ $speaker->speaker_id }}"
                    data-speaker-name="{{ $speaker->speaker_name }}"
                    data-speaker-expertise="{{ $speaker->topic_names }}"
                    data-speaker-company="{{ $speaker->under ?? '' }}"
                    data-speaker-price="{{ $speaker->base_price }}">Reservasi</button>
            </div>
        </article>
    </div>
    @endforeach
@else
    <div class="col-12"><p class="text-center speakers-empty">Data pembicara tidak ditemukan.</p></div>
@endif