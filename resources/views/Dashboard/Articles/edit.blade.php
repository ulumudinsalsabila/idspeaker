@extends('Dashboard.main')

@section('Dashboard')
<div class="content">
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard') }}</a></li>
          <li class="breadcrumb-item"><a href="{{ route('Articles.index') }}">{{ __('Articles') }}</a></li>
          <li class="breadcrumb-item active">{{ __('Edit Article') }}</li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fas fa-newspaper"></i> {{ __('Edit Article') }}: {{ Str::limit($Article->title, 40) }}</h3>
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
        <form action="{{ route('Articles.update', $Article->id) }}" method="POST">
          @csrf
          @method('PUT')
          <div class="form-group">
            <label>{{ __('Title') }} <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $Article->title) }}" required>
          </div>
          <div class="form-group">
            <label>{{ __('Excerpt') }}</label>
            <textarea name="excerpt" class="form-control" rows="2">{{ old('excerpt', $Article->excerpt) }}</textarea>
          </div>
          <div class="form-group">
            <label>{{ __('Body') }}</label>
            <textarea name="body" class="form-control" rows="10">{{ old('body', $Article->body) }}</textarea>
          </div>
          <div class="row">
            <div class="col-md-6 form-group">
              <label>{{ __('Image path') }}</label>
              <input type="text" name="image" class="form-control" value="{{ old('image', $Article->image) }}">
              @if($Article->image)
              <div class="mt-2">
                <img src="{{ asset($Article->image) }}" alt="" class="img-thumbnail" style="max-height:80px" onerror="this.style.display='none'">
              </div>
              @endif
            </div>
            <div class="col-md-6 form-group">
              <label>{{ __('Author') }}</label>
              <select name="author_id" class="form-control">
                <option value="">{{ __('— Select —') }}</option>
                @foreach($Users as $u)
                <option value="{{ $u->user_id }}" {{ old('author_id', $Article->author_id) == $u->user_id ? 'selected' : '' }}>{{ $u->fullname ?? $u->user_name }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 form-group">
              <label>{{ __('Publish date') }}</label>
              <input type="datetime-local" name="published_at" class="form-control" value="{{ old('published_at', $Article->published_at ? $Article->published_at->format('Y-m-d\TH:i') : '') }}">
            </div>
          </div>
          <div class="form-group">
            <label>{{ __('Meta description') }}</label>
            <input type="text" name="meta_description" class="form-control" value="{{ old('meta_description', $Article->meta_description) }}" maxlength="255">
          </div>
          <div class="form-group">
            <label>{{ __('Meta keywords') }}</label>
            <input type="text" name="meta_keywords" class="form-control" value="{{ old('meta_keywords', $Article->meta_keywords) }}" maxlength="255">
          </div>
          <button type="submit" class="btn btn-success">{{ __('Update') }}</button>
          <a href="{{ route('Articles.index') }}" class="btn btn-default">{{ __('Cancel') }}</a>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
