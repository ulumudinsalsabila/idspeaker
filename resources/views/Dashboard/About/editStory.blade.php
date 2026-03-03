@extends('Dashboard.main')

@section('Dashboard')
<div class="content">
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard') }}</a></li>
          <li class="breadcrumb-item"><a href="{{ route('About.edit') }}">{{ __('About Us') }}</a></li>
          <li class="breadcrumb-item active">{{ __('Edit story') }}</li>
        </ol>
      </div>
    </div>
  </div>
  <div class="container-fluid bg-white px-4 pb-4">
    <div class="card card-transparent">
      <div class="card-body">
        <form action="{{ route('About.updateStory', $item->id) }}" method="POST">
          @csrf
          @method('PUT')
          <div class="form-group">
            <label>{{ __('Year') }}</label>
            <input type="text" name="year" class="form-control" value="{{ old('year', $item->year) }}">
          </div>
          <div class="form-group">
            <label>{{ __('Title') }}</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $item->title) }}">
          </div>
          <div class="form-group">
            <label>{{ __('Description') }}</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description', $item->description) }}</textarea>
          </div>
          <button type="submit" class="btn btn-success">{{ __('Update') }}</button>
          <a href="{{ route('About.edit') }}" class="btn btn-default">{{ __('Cancel') }}</a>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
