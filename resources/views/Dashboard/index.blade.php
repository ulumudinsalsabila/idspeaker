@extends('Dashboard.main')

@section('Dashboard')
<style>
.dashboard-wrap { --dash-primary: #4f46e5; --dash-success: #059669; --dash-info: #0284c7; --dash-warning: #d97706; --dash-danger: #dc2626; --dash-muted: #64748b; }
.dash-hero { background: linear-gradient(135deg, #1e293b 0%, #334155 50%, #1e3a5f 100%); border-radius: 16px; padding: 28px 32px; color: #fff; margin-bottom: 24px; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px; min-height: 140px; }
.dash-hero::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at 90% 20%, rgba(99, 102, 241, 0.15) 0%, transparent 50%); pointer-events: none; }
.dash-hero-content { position: relative; z-index: 1; flex: 1; min-width: 200px; }
.dash-hero h1 { font-size: 1.65rem; font-weight: 700; margin: 0 0 6px 0; letter-spacing: -0.02em; color: #fff !important; }
.dash-hero p { opacity: .9; margin: 0; font-size: 0.95rem; line-height: 1.5; max-width: 480px; color: #fff !important; }
.dash-hero-visual { position: relative; z-index: 1; flex-shrink: 0; }
.dash-hero-illus { width: 160px; height: 120px; }
@media (max-width: 768px) { .dash-hero-illus { width: 120px; height: 90px; } }
.dash-hero .hero-circle { position: absolute; border-radius: 50%; background: rgba(255,255,255,.06); animation: heroFloat 6s ease-in-out infinite; }
.dash-hero .hero-circle-1 { width: 80px; height: 80px; top: -20px; right: 100px; animation-delay: 0s; }
.dash-hero .hero-circle-2 { width: 40px; height: 40px; bottom: 10px; right: 180px; animation-delay: 1.5s; }
.dash-hero .hero-circle-3 { width: 24px; height: 24px; top: 50%; right: 40px; animation-delay: 3s; }
@keyframes heroFloat { 0%, 100% { transform: translateY(0) scale(1); opacity: .6; } 50% { transform: translateY(-10px) scale(1.05); opacity: .9; } }
.dash-hero .hero-icon-pulse { animation: heroPulse 2s ease-in-out infinite; }
@keyframes heroPulse { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: .85; transform: scale(1.03); } }
.dash-card { background: #fff; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.08); border: 1px solid #e2e8f0; margin-bottom: 20px; overflow: visible; transition: box-shadow .2s; }
.dash-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,.1); }
.dash-card-header { padding: 16px 20px; border-bottom: 1px solid #f1f5f9; font-weight: 600; color: #1e293b; font-size: 0.95rem; }
.dash-card-body { padding: 20px; }
.dash-stat { display: flex; align-items: center; padding: 16px 20px; border-radius: 12px; margin-bottom: 12px; color: #fff; text-decoration: none; transition: transform .15s, box-shadow .2s; }
.dash-stat:hover { color: #fff; text-decoration: none; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,.15); }
.dash-stat:last-child { margin-bottom: 0; }
.dash-stat-icon { width: 48px; height: 48px; border-radius: 10px; background: rgba(255,255,255,.25); display: flex; align-items: center; justify-content: center; font-size: 1.22rem; margin-right: 16px; flex-shrink: 0; }
.dash-stat-content { flex: 1; min-width: 0; }
.dash-stat-value { font-size: 1.5rem; font-weight: 700; line-height: 1.2; }
.dash-stat-label { font-size: 0.8rem; opacity: .9; margin-top: 2px; }
.dash-stat-arrow { opacity: .8; font-size: 0.9rem; }
.dash-chart-box { position: relative; height: 280px; }
.dash-chart-box-sm { height: 240px; }
.dash-table th { font-weight: 600; color: #475569; font-size: 0.75rem; text-transform: uppercase; letter-spacing: .05em; border-bottom: 1px solid #e2e8f0; }
.dash-table td { vertical-align: middle !important; }
.dash-badge { display: inline-block; padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 500; }
.dash-list-item { display: flex; align-items: center; padding: 12px 20px; border-bottom: 1px solid #f1f5f9; min-height: 52px; box-sizing: border-box; }
.dash-list-item:last-child { border-bottom: none; }
.dash-list-wrap { padding-bottom: 12px; overflow: visible; }
.dash-empty { color: #94a3b8; font-size: 0.9rem; padding: 24px; text-align: center; }
</style>

<div class="content sm-gutter dashboard-wrap">
  <div class="container-fluid padding-25 sm-padding-10">
    <!-- Hero welcome -->
    <div class="dash-hero">
      <div class="hero-circle hero-circle-1"></div>
      <div class="hero-circle hero-circle-2"></div>
      <div class="hero-circle hero-circle-3"></div>
      <div class="dash-hero-content">
        <h1>{{ __('Welcome back') }}@php $u = auth()->user(); $displayName = $u ? (optional($u)->name ?? optional($u)->fullname ?? optional($u)->user_name ?? null) : null; @endphp@if($displayName), {{ $displayName }}@endif</h1>
        <p>{{ __('Here’s an overview of your platform: users, speakers, packages, and activity.') }}</p>
      </div>
      <div class="dash-hero-visual hero-icon-pulse">
        <svg class="dash-hero-illus" viewBox="0 0 200 140" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <!-- Chart bars -->
          <rect x="30" y="70" width="28" height="45" rx="4" fill="rgba(255,255,255,0.25)"/>
          <rect x="66" y="50" width="28" height="65" rx="4" fill="rgba(255,255,255,0.35)"/>
          <rect x="102" y="35" width="28" height="80" rx="4" fill="rgba(255,255,255,0.45)"/>
          <rect x="138" y="55" width="28" height="60" rx="4" fill="rgba(255,255,255,0.3)"/>
          <!-- Microphone / speaker icon -->
          <circle cx="100" cy="52" r="22" fill="rgba(255,255,255,0.2)" stroke="rgba(255,255,255,0.5)" stroke-width="3"/>
          <path d="M100 38v8m0 0c-2.2 0-4 1.8-4 4s1.8 4 4 4 4-1.8 4-4-1.8-4-4-4zm0 8v14m-6 0h12" stroke="rgba(255,255,255,0.9)" stroke-width="2.5" stroke-linecap="round" fill="none"/>
          <!-- Decorative dots -->
          <circle cx="170" cy="30" r="4" fill="rgba(255,255,255,0.4)"/>
          <circle cx="180" cy="100" r="3" fill="rgba(255,255,255,0.3)"/>
        </svg>
      </div>
    </div>

    <!-- Stat cards -->
    <div class="row">
      <div class="col-6 col-md-4 col-lg-3 m-b-15">
        <a href="{{ route('Users.index') }}" class="dash-stat" style="background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);">
          <div class="dash-stat-icon"><i class="fa fa-users"></i></div>
          <div class="dash-stat-content">
            <div class="dash-stat-value">{{ number_format($stats['users'] ?? 0) }}</div>
            <div class="dash-stat-label">{{ __('Users') }}</div>
          </div>
          <span class="dash-stat-arrow">&rarr;</span>
        </a>
      </div>
      <div class="col-6 col-md-4 col-lg-3 m-b-15">
        <a href="{{ route('SpeakerControllers.index') }}" class="dash-stat" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
          <div class="dash-stat-icon"><i class="fa fa-microphone"></i></div>
          <div class="dash-stat-content">
            <div class="dash-stat-value">{{ number_format($stats['speakers'] ?? 0) }}</div>
            <div class="dash-stat-label">{{ __('Speakers') }}</div>
          </div>
          <span class="dash-stat-arrow">&rarr;</span>
        </a>
      </div>
      <div class="col-6 col-md-4 col-lg-3 m-b-15">
        <a href="{{ route('EventControllers.index') }}" class="dash-stat" style="background: linear-gradient(135deg, #0284c7 0%, #0ea5e9 100%);">
          <div class="dash-stat-icon"><i class="fa fa-calendar-alt"></i></div>
          <div class="dash-stat-content">
            <div class="dash-stat-value">{{ number_format($stats['packages'] ?? 0) }}</div>
            <div class="dash-stat-label">{{ __('Package Programs') }}</div>
          </div>
          <span class="dash-stat-arrow">&rarr;</span>
        </a>
      </div>
      <div class="col-6 col-md-4 col-lg-3 m-b-15">
        <a href="{{ route('TopicControllers.index') }}" class="dash-stat" style="background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);">
          <div class="dash-stat-icon"><i class="fa fa-stream"></i></div>
          <div class="dash-stat-content">
            <div class="dash-stat-value">{{ number_format($stats['topics'] ?? 0) }}</div>
            <div class="dash-stat-label">{{ __('Topics') }}</div>
          </div>
          <span class="dash-stat-arrow">&rarr;</span>
        </a>
      </div>
      <div class="col-6 col-md-4 col-lg-3 m-b-15">
        <a href="{{ route('CategoryControllers.index') }}" class="dash-stat" style="background: linear-gradient(135deg, #7c3aed 0%, #8b5cf6 100%);">
          <div class="dash-stat-icon"><i class="fa fa-hashtag"></i></div>
          <div class="dash-stat-content">
            <div class="dash-stat-value">{{ number_format($stats['categories'] ?? 0) }}</div>
            <div class="dash-stat-label">{{ __('Categories') }}</div>
          </div>
          <span class="dash-stat-arrow">&rarr;</span>
        </a>
      </div>
      <div class="col-6 col-md-4 col-lg-3 m-b-15">
        <a href="{{ route('Messages.index') }}" class="dash-stat" style="background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);">
          <div class="dash-stat-icon"><i class="fa fa-envelope"></i></div>
          <div class="dash-stat-content">
            <div class="dash-stat-value">{{ number_format($stats['messages'] ?? 0) }}</div>
            <div class="dash-stat-label">{{ __('Messages') }}</div>
          </div>
          <span class="dash-stat-arrow">&rarr;</span>
        </a>
      </div>
      <div class="col-6 col-md-4 col-lg-3 m-b-15">
        <a href="{{ route('Reservations.index') }}" class="dash-stat" style="background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%);">
          <div class="dash-stat-icon"><i class="fa fa-bookmark"></i></div>
          <div class="dash-stat-content">
            <div class="dash-stat-value">{{ number_format($stats['reservations'] ?? 0) }}</div>
            <div class="dash-stat-label">{{ __('Reservations') }}</div>
          </div>
          <span class="dash-stat-arrow">&rarr;</span>
        </a>
      </div>
      <div class="col-6 col-md-4 col-lg-3 m-b-15">
        <a href="{{ route('Settings.index') }}" class="dash-stat" style="background: linear-gradient(135deg, #475569 0%, #64748b 100%);">
          <div class="dash-stat-icon"><i class="fa fa-cog"></i></div>
          <div class="dash-stat-content">
            <div class="dash-stat-value">{{ __('Site') }}</div>
            <div class="dash-stat-label">{{ __('Settings') }}</div>
          </div>
          <span class="dash-stat-arrow">&rarr;</span>
        </a>
      </div>
    </div>

    <!-- Charts row 1: Activity + Content distribution -->
    <div class="row">
      <div class="col-lg-8 m-b-20">
        <div class="dash-card">
          <div class="dash-card-header">{{ __('Activity (Last 6 Months)') }}</div>
          <div class="dash-card-body">
            <p class="text-muted small mb-3">{{ __('New speakers and package programs created per month.') }}</p>
            <div class="dash-chart-box">
              <canvas id="chartActivity"></canvas>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 m-b-20">
        <div class="dash-card">
          <div class="dash-card-header">{{ __('Content Overview') }}</div>
          <div class="dash-card-body">
            <p class="text-muted small mb-3">{{ __('Distribution of main content types.') }}</p>
            <div class="dash-chart-box dash-chart-box-sm">
              <canvas id="chartDistribution"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Charts row 2: Users growth + Messages + Packages by category -->
    <div class="row">
      <div class="col-lg-4 m-b-20">
        <div class="dash-card">
          <div class="dash-card-header">{{ __('New Users (Last 6 Months)') }}</div>
          <div class="dash-card-body">
            <div class="dash-chart-box dash-chart-box-sm">
              <canvas id="chartUsers"></canvas>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 m-b-20">
        <div class="dash-card">
          <div class="dash-card-header">{{ __('Messages (Last 6 Months)') }}</div>
          <div class="dash-card-body">
            <div class="dash-chart-box dash-chart-box-sm">
              <canvas id="chartMessages"></canvas>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 m-b-20">
        <div class="dash-card">
          <div class="dash-card-header">{{ __('Packages by Category') }}</div>
          <div class="dash-card-body">
            <div class="dash-chart-box dash-chart-box-sm">
              <canvas id="chartByCategory"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent data: Speakers, Packages, Messages, Reservations -->
    <div class="row">
      <div class="col-lg-3 col-md-6 m-b-20">
        <div class="dash-card">
          <div class="dash-card-header d-flex justify-content-between align-items-center">
            <span>{{ __('Recent Speakers') }}</span>
            <a href="{{ route('SpeakerControllers.index') }}" class="btn btn-sm btn-default">{{ __('View all') }}</a>
          </div>
          <div class="dash-card-body p-0 dash-list-wrap">
            @if(isset($recentSpeakers) && $recentSpeakers->isNotEmpty())
              @foreach($recentSpeakers as $s)
              <a href="{{ route('SpeakerControllers.edit', $s->slug) }}" class="dash-list-item" style="text-decoration: none; color: inherit;">
                <div class="flex-grow-1">
                  <strong>{{ $s->speaker_name }}</strong>
                  <div class="text-muted small">{{ $s->profession ?? '-' }}</div>
                </div>
                <span class="text-muted small">{{ $s->created_at ? $s->created_at->diffForHumans() : '' }}</span>
              </a>
              @endforeach
            @else
              <div class="dash-empty">{{ __('No speakers yet.') }}</div>
            @endif
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 m-b-20">
        <div class="dash-card">
          <div class="dash-card-header d-flex justify-content-between align-items-center">
            <span>{{ __('Recent Packages') }}</span>
            <a href="{{ route('EventControllers.index') }}" class="btn btn-sm btn-default">{{ __('View all') }}</a>
          </div>
          <div class="dash-card-body p-0 dash-list-wrap">
            @if(isset($recentPackages) && $recentPackages->isNotEmpty())
              @foreach($recentPackages as $p)
              <a href="{{ route('EventControllers.edit', $p->slug) }}" class="dash-list-item" style="text-decoration: none; color: inherit;">
                <div class="flex-grow-1">{{ Str::limit($p->event_name, 35) }}</div>
                <span class="text-muted small">{{ $p->created_at ? $p->created_at->diffForHumans() : '' }}</span>
              </a>
              @endforeach
            @else
              <div class="dash-empty">{{ __('No packages yet.') }}</div>
            @endif
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 m-b-20">
        <div class="dash-card">
          <div class="dash-card-header d-flex justify-content-between align-items-center">
            <span>{{ __('Recent Reservations') }}</span>
            <a href="{{ route('Reservations.index') }}" class="btn btn-sm btn-default">{{ __('View all') }}</a>
          </div>
          <div class="dash-card-body p-0 dash-list-wrap">
            @if(isset($recentReservations) && $recentReservations->isNotEmpty())
              @foreach($recentReservations as $r)
              <a href="{{ route('Reservations.edit', $r->slug) }}" class="dash-list-item" style="text-decoration: none; color: inherit;">
                <div class="flex-grow-1">
                  <strong>{{ Str::limit($r->event_name, 28) }}</strong>
                  <div class="text-muted small">{{ $r->status->status_name ?? '-' }}</div>
                </div>
                <span class="text-muted small">{{ $r->created_at ? $r->created_at->diffForHumans() : '' }}</span>
              </a>
              @endforeach
            @else
              <div class="dash-empty">{{ __('No reservations yet.') }}</div>
            @endif
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 m-b-20">
        <div class="dash-card">
          <div class="dash-card-header d-flex justify-content-between align-items-center">
            <span>{{ __('Recent Messages') }}</span>
            <a href="{{ route('Messages.index') }}" class="btn btn-sm btn-default">{{ __('View all') }}</a>
          </div>
          <div class="dash-card-body p-0 dash-list-wrap">
            @if(isset($recentMessages) && $recentMessages->isNotEmpty())
              @foreach($recentMessages as $msg)
              <div class="dash-list-item">
                <div class="flex-grow-1">
                  <strong>{{ $msg->name ?? __('Guest') }}</strong>
                  <div class="text-muted small">{{ Str::limit($msg->Subject ?? $msg->Message ?? '-', 40) }}</div>
                </div>
                <span class="text-muted small">{{ $msg->created_at ? $msg->created_at->diffForHumans() : '' }}</span>
              </div>
              @endforeach
            @else
              <div class="dash-empty">{{ __('No messages yet.') }}</div>
            @endif
          </div>
        </div>
      </div>
    </div>

    @if(isset($recentActivity) && $recentActivity->isNotEmpty())
    <div class="row">
      <div class="col-12 m-b-20">
        <div class="dash-card">
          <div class="dash-card-header">{{ __('Recent Activity') }}</div>
          <div class="dash-card-body p-0 dash-list-wrap">
            @foreach($recentActivity as $log)
            <div class="dash-list-item">
              <div class="flex-grow-1">
                <strong>{{ ucfirst($log->action) }}</strong> {{ $log->subject_type }}
                @if($log->description)
                <span class="text-muted">— {{ Str::limit($log->description, 40) }}</span>
                @endif
              </div>
              <span class="text-muted small">{{ $log->created_at ? $log->created_at->diffForHumans() : '' }}</span>
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
    @endif
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function() {
  var ChartJS = window.Chart;
  if (!ChartJS) return;

  var activity = @json($chartActivity ?? []);
  if (activity.length) {
    new ChartJS(document.getElementById('chartActivity').getContext('2d'), {
      type: 'bar',
      data: {
        labels: activity.map(function(d) { return d.label; }),
        datasets: [
          { label: '{{ __("Speakers") }}', data: activity.map(function(d) { return d.speakers; }), backgroundColor: 'rgba(16, 185, 129, 0.8)', borderColor: '#059669', borderWidth: 1 },
          { label: '{{ __("Packages") }}', data: activity.map(function(d) { return d.packages; }), backgroundColor: 'rgba(14, 165, 233, 0.8)', borderColor: '#0284c7', borderWidth: 1 }
        ]
      },
      options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
    });
  }

  var dist = @json($chartContentDistribution ?? []);
  if (dist.length) {
    new ChartJS(document.getElementById('chartDistribution').getContext('2d'), {
      type: 'doughnut',
      data: {
        labels: dist.map(function(d) { return d.name; }),
        datasets: [{ data: dist.map(function(d) { return d.value; }), backgroundColor: dist.map(function(d) { return d.color; }), borderWidth: 0 }]
      },
      options: { responsive: true, maintainAspectRatio: false }
    });
  }

  var users = @json($chartUsers ?? []);
  if (users.length) {
    new ChartJS(document.getElementById('chartUsers').getContext('2d'), {
      type: 'line',
      data: {
        labels: users.map(function(d) { return d.label; }),
        datasets: [{ label: '{{ __("Users") }}', data: users.map(function(d) { return d.count; }), borderColor: '#4f46e5', backgroundColor: 'rgba(79, 70, 229, 0.1)', fill: true, tension: 0.3 }]
      },
      options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
    });
  }

  var msgs = @json($chartMessages ?? []);
  if (msgs.length) {
    new ChartJS(document.getElementById('chartMessages').getContext('2d'), {
      type: 'line',
      data: {
        labels: msgs.map(function(d) { return d.label; }),
        datasets: [{ label: '{{ __("Messages") }}', data: msgs.map(function(d) { return d.count; }), borderColor: '#dc2626', backgroundColor: 'rgba(220, 38, 38, 0.1)', fill: true, tension: 0.3 }]
      },
      options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
    });
  }

  var byCat = @json($packagesByCategory ?? []);
  if (byCat.length) {
    new ChartJS(document.getElementById('chartByCategory').getContext('2d'), {
      type: 'bar',
      data: {
        labels: byCat.map(function(d) { return (d.name || '').substring(0, 12); }),
        datasets: [{ label: '{{ __("Packages") }}', data: byCat.map(function(d) { return d.count; }), backgroundColor: 'rgba(139, 92, 246, 0.7)', borderColor: '#7c3aed', borderWidth: 1 }]
      },
      options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, scales: { x: { beginAtZero: true } } }
    });
  }
})();
</script>
@endsection
