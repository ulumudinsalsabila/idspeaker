@extends('Dashboard.main')

@section('Dashboard')
<!-- START PAGE CONTENT -->
<div class="content ">
  <!-- START PAGE COVER -->
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <!-- START BREADCRUMB -->
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard')}}</a></li>
          <li class="breadcrumb-item"><a href="{{ route('Topics.index') }}">{{ __('Topics')}}</a></li>
          <li class="breadcrumb-item active">{{ __('Create Topic')}}</li>
        </ol>
        <!-- END BREADCRUMB -->
        <div class="container-md-height">
          <div class="row">
            <!-- START card -->
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="pg-folder"></i> {{ __('New Topic')}}</h3>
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
      <div class="col-lg-12">
        <!-- START card -->
        <div class="card card-default">
          <div class="card-header">
            <div class="card-title">
              {{ __('Create your Topic')}}
            </div>
          </div>
          @if ($errors->any())
            <div class="pgn-wrapper top-inline" data-position="top">
              <div class="pgn push-on-sidebar-open pgn-bar">
                <div class="alert alert-danger">
                  <button type="button" class="close" data-dismiss="alert">
                    <span aria-hidden="true">×</span><span class="sr-only">{{ __('Close')}}</span>
                  </button>
                  @foreach ($errors->all() as $error)
                    {{ $error }}
                  @endforeach
                </div>
              </div>
            </div>
          @endif
          <div class="card-body">
            <form action="{{ route('Topics.store') }}" method="POST" role="form" enctype="multipart/form-data">
              @csrf
              <div class="form-group form-group-default required">
                <label class="fade" for="Title_en">{{ __('Topics Title English')}}</label>
                <input type="text" class="form-control @error('Title_en') is-invalid @enderror" required placeholder="ex: Title Topic English" name="Title_en">
                @error('Title_en')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="form-group form-group-default required">
                <label class="fade" for="body_en">{{ __('Topics Description English')}}</label>
                <input type="text" class="form-control @error('body_en') is-invalid @enderror" required placeholder="ex: Description Topic English" name="body_en">
                @error('body_en')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="form-group form-group-default form-group-default-select2 required">
                <label class="fade" for="Category">{{ __('Category')}}</label>
                <select class="full-width" data-placeholder="Select status" data-init-plugin="select2" name="category">
                  <option value="technology">{{ __('Technology') }}</option>
                  <option value="religion">{{ __('Religion') }}</option>
                  <option value="motivation">{{ __('Motivation') }}</option>
                  <option value="education">{{ __('Education') }}</option>
                  <option value="conference">{{ __('Conference') }}</option>
                </select>
              </div>
              <div class="row">
                <div class="col-lg-6">
                  <div class="sm-m-l-5 sm-m-r-5">
                    <div class="card-group horizontal" id="accordion" role="tablist" aria-multiselectable="true">
                      <div class="card card-default m-b-0">
                        <div class="card-header lang-title" role="tab" id="headingTwo">
                          <div class="card-title">
                            <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                              <button class="btn btn-primary btn-sm btn-rounded m-r-10"> {{ __('French language')}}</button>
                            </a>
                          </div>
                        </div>
                        <div id="collapseTwo" class="collapse" role="tabpanel" aria-labelledby="headingTwo">
                          <div class="card-body">
                            <div class="form-group form-group-default">
                              <label>{{ __('Topics Title French')}}</label>
                              <input type="text" name="Title_fr" class="form-control" placeholder="ex: Title Topic French">
                            </div>
                            <div class="form-group form-group-default">
                              <label>{{ __('Topics Description French')}}</label>
                              <input type="text" name="body_fr" class="form-control" placeholder="ex: Description Topic French">
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="sm-m-l-5 sm-m-r-5">
                    <div class="card-group horizontal" id="accordion" role="tablist" aria-multiselectable="true">
                      <div class="card card-default m-b-0">
                        <div class="card-header lang-title" role="tab" id="headingThree">
                          <div class="card-title">
                            <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                              <button class="btn btn-primary btn-sm btn-rounded m-r-10"> {{ __('Indonesian language')}}</button>
                            </a>
                          </div>
                        </div>
                        <div id="collapseThree" class="collapse" role="tabpanel" aria-labelledby="headingThree">
                          <div class="card-body">
                            <div class="form-group form-group-default">
                              <label>{{ __('Topics Title Indonesian')}}</label>
                              <input type="text" name="Title_id" class="form-control" placeholder="ex: Title Topic Indonesian">
                            </div>
                            <div class="form-group form-group-default">
                              <label>{{ __('Topics Description Indonesian')}}</label>
                              <input type="text" name="body_id" class="form-control" placeholder="ex: Description Topic Indonesian">
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <button class="btn btn-success btn-cons btn-animated from-left fa fa-save pull-right" type="submit">
                <span>{{ __('Save')}}</span>
              </button>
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
