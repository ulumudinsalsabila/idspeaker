@extends('Dashboard.main')

@section('Dashboard')
<!-- START PAGE CONTENT -->
<div class="content">
  <!-- START PAGE COVER -->
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <!-- START BREADCRUMB -->
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard') }}</a></li>
          <li class="breadcrumb-item"><a href="{{ route('EventControllers.index') }}">{{ __('Package') }}</a></li>
          <li class="breadcrumb-item active">{{ __('Edit') }} {{ $Event->event_name }}</li>
        </ol>
        <!-- END BREADCRUMB -->
        <div class="container-md-height">
          <div class="row">
            <!-- START card -->
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="far fa-calendar-alt"></i> {{ __('Edit') }} {{ $Event->event_name }}</h3>
              </div>
            </div>
            <!-- END card -->
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- END PAGE COVER -->

  <!-- START CONTAINER FLUID -->
  <div class="container-fluid container-fixed-lg">
    <!-- START card -->
    <div class="row">
      <div class="col-lg-6">
        <!-- START card -->
        <div class="card card-default">
          <div class="card-header">
            <div class="card-title">
             {{ __('Edit') }}  {{ $Event->event_name }}
            </div>
          </div>

          @if ($errors->any())
          <div class="pgn-wrapper top-inline" data-position="top">
            <div class="pgn push-on-sidebar-open pgn-bar">
              <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">×</span><span class="sr-only">{{ __('Close') }}</span></button>
                @foreach ($errors->all() as $error)
                {{ $error }}
                @endforeach
              </div>
            </div>
          </div>
          @endif

          <div class="card-body">
            <!-- ========================== links Content Start Setting ============================================= -->
            <form action="{{ route('EventControllers.update', $Event->slug) }}" method="POST" role="form" enctype="multipart/form-data">
              @csrf
              @method('PATCH')
              <input type="hidden" name="user_reservation_id" value="{{ Auth::user()->user_id }}">
              <div class="form-group form-group-default required">
                <label for="event_name">{{ __('Event Name')}}</label>
                <input type="text" class="form-control @error('event_name') is-invalid @enderror" required="" placeholder="ex: Name Event" id="event_name" name="event_name" value="{{ old('event_name', $Event->event_name) }}">
                @error('event_name')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="form-group form-group-default required">
                  <label for="event_category_id">{{ __('Category') }}</label>
                  <select class="form-control @error('event_category_id') is-invalid @enderror" required="" id="event_category_id" name="event_category_id">
                      <option value="" disabled selected>Choose Categories</option>
                      @foreach ($categories as $category)
                          <option value="{{ $category->event_category_id }}" {{ old('event_category_id', $Event->event_category_id) == $category->event_category_id ? 'selected' : '' }}>{{ $category->event_category_name }}</option>
                      @endforeach
                  </select>
                  @error('event_category_id')
                    <div class="alert alert-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="form-group form-group-default required">
                  <label for="description">{{ __('Description')}}</label>
                  <input type="text" class="form-control @error('description') is-invalid @enderror" required="" placeholder="ex: Description" id="description" name="description" value="{{ old('description', $Event->description) }}">
                  @error('description')
                    <div class="alert alert-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="form-group form-group-default required">
                  <label for="price">{{ __('Price')}}</label>
                  <input type="text" class="form-control @error('price') is-invalid @enderror" required="" placeholder="ex: Price" id="price" name="price" value="{{ old('price', $Event->price) }}"
                  oninput="this.value = this.value.replace(/[^0-9.]/g, '');">
                  @error('price')
                    <div class="alert alert-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="form-group">
                <span>Don't Change Image Poster</span>
                <input type="checkbox" id="button" onclick="myFunction()">
                <script>
                function myFunction() {
                  var myobj = document.getElementById("demo");
                  myobj.remove();
                }
                </script>
                <input type="hidden" name="ImageUpload_id" value="{{ $Event->ImageUpload_id }}">
                <input type="hidden" name="ImageUpload_id" value="{{ $ImageUpload }}" id="demo">
              </div>

              <button class="btn btn-success btn-cons btn-animated from-left fa fa-save pull-right mb-3" type="submit">
                <span>{{ __('Save Package') }}</span>
              </button>
            </form>
            <!-- END card -->
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <!-- START card -->
        <div class="card card-default">
          <div class="card-header">
            <div class="card-title">
             {!! __('Drag and drop Image Poster Here') !!}
            </div>
          </div>
          <div class="card-body no-scroll no-padding">
            <form method="Event" action="{{ url('Dashboard/image/upload/store') }}" enctype="multipart/form-data" class="dropzone" id="dropzone">
              {{-- <span class="thumbnail-wrapper d48 circul2 inline">
                @if(isset($Event->ImageUpload->filename))
                <img src="{{ asset($Event->ImageUpload->filename) }}" alt="Your Image" width="42" height="42">
                @else
                <img alt="Image" width="42" height="42">
                @endif
              </span> --}}
              @csrf
            </form>
          </div>
        </div>
        <!-- END card -->
      </div>
    </div>
    <!-- END card -->
  </div>
  <!-- END CONTAINER FLUID -->
</div>
<!-- END PAGE CONTENT -->
@endsection
