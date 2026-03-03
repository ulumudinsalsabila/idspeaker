@extends('Dashboard.main')

@section('Dashboard')
@if ($message = Session::get('success'))
<div class="pgn-wrapper" data-position="top-right">
  <div class="alert alert-success">
    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    <span>{{ $message }}</span>
  </div>
</div>
@endif

<div class="content">
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard') }}</a></li>
          <li class="breadcrumb-item active">{{ __('About Us') }}</li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
                <h3><i class="fas fa-info-circle"></i> {{ __('Manage About Us Page') }}</h3>
                <a href="{{ url('/about-us') }}" target="_blank" class="btn btn-default">{{ __('View page') }} <i class="fa fa-external-link"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid bg-white px-4 pb-4">
    {{-- Main content --}}
    <div class="card card-transparent m-b-20">
      <div class="card-header"><h5>{{ __('Main content') }}</h5></div>
      <div class="card-body">
        <form action="{{ route('About.updateMain') }}" method="POST">
          @csrf
          @method('PUT')
          <div class="row">
            <div class="col-md-12 form-group">
              <label>{{ __('Breadcrumb title') }}</label>
              <input type="text" name="breadcrumb_title" class="form-control" value="{{ old('breadcrumb_title', $main->breadcrumb_title) }}">
            </div>
            <div class="col-md-12 form-group">
              <label>{{ __('Section title') }}</label>
              <input type="text" name="section_title" class="form-control" value="{{ old('section_title', $main->section_title) }}">
            </div>
            <div class="col-md-12 form-group">
              <label>{{ __('Section content') }}</label>
              <textarea name="section_content" class="form-control" rows="5">{{ old('section_content', $main->section_content) }}</textarea>
            </div>
            <div class="col-md-12 form-group">
              <label>{{ __('Story section title') }}</label>
              <input type="text" name="story_title" class="form-control" value="{{ old('story_title', $main->story_title) }}">
            </div>
            <div class="col-md-12 form-group">
              <label>{{ __('Story section subtitle') }}</label>
              <textarea name="story_subtitle" class="form-control" rows="2">{{ old('story_subtitle', $main->story_subtitle) }}</textarea>
            </div>
            <div class="col-md-12 form-group">
              <label>{{ __('Testimonial section title') }}</label>
              <input type="text" name="testimonial_title" class="form-control" value="{{ old('testimonial_title', $main->testimonial_title) }}">
            </div>
            <div class="col-md-12 form-group">
              <label>{{ __('Testimonial section subtitle') }}</label>
              <textarea name="testimonial_subtitle" class="form-control" rows="2">{{ old('testimonial_subtitle', $main->testimonial_subtitle) }}</textarea>
            </div>
            <div class="col-md-12">
              <button type="submit" class="btn btn-success">{{ __('Save main content') }}</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    {{-- Story timeline --}}
    <div class="card card-transparent m-b-20">
      <div class="card-header"><h5>{{ __('Story / Timeline items') }}</h5></div>
      <div class="card-body">
        <table class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>{{ __('Year') }}</th>
              <th>{{ __('Title') }}</th>
              <th>{{ __('Description') }}</th>
              <th style="width:120px">{{ __('Action') }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse($stories as $s)
            <tr>
              <td>{{ $s->year }}</td>
              <td>{{ Str::limit($s->title, 40) }}</td>
              <td>{{ Str::limit($s->description, 60) }}</td>
              <td>
                <a href="{{ route('About.editStory', $s->id) }}" class="btn btn-sm btn-primary">{{ __('Edit') }}</a>
                <form action="{{ route('About.destroyStory', $s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('Delete this item?') }}');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-danger">{{ __('Delete') }}</button>
                </form>
              </td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-muted">{{ __('No story items yet.') }}</td></tr>
            @endforelse
          </tbody>
        </table>
        <form action="{{ route('About.storeStory') }}" method="POST" class="form-inline m-t-15">
          @csrf
          <input type="text" name="year" class="form-control m-r-10" placeholder="{{ __('Year') }}" style="width:80px">
          <input type="text" name="title" class="form-control m-r-10" placeholder="{{ __('Title') }}" style="min-width:180px">
          <input type="text" name="description" class="form-control m-r-10" placeholder="{{ __('Description') }}" style="min-width:220px">
          <button type="submit" class="btn btn-success">{{ __('Add story') }}</button>
        </form>
      </div>
    </div>

    {{-- Testimonials: kelola via menu Testimonials --}}
    <div class="card card-transparent m-b-20">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('Testimonials') }}</h5>
        <a href="{{ route('Testimonials.index') }}" class="btn btn-sm btn-primary">{{ __('Manage Testimonials') }}</a>
      </div>
      <div class="card-body">
        <p class="text-muted mb-0">{{ __('Testimonials displayed on the About Us page are managed in the Testimonials menu.') }}</p>
      </div>
    </div>
  </div>
</div>
@endsection
