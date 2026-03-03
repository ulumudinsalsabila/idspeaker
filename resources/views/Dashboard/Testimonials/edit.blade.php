@extends('Dashboard.main')

@section('Dashboard')
<div class="content">
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard') }}</a></li>
          <li class="breadcrumb-item"><a href="{{ route('Testimonials.index') }}">{{ __('Testimonials') }}</a></li>
          <li class="breadcrumb-item active">{{ __('Edit Testimonial') }}</li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fas fa-quote-right"></i> {{ __('Edit Testimonial') }}: {{ $Testimonial->name }}</h3>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid bg-white px-4 pb-4">
    <div class="card card-transparent">
      <div class="card-body">
        @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
        @endif
        <form action="{{ route('Testimonials.update', $Testimonial->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <div class="form-group">
            <label>{{ __('Name') }} <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $Testimonial->name) }}" required>
          </div>
          <div class="form-group">
            <label>{{ __('Role') }}</label>
            <input type="text" name="role" class="form-control" value="{{ old('role', $Testimonial->role) }}">
          </div>
          <div class="form-group">
            <label>{{ __('Photo') }}</label>
            @if($Testimonial->image)
            <div class="mb-2">
              <img src="{{ asset($Testimonial->image) }}" alt="" class="img-thumbnail" style="max-height:100px" onerror="this.style.display='none'">
              <span class="text-muted small d-block">{{ __('Current photo. Upload a new file to replace.') }}</span>
            </div>
            @endif
            <input type="file" name="photo" class="form-control-file" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
            <small class="form-text text-muted">{{ __('Optional. JPG, PNG, GIF or WebP, max 2 MB.') }}</small>
            @error('photo') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
          </div>
          <div class="form-group">
            <label>{{ __('Quote') }} <span class="text-danger">*</span></label>
            <textarea name="quote" class="form-control" rows="4" required>{{ old('quote', $Testimonial->quote) }}</textarea>
          </div>
          <button type="submit" class="btn btn-success">{{ __('Update') }}</button>
          <a href="{{ route('Testimonials.index') }}" class="btn btn-default">{{ __('Cancel') }}</a>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
