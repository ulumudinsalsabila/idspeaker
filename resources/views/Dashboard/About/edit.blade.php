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
                <a href="{{ url('/about-us') }}" target="_blank" class="btn btn-default">{{ __('View page') }} <i
                    class="fa fa-external-link"></i></a>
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
      <div class="card-header">
        <h5>{{ __('Main content') }}</h5>
      </div>

      <div class="card-body">
        <form action="{{ route('About.updateMain') }}" method="POST">
          @csrf
          @method('PUT')

          <!-- Tabs -->
          <ul class="nav nav-tabs">
            <li class="nav-item">
              <a class="nav-link active" data-toggle="tab" href="#id">Indonesia</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" data-toggle="tab" href="#en">English</a>
            </li>
          </ul>

          <div class="tab-content mt-3">

            @foreach(['id','en'] as $lang)
            @php
              $trans = $main->translations->where('locale', $lang)->first();
            @endphp

            <div class="tab-pane fade {{ $lang == 'id' ? 'show active' : '' }}" id="{{ $lang }}">

              <div class="form-group">
                <label>Breadcrumb Title ({{ $lang }})</label>
                <input type="text" name="breadcrumb_title_{{ $lang }}" class="form-control"
                  value="{{ old('breadcrumb_title_'.$lang, $trans->breadcrumb_title ?? '') }}">
              </div>

              <div class="form-group">
                <label>Section Title ({{ $lang }})</label>
                <input type="text" name="section_title_{{ $lang }}" class="form-control"
                  value="{{ old('section_title_'.$lang, $trans->section_title ?? '') }}">
              </div>

              <div class="form-group">
                <label>Section Content ({{ $lang }})</label>
                <textarea name="section_content_{{ $lang }}" class="form-control" rows="5">{{ old('section_content_'.$lang, $trans->section_content ?? '') }}</textarea>
              </div>

              <div class="form-group">
                <label>Story Section title ({{ $lang }})</label>
                <input type="text" name="story_title_{{ $lang }}" class="form-control"
                  value="{{ old('story_title_'.$lang, $trans->story_title ?? '') }}">
              </div>

              <div class="form-group">
                <label>Story Section Subtitle ({{ $lang }})</label>
                <textarea name="story_subtitle_{{ $lang }}" class="form-control">{{ old('story_subtitle_'.$lang, $trans->story_subtitle ?? '') }}</textarea>
              </div>

              <div class="form-group">
                <label>Testimonial Section Title ({{ $lang }})</label>
                <input type="text" name="testimonial_title_{{ $lang }}" class="form-control"
                  value="{{ old('testimonial_title_'.$lang, $trans->testimonial_title ?? '') }}">
              </div>

              <div class="form-group">
                <label>Testimonial Section Subtitle ({{ $lang }})</label>
                <textarea name="testimonial_subtitle_{{ $lang }}" class="form-control">{{ old('testimonial_subtitle_'.$lang, $trans->testimonial_subtitle ?? '') }}</textarea>
              </div>

            </div>
            @endforeach

          </div>

          <button type="submit" class="btn btn-success mt-3">
            {{ __('Save main content') }}
          </button>

        </form>
      </div>
    </div>

    {{-- Story timeline --}}
    <div class="card card-transparent m-b-20">
      <div class="card-header d-flex justify-content-between">
        <h5>{{ __('Story / Timeline Items') }}</h5>
        <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#modalStory">
          + {{ __('Add Story') }}
        </button>
      </div>

      <div class="card-body">
        <table class="table table-bordered table-hover" id="table-story">
          <thead>
            <tr>
              <th class="text-center">{{ __('Year') }}</th>
              <th>{{ __('Title') }}</th>
              <th>{{ __('Description') }}</th>
              <th class="text-center" style="width:120px">{{ __('Action') }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse($stories as $s)
            <tr>
              <td class="text-center align-middle">{{ $s->year }}</td>
              <td class="align-top">{{ $s->title }}</td>
              <td class="align-top">{{ $s->description }}</td>
              <td class="align-middle">
                <div class="d-flex">
                  <button class="btn btn-sm btn-primary btn-edit mr-2"
                    data-id="{{ $s->id }}"
                    data-year="{{ $s->year }}">
                    {{ __('Edit') }}
                  </button>

                  <form action="{{ route('About.destroyStory', $s->id) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('{{ __('Delete this item?') }}');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">{{ __('Delete') }}</button>
                  </form>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="4" class="text-muted text-center">
                {{ __('No story items yet.') }}
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    {{-- Testimonials: kelola via menu Testimonials --}}
    <div class="card card-transparent m-b-20">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('Testimonials') }}</h5>
        <a href="{{ route('Testimonials.index') }}" class="btn btn-sm btn-primary">{{ __('Manage Testimonials') }}</a>
      </div>
      <div class="card-body">
        <p class="text-muted mb-0">
          {{ __('Testimonials displayed on the About Us page are managed in the Testimonials menu.') }}</p>
      </div>
    </div>
  </div>
</div>

{{-- Modal --}}
<div class="modal fade" id="modalStory">
  <div class="modal-dialog modal-lg">
    <form action="{{ route('About.storeStory') }}" method="POST" id="formStory">
      @csrf

      <input type="hidden" name="id" id="story_id">

      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">{{ __('Story Form') }}</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body">

          <div class="form-group">
            <label>{{ __('Year') }}</label>
            <input type="text" name="year" id="story_year" class="form-control">
          </div>

          <!-- Tabs -->
          <ul class="nav nav-tabs">
            <li class="nav-item">
              <a class="nav-link active" data-toggle="tab" href="#id_tab">Indonesia</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" data-toggle="tab" href="#en_tab">English</a>
            </li>
          </ul>

          <div class="tab-content mt-3">

            @foreach(['id','en'] as $lang)
            <div class="tab-pane fade {{ $lang == 'id' ? 'show active' : '' }}" id="{{ $lang }}_tab">

              <div class="form-group">
                <label>Title ({{ $lang }})</label>
                <input type="text" name="title_{{ $lang }}" class="form-control">
              </div>

              <div class="form-group">
                <label>Description ({{ $lang }})</label>
                <textarea name="description_{{ $lang }}" class="form-control"></textarea>
              </div>

            </div>
            @endforeach

          </div>

        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">{{ __('Save') }}</button>
        </div>

      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  $('#table-story .btn-edit').on('click', function () {
      let id = $(this).data('id');

      // reset form
      $('#formStory')[0].reset();
      $('#story_id').val(id);

      // ambil data via AJAX
      $.get(`/Dashboard/About/story/${id}/edit`, function (res) {

          $('#story_year').val(res.year);

          // isi multi language
          ['id','en'].forEach(lang => {
              $(`input[name="title_${lang}"]`).val(res.translations[lang]?.title ?? '');
              $(`textarea[name="description_${lang}"]`).val(res.translations[lang]?.description ?? '');
          });

          $('#modalStory').modal('show');
      });
  });
</script>
@endpush
