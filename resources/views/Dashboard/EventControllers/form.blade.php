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

    <form action="{{ $isEdit ? route('EventControllers.update.post', $event->slug) : route('EventControllers.store') }}" method="POST" enctype="multipart/form-data" id="package-form">
      @csrf

      <div class="card card-transparent">
        <div class="card-header">
          <ul class="nav nav-tabs nav-tabs-simple card-header-tabs" role="tablist">
            <li class="nav-item">
              <a class="nav-link active" data-toggle="tab" href="#tab-general" role="tab">{{ __('General') }}</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" data-toggle="tab" href="#tab-detail-items" role="tab">{{ __('Detail Items') }}</a>
            </li>
          </ul>
        </div>
        <div class="card-body tab-content">
          <div class="tab-pane fade show active" id="tab-general" role="tabpanel">
      <div class="card card-transparent card-header-transparent">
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
                <label for="summernote">{{ __('Full Description') }} <span class="text-danger">*</span></label>
                <div class="summernote-wrapper">
                  <textarea class="form-control @error('description') is-invalid @enderror" id="summernote" name="description"
                    placeholder="{{ __('Describe what this package includes: topics, duration, who it is for, and what participants will get.') }}">{{ old('description', $event->description ?? '') }}</textarea>
                </div>
                @error('description') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                <small class="text-muted">{{ __('You can use bold, lists, and links. Content is stored as rich text.') }}</small>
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

      <div class="card card-transparent card-header-transparent">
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
          </div>
          <!-- Tab Detail Items -->
          <div class="tab-pane fade" id="tab-detail-items" role="tabpanel">
            <div class="card card-transparent card-header-transparent">
              <div class="card-header">
                <h5 class="card-title">{{ __('Detail Items') }}</h5>
                <p class="text-muted small mb-0">{{ __('Optional. Add a list of items (e.g. agenda points, inclusions). Each item has a name and description.') }}</p>
              </div>
              <div class="card-body">
                <div id="detail-items-container">
                  @php
                    $detailItems = old('detail_items', $event && $event->detailItems ? $event->detailItems->map(fn($i) => ['item_name' => $i->item_name, 'description' => $i->description])->toArray() : []);
                    if (empty($detailItems)) $detailItems = [['item_name' => '', 'description' => '']];
                  @endphp
                  @foreach($detailItems as $idx => $item)
                  <div class="detail-item-row card card-default m-b-2" data-index="{{ $idx }}">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="small">{{ __('Item name') }}</label>
                            <input type="text" class="form-control form-control-sm" name="detail_items[{{ $idx }}][item_name]" placeholder="{{ __('e.g. Session 1: Introduction') }}" value="{{ $item['item_name'] ?? '' }}">
                          </div>
                        </div>
                        <div class="col-md-7">
                          <div class="form-group">
                            <label class="small">{{ __('Description') }}</label>
                            <textarea class="form-control form-control-sm" name="detail_items[{{ $idx }}][description]" rows="2" placeholder="{{ __('Short description for this item') }}">{{ $item['description'] ?? '' }}</textarea>
                          </div>
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                          <button type="button" class="btn btn-danger btn-sm btn-remove-detail-item" title="{{ __('Remove') }}"><i class="fa fa-trash"></i></button>
                        </div>
                      </div>
                    </div>
                  </div>
                  @endforeach
                </div>
                <button type="button" class="btn btn-secondary btn-sm" id="btn-add-detail-item"><i class="fa fa-plus"></i> {{ __('Add item') }}</button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <script type="text/template" id="detail-item-row-tpl">
        <div class="detail-item-row card card-default m-b-2" data-index="__INDEX__">
          <div class="card-body">
            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label class="small">{{ __('Item name') }}</label>
                  <input type="text" class="form-control form-control-sm" name="detail_items[__INDEX__][item_name]" placeholder="{{ __('e.g. Session 1: Introduction') }}" value="">
                </div>
              </div>
              <div class="col-md-7">
                <div class="form-group">
                  <label class="small">{{ __('Description') }}</label>
                  <textarea class="form-control form-control-sm" name="detail_items[__INDEX__][description]" rows="2" placeholder="{{ __('Short description for this item') }}"></textarea>
                </div>
              </div>
              <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-danger btn-sm btn-remove-detail-item" title="{{ __('Remove') }}"><i class="fa fa-trash"></i></button>
              </div>
            </div>
          </div>
        </div>
      </script>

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
      this.setSelectionRange(start + (this.value.length - len), start + (this.value.length - len));
    });
    // On submit: send only digits so nominal never gets extra "00" (e.g. "5.000.000" or "5000000.00" -> "5000000")
    var form = document.getElementById('package-form');
    if (form) {
      form.addEventListener('submit', function() {
        var p = document.getElementById('price');
        if (p && p.value) p.value = (p.value || '').replace(/\D/g, '');
      });
    }
  }

  function initDetailItems() {
    var container = document.getElementById('detail-items-container');
    var tpl = document.getElementById('detail-item-row-tpl');
    var addBtn = document.getElementById('btn-add-detail-item');
    if (!container || !tpl || !addBtn) return;

    function getNextIndex() {
      var rows = container.querySelectorAll('.detail-item-row');
      var max = -1;
      rows.forEach(function(r) {
        var idx = parseInt(r.getAttribute('data-index'), 10);
        if (!isNaN(idx) && idx > max) max = idx;
      });
      return max + 1;
    }

    function addRow() {
      var idx = getNextIndex();
      var html = tpl.innerHTML.replace(/__INDEX__/g, idx);
      container.insertAdjacentHTML('beforeend', html);
    }

    container.addEventListener('click', function(e) {
      var btn = e.target.closest('.btn-remove-detail-item');
      if (btn) {
        e.preventDefault();
        var row = btn.closest('.detail-item-row');
        if (row) row.remove();
      }
    });

    addBtn.addEventListener('click', function(e) {
      e.preventDefault();
      addRow();
    });
  }

  function run() {
    initPriceFormat();
    initDetailItems();
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run);
  else run();
})();
</script>
@endsection
