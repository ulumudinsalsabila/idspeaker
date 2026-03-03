@extends('Dashboard.main')

@section('Dashboard')
<!-- START PAGE CONTENT -->
<div class="content ">
  <!-- START PAGE COVER -->
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class=" container-fluid  container-fixed-lg">
      <div class="inner">
        <!-- START BREADCRUMB -->
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard')}}</a></li>
          <li class="breadcrumb-item"><a href="{{ route('Clients.index') }}">{{ __('Speakers')}}</a></li>
          <li class="breadcrumb-item active">{{ __('Create Speakers')}}</li>
        </ol>
        <!-- END BREADCRUMB -->
        <div class="container-md-height">
          <div class="row">
            <!-- START card -->
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fab fa-speaker-deck"></i> {{ __('New Speakers')}}</h3>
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
  <div class=" container-fluid container-fixed-lg">
    <!-- START card -->
    <div class="row">
      <div class="col-lg-6">
        <!-- START card -->
        <div class="card card-default">
          <div class="card-header ">
            <div class="card-title">
              {{ __('Create your Speakers')}}
            </div>
          </div>
          @if ($errors->any())
          <div class="pgn-wrapper top-inline" data-position="top">
            <div class="pgn push-on-sidebar-open pgn-bar">
              <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">×</span><span class="sr-only">{{ __('Close')}}</span></button>
                @foreach ($errors->all() as $error)
                {{ $error }}
                @endforeach
              </div>
            </div>
          </div>
          @endif
          <div class="card-body">
          <form action="{{ route('Clients.store') }}" method="POST"  role="form" enctype="multipart/form-data">
              @csrf
            <div class="form-group form-group-default required">
              <label for="Title_en">{{ __('Speakers Name ')}}</label>
              <input type="text" class="form-control @error('Title_en') is-invalid @enderror" required="" placeholder="ex: Name Speaker " id="Title_en" name="Title_en">
              @error('Title_en')
                <div class="alert alert-danger">{{ $message }}</div>
              @enderror
            </div>
            <div class="form-group form-group-default required">
              <label for="body_en">{{ __('Speakers Profession ')}}</label>
              <input type="text" class="form-control @error('body_en') is-invalid @enderror" required="" placeholder="ex: Profesion Speaker " id="body_en" name="body_en">
              @error('body_en')
                <div class="alert alert-danger">{{ $message }}</div>
              @enderror
            </div>
            <div class="form-group form-group-default required">
                <label for=" description_en">{{ __('Speakers Description ')}}</label>
                <input type="text" class="form-control @error('description_en') is-invalid @enderror" required="" placeholder="ex: Description Speaker " id="description_en" name="description_en">
                @error('description_en')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group form-group-default required">
                <label for="instagram">{{ __('Instagram')}}</label>
                <input type="text" class="form-control @error('instagram') is-invalid @enderror" required="" placeholder="ex: Instagram" id="instagram" name="instagram">
                @error('instagram')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group form-group-default required">
                <label for="facebook">{{ __('Facebook')}}</label>
                <input type="text" class="form-control @error('facebook') is-invalid @enderror" required="" placeholder="ex: Facebook" id="facebook" name="facebook">
                @error('facebook')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group form-group-default required">
                <label for="twitter">{{ __('Twitter')}}</label>
                <input type="text" class="form-control @error('twitter') is-invalid @enderror" required="" placeholder="ex: Twitter" id="Twitter" name="twitter">
                @error('twitter')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group form-group-default required">
                <label for="linkedin">{{ __('Linkedin')}}</label>
                <input type="text" class="form-control @error('linkedin') is-invalid @enderror" required="" placeholder="ex: Linkedin" id="linkedin" name="linkedin">
                @error('linkedin')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group form-group-default required">
                <label for="tag">{{ __('Tags')}}</label>
                <input type="text" class="form-control @error('tag') is-invalid @enderror" required="" placeholder="ex: Tag" id="tag" name="tag">
                @error('tag')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
           <button class="btn btn-success btn-cons btn-animated from-left fa fa-save pull-right mb-3" type="submit">
            <span>{{ __('Speaker save')}}</span>
          </button>
        </div>
      </div>
      </form>
      <!-- END card -->
    </div>
    <div class="col-lg-6">
      <!-- START card -->
      <div class="card card-default">
        <div class="card-header ">
          <div class="card-title">
            {{ __('Drag and drop Speaker Image Here')}}
          </div>
        </div>
        <div class="card-body no-scroll no-padding">
          <form method="post" action="{{url('Dashboard/image/upload/store')}}" enctype="multipart/form-data" class="dropzone" id="dropzone">
            @csrf
          </form>
      </div>
    </div>
    <!-- END card -->
  </div>
</div>
<!-- END card -->
</div>
</div>
<!-- END CONTAINER FLUID -->
@endsection
