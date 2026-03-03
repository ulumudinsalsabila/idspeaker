@extends('Dashboard.main')

@section('Dashboard')
<div class="content">
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard') }}</a></li>
          <li class="breadcrumb-item"><a href="{{ route('About.edit') }}">{{ __('About Us') }}</a></li>
          <li class="breadcrumb-item active">{{ __('Edit testimonial') }}</li>
        </ol>
      </div>
    </div>
  </div>
  <div class="container-fluid bg-white px-4 pb-4">
    <div class="card card-transparent">
      <div class="card-body">
        <form action="{{ route('About.updateTestimonial', $item->id) }}" method="POST">
          @csrf
          @method('PUT')
          <div class="form-group">
            <label>{{ __('Name') }}</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $item->name) }}">
          </div>
          <div class="form-group">
            <label>{{ __('Role') }}</label>
            <input type="text" name="role" class="form-control" value="{{ old('role', $item->role) }}">
          </div>
          <div class="form-group">
            <label>{{ __('Image path') }}</label>
            <input type="text" name="image" class="form-control" value="{{ old('image', $item->image) }}" placeholder="assets/images/testimonial/photo.jpg">
            @if($item->image)
            <img src="{{ asset($item->image) }}" alt="" class="img-thumbnail mt-2" style="max-height:80px" onerror="this.style.display='none'">
            @endif
          </div>
          <div class="form-group">
            <label>{{ __('Quote') }}</label>
            <textarea name="quote" class="form-control" rows="4">{{ old('quote', $item->quote) }}</textarea>
          </div>
          <button type="submit" class="btn btn-success">{{ __('Update') }}</button>
          <a href="{{ route('About.edit') }}" class="btn btn-default">{{ __('Cancel') }}</a>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
