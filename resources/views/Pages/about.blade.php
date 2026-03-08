@extends('layouts.main')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/speakers-index.css') }}" type="text/css">
@endsection

@section('body_class', 'page-about-us')

@section('content')
<span class="display-zero" hidden>{{ $Locale = LaravelLocalization::getCurrentLocale() }}</span>

<!-- Hero: same as speakers (red background) — benefit-driven, dengan social proof -->
<section class="speakers-hero">
    <div class="speakers-hero-container">
        <div class="speakers-hero-inner">
            <!-- <div class="speakers-hero-tag">
                <i class="fa fa-trophy" aria-hidden="true"></i>
                <span>{{ $main->hero_tag ?? 'Platform Speaker #1 di Indonesia' }}</span>
            </div> -->
            <h1 class="speakers-hero-title">
                {{ $main->hero_headline ?? 'Di Balik Ribuan Acara Luar Biasa' }}
                <span class="speakers-hero-accent">{{ $main->hero_headline_accent ?? 'Ada Kami' }}</span>
            </h1>
            <p class="speakers-hero-sub">
                {{ $main->hero_caption ?? 'Sejak 2018, kami telah menghubungkan ribuan event organizer dengan pembicara terbaik Indonesia — cepat, terpercaya, dan tanpa ribet.' }}
            </p>
            <div class="speakers-hero-stats">
                <div class="speakers-hero-stat">
                    <span class="speakers-hero-stat-num">500+</span>
                    <span class="speakers-hero-stat-label">Speaker Expert</span>
                </div>
                <span class="speakers-hero-stat-divider" aria-hidden="true">|</span>
                <div class="speakers-hero-stat">
                    <span class="speakers-hero-stat-num">5.000+</span>
                    <span class="speakers-hero-stat-label">Acara Sukses</span>
                </div>
                <span class="speakers-hero-stat-divider" aria-hidden="true">|</span>
                <div class="speakers-hero-stat">
                    <span class="speakers-hero-stat-num">98%</span>
                    <span class="speakers-hero-stat-label">Kepuasan Klien</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Content: white section (same structure as speakers list section) -->
