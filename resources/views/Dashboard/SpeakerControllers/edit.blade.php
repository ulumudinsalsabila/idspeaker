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
          <li class="breadcrumb-item"><a href="{{ route('SpeakerControllers.index') }}">{{ __('Speakers') }}</a></li>
          <li class="breadcrumb-item active">{{ __('Edit') }} {{ $Speaker->speaker_name }}</li>
        </ol>
        <!-- END BREADCRUMB -->
        <div class="container-md-height">
          <div class="row">
            <!-- START card -->
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fab fa-speaker-deck"></i> {{ __('Edit') }} {{ $Speaker->speaker_name }}</h3>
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
             {{ __('Edit') }}  {{ $Speaker->speaker_name }}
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
            <form action="{{ route('SpeakerControllers.update', $Speaker->slug) }}" method="POST" role="form" enctype="multipart/form-data">
              @csrf
              @method('PATCH')
              <div class="form-group form-group-default required">
                <label for="speaker_name">{{ __('Speakers Name')}}</label>
                <input type="text" class="form-control @error('speaker_name') is-invalid @enderror" required="" placeholder="ex: Name Speaker" id="speaker_name" name="speaker_name" value="{!! $Speaker->speaker_name !!}">
                @error('speaker_name')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="form-group form-group-default required">
                <label for="profession">{{ __('Speakers Profession')}}</label>
                <input type="text" class="form-control @error('profession') is-invalid @enderror" required="" placeholder="ex: Profesion Speaker" id="profession" name="profession" value="{!! $Speaker->profession !!}">
                @error('profession')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="form-group form-group-default required">
                  <label for=" description">{{ __('Speakers Description')}}</label>
                  <input type="text" class="form-control @error('description') is-invalid @enderror" required="" placeholder="ex: Description Speaker" id="description" name="description"value="{!! $Speaker->description !!}">
                  @error('description')
                    <div class="alert alert-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="form-group form-group-default required">
                  <label for="instagram">{{ __('Instagram')}}</label>
                  <input type="text" class="form-control @error('instagram') is-invalid @enderror" required="" placeholder="ex: Instagram" id="instagram" name="instagram" value="{!! $Speaker->instagram !!}">
                  @error('instagram')
                    <div class="alert alert-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="form-group form-group-default required">
                  <label for="facebook">{{ __('Facebook')}}</label>
                  <input type="text" class="form-control @error('facebook') is-invalid @enderror" required="" placeholder="ex: Facebook" id="facebook" name="facebook" value="{!! $Speaker->facebook !!}">
                  @error('facebook')
                    <div class="alert alert-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="form-group form-group-default required">
                  <label for="twitter">{{ __('Twitter')}}</label>
                  <input type="text" class="form-control @error('twitter') is-invalid @enderror" required="" placeholder="ex: Twitter" id="Twitter" name="twitter" value="{!! $Speaker->twitter !!}">
                  @error('twitter')
                    <div class="alert alert-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="form-group form-group-default required">
                  <label for="linkedin">{{ __('Linkedin')}}</label>
                  <input type="text" class="form-control @error('linkedin') is-invalid @enderror" required="" placeholder="ex: Linkedin" id="linkedin" name="linkedin" value="{!! $Speaker->linkedin !!}">
                  @error('linkedin')
                    <div class="alert alert-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="form-group form-group-default required">
                  <label for="base_price">{{ __('Base Price')}}</label>
                  <input type="text" class="form-control @error('base_price') is-invalid @enderror" required="" placeholder="ex: Base Price" id="base_price" name="base_price" value="{!! $Speaker->base_price !!}">
                  @error('base_price')
                    <div class="alert alert-danger">{{ $message }}</div>
                  @enderror
              </div>

              <div class="form-group">
                <span>Don't Change Image Speaker</span>
                <input type="checkbox" id="button" onclick="myFunction()">
                <script>
                function myFunction() {
                  var myobj = document.getElementById("demo");
                  myobj.remove();
                }
                </script>
                <input type="hidden" name="img_speaker" value="{{ $Speaker->img_speaker }}">
                <input type="hidden" name="img_speaker" value="{{ $ImageUpload }}" id="demo">
              </div>

              <button class="btn btn-success btn-cons btn-animated from-left fa fa-save pull-right mb-3" type="submit">
                <span>{{ __('Save Speakers') }}</span>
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
             {!! __('Drag and drop Image Speaker Here') !!}
            </div>
          </div>
          <div class="card-body no-scroll no-padding">
            <form method="post" action="{{ url('Dashboard/image/upload/store') }}" enctype="multipart/form-data" class="dropzone" id="dropzone">
              {{-- <span class="thumbnail-wrapper d48 circul2 inline">
                @if(isset($Speaker->ImageUpload->filename))
                <img src="{{ asset($Speaker->ImageUpload->filename) }}" alt="Your Image" width="42" height="42">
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
