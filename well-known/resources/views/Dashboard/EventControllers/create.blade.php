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
            <li class="breadcrumb-item"><a href="{{ route('EventControllers.index') }}">{{ __('Package')}}</a></li>
            <li class="breadcrumb-item active"> {{ __('Create Package')}}</li>
        </ol>
        <!-- END BREADCRUMB -->
        <div class="container-md-height">
          <div class="row">
            <!-- START card -->
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="far fa-calendar-alt"></i> {{ __('Create Package')}} </h3>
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
                {{ __('Create your Package')}}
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
          <form action="{{ route('EventControllers.store') }}" method="POST"  role="form" enctype="multipart/form-data">
              @csrf
              <input type="hidden" name="user_reservation_id" value="{{ Auth::user()->user_id }}">
            <div class="form-group form-group-default required">
              <label for="event_name">{{ __('Event Name')}}</label>
              <input type="text" class="form-control @error('event_name') is-invalid @enderror" required="" placeholder="ex: Name Event" id="event_name" name="event_name">
              @error('event_name')
                <div class="alert alert-danger">{{ $message }}</div>
              @enderror
            </div>
            <div class="form-group form-group-default required">
                <label for="event_category_id">{{ __('Category') }}</label>
                <select class="form-control @error('event_category_id') is-invalid @enderror" required="" id="event_category_id" name="event_category_id">
                    <option value="" disabled selected>Choose Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->event_category_id }}">{{ $category->event_category_name }}</option>
                    @endforeach
                </select>
                @error('event_category_id')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group form-group-default required">
                <label for="description">{{ __('Description')}}</label>
                <input type="text" class="form-control @error('description') is-invalid @enderror" required="" placeholder="ex: Description" id="description" name="description">
                @error('description')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group form-group-default required">
                <label for="price">{{ __('Price')}}</label>
                <input type="text" class="form-control @error('price') is-invalid @enderror" required="" placeholder="ex: Price" id="price" name="price"
                oninput="this.value = this.value.replace(/[^0-9.]/g, '');">
                @error('price')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
           <button class="btn btn-success btn-cons btn-animated from-left fa fa-save pull-right mt-3 mb-2" type="submit">
            <span>{{ __('Package save')}}</span>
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
            {{ __('Drag and drop Poster Image Here')}}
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