<section class="speaker-section spad speakers-list-section about-content-section">
    <div class="container">
        @if(isset($stories) && $stories->isNotEmpty())
        <div class="row mt-5">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>{{ $main->story_title ?? 'Perjalanan Kami Membangun Yang Terbaik' }}</h2>
                    <p>{{ $main->story_subtitle ?? 'Dari startup kecil hingga platform speaker terpercaya di Indonesia — ini cerita kami.' }}</p>
                </div>
            </div>
        </div>
        @php
            $storyIcons = ['fa-rocket', 'fa-chart-line', 'fa-users', 'fa-lightbulb-o', 'fa-star', 'fa-trophy'];
        @endphp
        <div class="row about-story-row">
            @php $half = (int) ceil($stories->count() / 2); $left = $stories->take($half); $right = $stories->skip($half); @endphp
            <div class="col-lg-6">
                <div class="story-left">
                    @foreach($left as $idx => $s)
                    <div class="story-item story-item-with-icon">
                        <div class="story-item-icon"><i class="fa {{ $storyIcons[$idx % count($storyIcons)] }}" aria-hidden="true"></i></div>
                        <h2>{{ $s->year }}</h2>
                        <div class="si-text">
                            <h4>{{ $s->title }}</h4>
                            <p>{!! nl2br(e($s->description)) !!}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-6">
                <div class="story-right">
                    @foreach($right as $idx => $s)
                    <div class="story-item story-item-with-icon">
                        <div class="story-item-icon"><i class="fa {{ $storyIcons[($half + $idx) % count($storyIcons)] }}" aria-hidden="true"></i></div>
                        <h2>{{ $s->year }}</h2>
                        <div class="si-text">
                            <h4>{{ $s->title }}</h4>
                            <p>{!! nl2br(e($s->description)) !!}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        @if(isset($testimonials) && $testimonials->isNotEmpty())
        <div class="row mt-5">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>{{ $main->testimonial_title ?? 'Testimoni' }}</h2>
                    @if(!empty($main->testimonial_subtitle))
                    <p>{!! nl2br(e($main->testimonial_subtitle)) !!}</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="row">
                    <div class="testimonial-slider owl-carousel">
                        @foreach($testimonials as $t)
                        <div class="col-lg-6">
                            <div class="testimonial-item">
                                <div class="ti-author">
                                    <div class="quote-pic">
                                        <img src="{{ asset('assets/images/quote.png') }}" alt="Quote Icon">
                                    </div>
                                    <div class="ta-pic">
                                        <img src="{{ $t->image ? asset($t->image) : asset('assets/images/default-avatar.png') }}" alt="{{ $t->name }}">
                                    </div>
                                    <div class="ta-text">
                                        <h5>{{ $t->name }}</h5>
                                        <span class="ta-role">{{ $t->role }}</span>
                                    </div>
                                </div>
                                <p>"{!! nl2br(e(\Illuminate\Support\Str::limit($t->quote, 220))) !!}"</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Mengapa Memilih Kami (ganti section Lokasi) -->
        <div class="row mt-5 about-why-us">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>Mengapa Memilih Kami</h2>
                    <p>Alasan ribuan event organizer mempercayakan pencarian pembicara kepada IDSpeaker.</p>
                </div>
            </div>
        </div>
        <div class="row about-why-us-cards">
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="about-why-card">
                    <div class="about-why-icon"><i class="fa fa-check-circle" aria-hidden="true"></i></div>
                    <h4>Pembicara Terverifikasi</h4>
                    <p>Setiap speaker melalui proses kurasi kualitas dan pengalaman.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="about-why-card">
                    <div class="about-why-icon"><i class="fa fa-clock-o" aria-hidden="true"></i></div>
                    <h4>Proses Cepat</h4>
                    <p>Temukan dan pesan pembicara sesuai kebutuhan tanpa ribet.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="about-why-card">
                    <div class="about-why-icon"><i class="fa fa-shield" aria-hidden="true"></i></div>
                    <h4>Transaksi Aman</h4>
                    <p>Pembayaran dan kesepakatan tercatat dengan jelas.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="about-why-card">
                    <div class="about-why-icon"><i class="fa fa-headphones" aria-hidden="true"></i></div>
                    <h4>Dukungan Penuh</h4>
                    <p>Tim kami siap membantu dari pencarian hingga acara selesai.</p>
                </div>
            </div>
        </div>

        <!-- Kontak minimal (tanpa alamat/map/website) - email domain IDSpeaker -->
        @php
            $contactEmail = option('Email', '');
            if ($contactEmail && (str_contains($contactEmail, 'life-coach') || str_contains($contactEmail, 'life_coach'))) {
                $contactEmail = 'contact@idspeaker.id';
            }
        @endphp
        <div class="row mt-5 about-contact-minimal">
            <div class="col-lg-12 text-center">
                <p class="about-contact-text">
                    <span>{{ __('main.phone') }}: {{ option('PhoneNumber', '') }}</span>
                    <span class="mx-2">|</span>
                    <span>{{ __('main.Email') }}: <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></span>
                </p>
            </div>
        </div>

        <!-- CTA Section: aksi utama, bukan form kontak -->
        <section class="contact-from-section spad about-cta-section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10 col-xl-8 text-center">
                        <h2 class="about-cta-title">Siap Mencari Pembicara?</h2>
                        <p class="about-cta-sub">Ceritakan kebutuhan acara Anda — tim kami merespons dalam 1×24 jam dengan rekomendasi pembicara terbaik.</p>
                        <a href="{{ route('speakers') }}" class="site-btn about-cta-btn">Temukan Speaker Sekarang</a>
                        <p class="about-cta-contact">atau hubungi kami di <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>
                        <p class="about-cta-trust">🔒 Data Anda aman. Kami tidak menyebarkan informasi pribadi.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</section>
@endsection
