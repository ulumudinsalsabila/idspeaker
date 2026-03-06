@extends('layouts.main')

@section('css')
    <link rel="stylesheet" href="{{ asset('assets/css/speaker-show.css') }}" type="text/css">
@endsection

@section('content')
<span class="display-zero" hidden>{{ $Locale = LaravelLocalization::getCurrentLocale() }}</span>

<div class="speaker-show-page">
    {{-- 1. HERO – Full-width, strong hierarchy --}}
    <section class="speaker-hero">
        <div class="container speaker-hero-container">
            <div class="speaker-hero-grid">
                <div class="speaker-hero-media">
                    <div class="speaker-hero-photo-frame">
                        <img
                            src="{{ $speaker->img_speaker ? asset($speaker->img_speaker) : asset('images/6207bf1db095b5ed03009757b35.jpg') }}"
                            alt="{{ $speaker->speaker_name }}"
                            class="speaker-hero-photo"
                        >
                    </div>
                </div>
                <div class="speaker-hero-body">
                    <h1 class="speaker-hero-name">{!! $speaker->speaker_name !!}</h1>
                    <p class="speaker-hero-positioning">{{ $speaker->profession }}</p>
                    <div class="speaker-hero-badges">
                        @if($speaker->under)
                            <span class="hero-badge">{{ $speaker->under }}</span>
                        @endif
                        @if($speaker->topic_names)
                            @php $firstTopic = trim(explode(',', $speaker->topic_names)[0] ?? ''); @endphp
                            @if($firstTopic)
                                <span class="hero-badge">{{ $firstTopic }}</span>
                            @endif
                        @endif
                        <span class="hero-badge hero-badge-accent">{{ $speaker->profession }}</span>
                    </div>
                    <div class="speaker-hero-actions">
                        <button
                            type="button"
                            class="btn primary-btn reservasi-btn speaker-btn-booking"
                            data-target="{{ $eventId > 0 ? route('user.update-reservation', ['eventId' => Crypt::Encrypt($eventId)]) : url('/event-planner') }}"
                            data-speaker-id="{{ $speaker->speaker_id }}"
                            data-speaker-name="{{ $speaker->speaker_name }}"
                            data-speaker-expertise="{{ $speaker->topic_names }}"
                            data-speaker-company="{{ $speaker->under }}"
                            data-speaker-price="{{ $speakerPrice ?? 0 }}"
                        >
                            Booking untuk Seminar
                        </button>
                        <a href="{{ url('/event-planner') }}" class="btn btn-outline-speaker">Diskusi Event Anda</a>
                    </div>
                    <div class="speaker-hero-social">
                        @if(!empty($speaker->instagram))
                            <a href="https://{{ $speaker->instagram }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa fa-instagram"></i></a>
                        @endif
                        @if(!empty($speaker->facebook))
                            <a href="https://{{ $speaker->facebook }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa fa-facebook"></i></a>
                        @endif
                        @if(!empty($speaker->twitter))
                            <a href="https://{{ $speaker->twitter }}" target="_blank" rel="noopener" aria-label="Twitter"><i class="fa fa-twitter"></i></a>
                        @endif
                        @if(!empty($speaker->linkedin))
                            <a href="https://{{ $speaker->linkedin }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa fa-linkedin"></i></a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container speaker-body-container">
        <div class="speaker-layout">
            {{-- Main column --}}
            <main class="speaker-main">
                {{-- 2. TENTANG – Card --}}
                @if($speaker->description)
                    <section class="speaker-block speaker-block-about">
                        <h2 class="speaker-block-title">Tentang</h2>
                        <div class="speaker-about-content">
                            {!! $speaker->description !!}
                        </div>
                    </section>
                @endif

                {{-- 3. TOPIK SEMINAR – Card grid --}}
                @php
                    $topicList = $speaker->topic_names ? array_filter(array_map('trim', explode(',', $speaker->topic_names))) : [];
                @endphp
                @if(count($topicList) > 0)
                    <section class="speaker-block speaker-block-topics">
                        <h2 class="speaker-block-title">Topik Seminar</h2>
                        <div class="topic-cards">
                            @foreach($topicList as $topicName)
                                <article class="topic-card">
                                    <h3 class="topic-card-title">{{ $topicName }}</h3>
                                    <p class="topic-card-desc">Materi dapat disesuaikan dengan kebutuhan audiens dan format acara Anda.</p>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- 4 & 5. KENAPA + TESTIMONI – Two columns on desktop --}}
                <div class="speaker-block-row">
                    <section class="speaker-block speaker-block-why">
                        <h2 class="speaker-block-title">Kenapa Event Organizer Memilih Saya?</h2>
                        <ul class="why-list">
                            <li>Materi praktis & aplikatif</li>
                            <li>Dapat disesuaikan dengan kebutuhan audiens</li>
                            <li>Berpengalaman di dunia teknis & bisnis</li>
                            <li>Pembawaan komunikatif & terstruktur</li>
                        </ul>
                    </section>
                    <section class="speaker-block speaker-block-testimonials">
                        <h2 class="speaker-block-title">Testimoni</h2>
                        <p class="testimonials-placeholder">Testimoni dari klien dan event organizer akan ditampilkan di sini.</p>
                    </section>
                </div>

                {{-- 6. PAKET PROGRAM – Card --}}
                @if(count($packagePrograms) > 0)
                    <section class="speaker-block speaker-block-packages">
                        <h2 class="speaker-block-title">Paket Program</h2>
                        @php $packageTotal = count($packagePrograms); $index = 1; @endphp
                        <div class="package-list">
                            @foreach($packagePrograms as $packageProgram)
                                @if($index > $limitPackage) @break @endif
                                <a href="{{ route('package-program', ['slug' => $packageProgram->event_name], false) }}" class="package-link">
                                    <div class="package-poster {{ $packageProgram->event_poster ? 'has-poster' : 'no-poster' }}">
                                        <img
                                            src="{{ $packageProgram->event_poster ? (str_starts_with($packageProgram->event_poster, 'storage/') ? asset($packageProgram->event_poster) : asset('assets/images/event-poster/' . $packageProgram->event_poster)) : '' }}"
                                            alt="Poster {{ $packageProgram->event_name }}"
                                            class="package-poster-img"
                                        >
                                        <span class="package-poster-placeholder">Belum ada poster</span>
                                    </div>
                                    <div class="package-info">
                                        <h3 class="package-title">{{ $packageProgram->event_name }}</h3>
                                        <p class="package-meta">
                                            {{ $packageProgram->event_category_name }}
                                            <i class="fa fa-circle dot-sep"></i>
                                            {{ $packageProgram->summary_type }}
                                            <i class="fa fa-circle dot-sep"></i>
                                            {{ $packageProgram->summary_days }} hari
                                            <i class="fa fa-circle dot-sep"></i>
                                            {{ $packageProgram->summary_schedule }} sesi
                                        </p>
                                        <p class="package-description">{{ $packageProgram->description }}</p>
                                    </div>
                                </a>
                                @if($index < $packageTotal)<hr class="package-divider">@endif
                                @php $index++; @endphp
                            @endforeach
                        </div>
                        @if($packageTotal > $limitPackage)
                            <div class="package-more">
                                <a href="{{ route('package-program.speaker', ['speakerName' => $speaker->speaker_name], false) }}" class="btn btn-other-package">
                                    Tampilkan semua {{ $packageTotal }} paket <i class="fa fa-chevron-right"></i>
                                </a>
                            </div>
                        @endif
                    </section>
                @else
                    <section class="speaker-block speaker-block-packages">
                        <h2 class="speaker-block-title">Paket Program</h2>
                        <p class="no-packages">Pembicara ini belum memiliki paket program.</p>
                    </section>
                @endif

                {{-- 7. CTA BESAR --}}
                <section class="speaker-block speaker-cta-block">
                    <h2 class="speaker-cta-title">Siap Mengundang {{ $speaker->speaker_name }}?</h2>
                    <p class="speaker-cta-lead">Booking sekarang untuk seminar atau diskusikan kebutuhan event Anda.</p>
                    <div class="speaker-cta-buttons">
                        <button
                            type="button"
                            class="btn primary-btn reservasi-btn speaker-btn-booking"
                            data-target="{{ $eventId > 0 ? route('user.update-reservation', ['eventId' => Crypt::Encrypt($eventId)]) : url('/event-planner') }}"
                            data-speaker-id="{{ $speaker->speaker_id }}"
                            data-speaker-name="{{ $speaker->speaker_name }}"
                            data-speaker-expertise="{{ $speaker->topic_names }}"
                            data-speaker-company="{{ $speaker->under }}"
                            data-speaker-price="{{ $speakerPrice ?? 0 }}"
                        >
                            Booking Sekarang
                        </button>
                        <a href="{{ url('/event-planner') }}" class="btn btn-outline-speaker btn-outline-light">Diskusi Event</a>
                    </div>
                </section>
            </main>

            {{-- Sidebar – Sticky: booking card + rekomendasi --}}
            <aside class="speaker-sidebar">
                <div class="sidebar-inner">
                    <div class="sidebar-card sidebar-cta-card">
                        <h3 class="sidebar-card-title">Undang pembicara ini</h3>
                        <button
                            type="button"
                            class="btn primary-btn reservasi-btn w-100"
                            data-target="{{ $eventId > 0 ? route('user.update-reservation', ['eventId' => Crypt::Encrypt($eventId)]) : url('/event-planner') }}"
                            data-speaker-id="{{ $speaker->speaker_id }}"
                            data-speaker-name="{{ $speaker->speaker_name }}"
                            data-speaker-expertise="{{ $speaker->topic_names }}"
                            data-speaker-company="{{ $speaker->under }}"
                            data-speaker-price="{{ $speakerPrice ?? 0 }}"
                        >
                            Booking untuk Seminar
                        </button>
                        <a href="{{ url('/event-planner') }}" class="btn btn-outline-speaker w-100 mt-2">Diskusi Event</a>
                    </div>
                    <div class="sidebar-card sidebar-recommendations">
                        <h3 class="sidebar-card-title">Rekomendasi Lainnya</h3>
                        <div class="recommendations-grid">
                            @foreach($randomSpeakers as $randSpeaker)
                                <a href="{{ route('speakers.show', ['slug' => $randSpeaker->slug]) }}" class="recommendation-card">
                                    <div class="recommendation-card-photo-wrap">
                                        <img src="{{ $randSpeaker->img_speaker ? asset($randSpeaker->img_speaker) : asset('images/6207bf1db095b5ed03009757b35.jpg') }}" alt="{{ $randSpeaker->speaker_name }}" class="recommendation-card-photo">
                                    </div>
                                    <div class="recommendation-card-body">
                                        <span class="recommendation-card-name">{!! $randSpeaker->speaker_name !!}</span>
                                        <span class="recommendation-card-role">{{ $randSpeaker->profession }}</span>
                                    </div>
                                    <span class="recommendation-card-arrow" aria-hidden="true"></span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>

{{-- Sticky CTA mobile --}}
<div class="speaker-sticky-cta" id="speakerStickyCta">
    <div class="container">
        <button
            type="button"
            class="btn primary-btn reservasi-btn w-100"
            data-target="{{ $eventId > 0 ? route('user.update-reservation', ['eventId' => Crypt::Encrypt($eventId)]) : url('/event-planner') }}"
            data-speaker-id="{{ $speaker->speaker_id }}"
            data-speaker-name="{{ $speaker->speaker_name }}"
            data-speaker-expertise="{{ $speaker->topic_names }}"
            data-speaker-company="{{ $speaker->under }}"
            data-speaker-price="{{ $speakerPrice ?? 0 }}"
        >
            Booking untuk Seminar
        </button>
    </div>
</div>

@include('Pages.Speakers.modal-speaker-session')
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            initReservationButton();
            var stickyCta = $('#speakerStickyCta');
            if (stickyCta.length) {
                $(window).on('scroll', function() {
                    if ($(this).width() < 992 && $(this).scrollTop() > 350) {
                        stickyCta.addClass('is-visible');
                    } else {
                        stickyCta.removeClass('is-visible');
                    }
                });
            }
        });
    </script>
@endsection
