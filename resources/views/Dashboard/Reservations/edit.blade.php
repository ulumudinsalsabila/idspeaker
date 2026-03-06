@extends('Dashboard.main')

@section('Dashboard')
<!-- START PAGE CONTENT -->
<div class="content">
  <!-- START PAGE COVER -->
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class=" container-fluid  container-fixed-lg">
      <div class="inner">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard') }}</a></li>
          <li class="breadcrumb-item"><a href="{{ route('Reservations.index') }}">{{ __('Reservations') }}</a></li>
          <li class="breadcrumb-item active">{{ __('Edit Reservation') }}</li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="pg-folder"></i> {{ __('Edit') }} {{ $Reservation->event_name }}</h3>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class=" container-fluid container-fixed-lg">
    <div class="row">
      <div class="col-lg-12">
        <div class="card card-default">
          <div class="card-header ">
            <div class="card-title">{{ __('Ubah Status & Info Reservasi') }}</div>
          </div>
          @if ($errors->any())
          <div class="pgn-wrapper top-inline" data-position="top">
            <div class="pgn push-on-sidebar-open pgn-bar">
              <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">×</span><span class="sr-only">{{ __('Close') }}</span></button>
                @foreach ($errors->all() as $error) {{ $error }} @endforeach
              </div>
            </div>
          </div>
          @endif
          <div class="card-body">
            <form action="{{ route('Reservations.update', $Reservation->slug) }}" method="POST" role="form">
              @csrf
              @method('PATCH')
              <div class="form-group form-group-default required">
                <label class="fade" for="event_name">{{ __('Reservation Name') }}</label>
                <input type="text" class="form-control @error('event_name') is-invalid @enderror" required placeholder="Nama acara" name="event_name" value="{{ old('event_name', $Reservation->event_name) }}">
                @error('event_name')<div class="alert alert-danger">{{ $message }}</div>@enderror
              </div>
              <div class="form-group form-group-default">
                <label class="fade" for="description">{{ __('Description') }}</label>
                <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="3" placeholder="Deskripsi acara">{{ old('description', $Reservation->description) }}</textarea>
                @error('description')<div class="alert alert-danger">{{ $message }}</div>@enderror
              </div>
              <div class="form-group form-group-default form-group-default-select2 required">
                <label class="fade" for="event_category_id">{{ __('Category') }}</label>
                <select class="full-width" data-placeholder="Pilih kategori" data-init-plugin="select2" name="event_category_id">
                  @foreach ($eventCategories as $eventCategory)
                    <option value="{{ $eventCategory->event_category_id }}" {{ (old('event_category_id', $Reservation->event_category_id) == $eventCategory->event_category_id) ? 'selected' : '' }}>
                      {{ $eventCategory->event_category_name }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="form-group form-group-default form-group-default-select2 required">
                <label class="fade" for="status_id">{{ __('Status') }}</label>
                <select class="full-width" data-placeholder="Pilih status" data-init-plugin="select2" name="status_id">
                  @foreach ($status as $s)
                    <option value="{{ $s->status_id }}" {{ (old('status_id', $Reservation->status_id) == $s->status_id) ? 'selected' : '' }}>
                      {{ $s->status_name }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="mt-3 pt-3 border-top">
                <button class="btn btn-success btn-cons btn-animated from-left fa fa-save" type="submit">
                  <span>{{ __('Save') }}</span>
                </button>
                <a href="{{ route('Reservations.index') }}" class="btn btn-default btn-cons">{{ __('Cancel') }}</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
