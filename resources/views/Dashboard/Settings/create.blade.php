@extends('Dashboard.main')

@section('Dashboard')
<div class="content">
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard') }}</a></li>
          <li class="breadcrumb-item"><a href="{{ route('Settings.index') }}">{{ __('Options') }}</a></li>
          <li class="breadcrumb-item active">{{ __('Add Option') }}</li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fas fa-plus"></i> {{ __('Add Option') }}</h3>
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
        <p class="hint-text mb-4">{{ __('Use option(\'key\') in views to get the value. Key must be unique. For image options (e.g. key ending with "Image"), you can upload a file—value will be the image URL.') }}</p>
        <form action="{{ route('Settings.store') }}" method="POST" role="form" enctype="multipart/form-data">
          @csrf
          <div class="form-group">
            <label for="key">{{ __('Key') }} <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('key') is-invalid @enderror" id="key" name="key" value="{{ old('key') }}" required placeholder="e.g. HeroImage, WhatsApp">
            @error('key')
              <span class="invalid-feedback">{{ $message }}</span>
            @enderror
          </div>
          <div class="form-group">
            <label>{{ __('Or upload image') }}</label>
            <input type="file" class="form-control-file" name="image_upload" accept="image/*">
            <small class="form-text text-muted">{{ __('If you upload an image, the value will be set to the uploaded file path (e.g. for image-type keys).') }}</small>
          </div>
          <div class="form-group">
            <label for="value">{{ __('Value') }} <span class="text-danger">*</span></label>
            <textarea class="form-control @error('value') is-invalid @enderror" id="value" name="value" rows="4" placeholder="URL, text, or JSON. Leave empty if uploading image above.">{{ old('value') }}</textarea>
            @error('value')
              <span class="invalid-feedback">{{ $message }}</span>
            @enderror
          </div>
          <div class="form-group">
            <button type="submit" class="btn btn-success btn-tag-rounded">{{ __('Create') }}</button>
            <a href="{{ route('Settings.index') }}" class="btn btn-default btn-tag-rounded">{{ __('Cancel') }}</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
