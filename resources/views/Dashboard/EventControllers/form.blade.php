@extends('Dashboard.main')

@section('Dashboard')
@php
  $isEdit = isset($Event) && $Event;
  $event = $Event ?? null;
@endphp
<!-- START PAGE CONTENT -->
<div class="content">
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard') }}</a></li>
          <li class="breadcrumb-item"><a href="{{ route('EventControllers.index') }}">{{ __('Package Program') }}</a></li>
          <li class="breadcrumb-item active">{{ $isEdit ? __('Edit Package') : __('Create Package') }}</li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="far fa-calendar-alt"></i> {{ $isEdit ? __('Edit Package') . ': ' . $event->event_name : __('Create Package Program') }}</h3>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid container-fixed-lg bg-white">
    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
      <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span></button>
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif

    <form action="{{ $isEdit ? route('EventControllers.update', $event->slug) : route('EventControllers.store') }}" method="POST" enctype="multipart/form-data" id="package-form">
      @csrf
      @if($isEdit) @method('PATCH') @endif

      <div class="card card-transparent">
        <div class="card-header">
          <h5 class="card-title">{{ __('Basic Information') }}</h5>
          <p class="text-muted small mb-0">{{ __('Name, category, and description of your package program.') }}</p>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-8">
              <div class="form-group">
                <label for="event_name">{{ __('Package Name') }} <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('event_name') is-invalid @enderror" id="event_name" name="event_name" required
                  placeholder="{{ __('e.g. Leadership Workshop 2025, Digital Marketing Masterclass') }}"
                  value="{{ old('event_name', $event->event_name ?? '') }}">
                @error('event_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="form-group">
                <label for="event_category_id">{{ __('Category') }} <span class="text-danger">*</span></label>
                <select class="form-control @error('event_category_id') is-invalid @enderror" id="event_category_id" name="event_category_id" required>
                  <option value="">{{ __('Choose category') }}</option>
                  @foreach($categories as $cat)
                    <option value="{{ $cat->event_category_id }}" {{ old('event_category_id', $event->event_category_id ?? '') == $cat->event_category_id ? 'selected' : '' }}>
                      {{ $cat->event_category_name }}
                    </option>
                  @endforeach
                </select>
                @error('event_category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="form-group">
                <label for="short_description">{{ __('Short Description / Tagline') }}</label>
                <input type="text" class="form-control @error('short_description') is-invalid @enderror" id="short_description" name="short_description" maxlength="500"
                  placeholder="{{ __('One sentence summary for cards and listings (e.g. 2-day leadership bootcamp with top speakers)') }}"
                  value="{{ old('short_description', $event->short_description ?? '') }}">
                @error('short_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">{{ __('Optional. Shown in search results and package cards.') }}</small>
              </div>
              <div class="form-group">
                <label for="description">{{ __('Full Description') }} <span class="text-danger">*</span></label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" required
                  placeholder="{{ __('Describe what this package includes: topics, duration, who it is for, and what participants will get.') }}">{{ old('description', $event->description ?? '') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card card-transparent">
        <div class="card-header">
          <h5 class="card-title">{{ __('Duration & Location') }}</h5>
          <p class="text-muted small mb-0">{{ __('Helps clients quickly see how long the package runs and whether it is online or in-person.') }}</p>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label for="location_type">{{ __('Location Type') }}</label>
                <select class="form-control @error('location_type') is-invalid @enderror" id="location_type" name="location_type">
                  <option value="">{{ __('Select...') }}</option>
                  <option value="online" {{ old('location_type', $event->location_type ?? '') == 'online' ? 'selected' : '' }}>{{ __('Online') }}</option>
                  <option value="offline" {{ old('location_type', $event->location_type ?? '') == 'offline' ? 'selected' : '' }}>{{ __('Offline / In-person') }}</option>
                  <option value="hybrid" {{ old('location_type', $event->location_type ?? '') == 'hybrid' ? 'selected' : '' }}>{{ __('Hybrid') }}</option>
                </select>
                @error('location_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label for="duration_days">{{ __('Duration (days)') }}</label>
                <input type="number" class="form-control @error('duration_days') is-invalid @enderror" id="duration_days" name="duration_days" min="0" max="365" step="1"
                  placeholder="{{ __('e.g. 2') }}"
                  value="{{ old('duration_days', $event->duration_days ?? '') }}">
                @error('duration_days') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">{{ __('Optional. Number of days.') }}</small>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label for="duration_sessions">{{ __('Number of sessions') }}</label>
                <input type="number" class="form-control @error('duration_sessions') is-invalid @enderror" id="duration_sessions" name="duration_sessions" min="0" max="99" step="1"
                  placeholder="{{ __('e.g. 3') }}"
                  value="{{ old('duration_sessions', $event->duration_sessions ?? '') }}">
                @error('duration_sessions') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted">{{ __('Optional. Total sessions.') }}</small>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card card-transparent">
        <div class="card-header">
          <h5 class="card-title">{{ __('Price') }}</h5>
          <p class="text-muted small mb-0">{{ __('Package price in IDR. Enter numbers only or with formatting.') }}</p>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="price">{{ __('Price (IDR)') }} <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('price') is-invalid @enderror" id="price" name="price" required
                  placeholder="{{ __('e.g. 5.000.000 or 5000000') }}"
                  value="{{ old('price', $event && $event->price ? number_format((int) preg_replace('/\D/', '', $event->price), 0, ',', '.') : '') }}">
                @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card card-transparent">
        <div class="card-header">
          <h5 class="card-title">{{ __('Cover Image (Poster)') }}</h5>
          <p class="text-muted small mb-0">{{ __('Optional. Image that represents your package (e.g. for listing and sharing).') }}</p>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              @if($isEdit && $event->event_poster)
              <div class="mb-3">
                <p class="small text-muted">{{ __('Current poster') }}:</p>
                <img src="{{ asset($event->event_poster) }}" alt="" class="img-thumbnail" style="max-height: 120px;" onerror="this.style.display='none'">
              </div>
              @endif
              <div class="form-group">
                <label for="event_poster">{{ $isEdit ? __('Replace poster (optional)') : __('Upload poster (optional)') }}</label>
                <input type="file" class="form-control-file" id="event_poster" name="event_poster" accept="image/jpeg,image/png,image/jpg">
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card card-transparent">
        <div class="card-body">
          <button type="submit" class="btn btn-success btn-cons">
            <i class="fa fa-save"></i> {{ $isEdit ? __('Update Package') : __('Create Package') }}
          </button>
          <a href="{{ route('EventControllers.index') }}" class="btn btn-default btn-cons">{{ __('Cancel') }}</a>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
(function() {
  function initPriceFormat() {
    var el = document.getElementById('price');
    if (!el) return;
    function format(v) {
      var n = (v || '').replace(/\D/g, '');
      if (n.length === 0) return '';
      return n.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
    el.addEventListener('input', function() {
      var start = this.selectionStart, prev = this.value, len = prev.length;
      this.value = format(this.value);
      var newLen = this.value.length;
      this.setSelectionRange(start + (this.value.length - len), start + (this.value.length - len));
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initPriceFormat);
  else initPriceFormat();
})();
</script>
@endsection
