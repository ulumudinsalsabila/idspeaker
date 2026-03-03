@extends('Dashboard.main')

@section('Dashboard')
@php
  $displayValue = is_string($Option->value) ? $Option->value : json_encode($Option->value);
  $isImageOption = \Illuminate\Support\Str::endsWith($Option->key, 'Image') || in_array($Option->key, ['logo', 'SiteLogoWhite', 'Favicon', 'coverSettings', 'coversettings', 'coveruser', 'covernew', 'covermessage', 'coveradvertisement', 'coverinstagram'], true);
  $currentImageUrl = $isImageOption && is_string($Option->value) && (\Illuminate\Support\Str::startsWith($Option->value, 'http') || \Illuminate\Support\Str::startsWith($Option->value, 'uploads/') || \Illuminate\Support\Str::startsWith($Option->value, 'assets/') || \Illuminate\Support\Str::startsWith($Option->value, 'images/')) ? asset($Option->value) : null;
@endphp
<div class="content">
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard') }}</a></li>
          <li class="breadcrumb-item"><a href="{{ route('Settings.index') }}">{{ __('Options') }}</a></li>
          <li class="breadcrumb-item active">{{ __('Edit') }} {{ $Option->key }}</li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fas fa-edit"></i> {{ __('Edit Option') }}: {{ $Option->key }}</h3>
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
        <p class="hint-text mb-4">{{ __('Use option(\'key\') in views to get the value. For image options, upload a file or paste URL/path.') }}</p>
        <form action="{{ route('Settings.update', $Option->id) }}" method="POST" role="form" enctype="multipart/form-data">
          @csrf
          @method('PATCH')
          <div class="form-group">
            <label for="key">{{ __('Key') }} <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('key') is-invalid @enderror" id="key" name="key" value="{{ old('key', $Option->key) }}" required>
            @error('key')
              <span class="invalid-feedback">{{ $message }}</span>
            @enderror
          </div>
          @if($isImageOption)
          <div class="form-group">
            <label>{{ __('Upload image') }}</label>
            <input type="file" class="form-control-file" name="image_upload" accept="image/*">
            <small class="form-text text-muted">{{ __('Leave empty to keep current value. Uploaded file will replace the value with its URL path.') }}</small>
            @if($currentImageUrl)
            <div class="mt-2">
              <span class="d-block small text-muted mb-1">{{ __('Current image') }}:</span>
              <img src="{{ $currentImageUrl }}" alt="" class="img-thumbnail" style="max-height: 120px;" onerror="this.style.display='none'">
            </div>
            @endif
          </div>
          @endif
          <div class="form-group">
            <label for="value">{{ __('Value') }} <span class="text-danger">*</span></label>
            <textarea class="form-control @error('value') is-invalid @enderror" id="value" name="value" rows="4" required>{{ old('value', $displayValue) }}</textarea>
            <small class="form-text text-muted">@if($isImageOption){{ __('URL or path of image. Filled automatically if you upload a file above.') }}@else{{ __('Text, URL, or JSON.') }}@endif</small>
            @error('value')
              <span class="invalid-feedback">{{ $message }}</span>
            @enderror
          </div>
          <div class="form-group">
            <button type="submit" class="btn btn-success btn-tag-rounded">{{ __('Update') }}</button>
            <a href="{{ route('Settings.index') }}" class="btn btn-default btn-tag-rounded">{{ __('Cancel') }}</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
