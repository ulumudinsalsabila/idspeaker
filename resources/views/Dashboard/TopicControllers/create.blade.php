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
            <li class="breadcrumb-item"><a href="{{ route('TopicControllers.index') }}">{{ __('Topic')}}</a></li>
            <li class="breadcrumb-item active"> {{ __('Create Topic')}}</li>
        </ol>
        <!-- END BREADCRUMB -->
        <div class="container-md-height">
          <div class="row">
            <!-- START card -->
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="far fa-calendar-alt"></i> {{ __('Create Topic')}} </h3>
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
                {{ __('Create your Topic')}}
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
          <form action="{{ route('TopicControllers.store') }}" method="POST"  role="form" enctype="multipart/form-data">
              @csrf
            <div class="form-group form-group-default required">
              <label for="topic_name">{{ __('Topic Name')}}</label>
              <input type="text" class="form-control @error('topic_name') is-invalid @enderror" required="" placeholder="ex: Name Topic" id="topic_name" name="topic_name">
              @error('topic_name')
                <div class="alert alert-danger">{{ $message }}</div>
              @enderror
            </div>
            <div class="form-group form-group-default required">
                <label for="category_id">{{ __('Category') }}</label>
                <select class="form-control @error('category_id') is-invalid @enderror" required="" id="category_id" name="category_id">
                    <option value="" disabled selected>Choose Categories</option>
                    <option value="1">Technology</option>
                    <option value="2">Business</option>
                    <option value="3">Marketing</option>
                    <option value="4">Health</option>
                    <option value="5">Education</option>
                    <option value="6">Finance</option>
                    <option value="7">Startup</option>
                    <option value="8">Innovation</option>
                    <option value="9">Leadership</option>
                    <option value="10">Personal Development</option>
                    <!-- Tambahkan opsi lainnya sesuai kebutuhan -->
                </select>
                @error('category_id')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
           <button class="btn btn-success btn-cons btn-animated from-left fa fa-save pull-right mt-3 mb-2" type="submit">
            <span>{{ __('Topic save')}}</span>
          </button>
        </div>
      </div>
      </form>
      <!-- END card -->
    </div>
    <!-- END card -->
  </div>
</div>
<!-- END card -->
</div>
</div>
<!-- END CONTAINER FLUID -->
@endsection
