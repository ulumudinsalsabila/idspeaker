@extends('Dashboard.main')

@section('Dashboard')
<!-- START PAGE CONTENT -->
<div class="content">
  <!-- START PAGE COVER -->
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class=" container-fluid  container-fixed-lg">
      <div class="inner">
        <!-- START BREADCRUMB -->
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard')}}</a></li>
          <li class="breadcrumb-item"><a href="{{ route('Reservations.index') }}">{{ __('Reservations')}}</a></li>
          <li class="breadcrumb-item active">{{ __('Edit Reservation')}}</li>
        </ol>
        <!-- END BREADCRUMB -->
        <div class="container-md-height">
          <div class="row">
            <!-- START card -->
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="pg-folder"></i>  {{ __('Edit')}}  {{ $Reservation->event_name }}</h3>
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
      <div class="col-lg-12">
        <!-- START card -->
        <div class="card card-default">
          <div class="card-header ">
            <div class="card-title">
              {{ __('Create your Reservation')}}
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
            <!-- ============================================= links Content Start Setting ============================================= -->
            <form action="{{ route('Reservations.update',$Reservation->slug) }}" method="POST"  role="form" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <div class="form-group form-group-default required">
                <label class="fade" for="event_name">{{ __('Reservation Name')}}</label>
                <input type="text" class="form-control @error('event_name') is-invalid @enderror" required placeholder="ex: Reservation Name" name="event_name" value="{!! $Reservation->event_name !!}">
                @error('event_name')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="form-group form-group-default required">
                <label class="fade" for="description">{{ __('Reservation Description')}}</label>
                <input type="text" class="form-control @error('description') is-invalid @enderror" required placeholder="ex: Reservation Description" name="description" value="{!! $Reservation->description !!}">
                @error('description')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="form-group form-group-default form-group-default-select2 required">
                <label class="fade" for="category">{{ __('category') }}</label>
                <select class="full-width" data-placeholder="Select status" data-init-plugin="select2" name="category">
                  @foreach ($eventCategories as $eventCategory)
                    <option value="{{ $eventCategory->event_category_name }}" {{ $Reservation->eventCategory->event_category_name == $eventCategory->event_category_name ? 'selected' : '' }}>
                      {{ $eventCategory->event_category_name }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="form-group form-group-default form-group-default-select2 required">
                <label class="fade" for="status">{{ __('Status') }}</label>
                <select class="full-width" data-placeholder="Select status" data-init-plugin="select2" name="status">
                  @foreach ($status as $status)
                    <option value="{{ $status->status_id }}" {{ $Reservation->status->status_id == $status->status_id ? 'selected' : '' }}>
                      {{ $status->status_name }}
                    </option>
                  @endforeach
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
                              <label>{{ __('Reservations Title French')}}</label>
                              <input type="text" name="Title_fr" class="form-control" placeholder="ex: Title Reservation French" value="{!! $Reservation->Title_fr !!}">
                            </div>
                            <div class="form-group form-group-default">
                              <label>{{ __('Reservations Description French')}}</label>
                              <input type="text" name="body_fr" class="form-control" placeholder="ex: Description Reservation French" value="{!! $Reservation->body_fr !!}">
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
                              <label>{{ __('Reservations Title Indonesian')}}</label>
                              <input type="text" name="Title_id" class="form-control" placeholder="ex: Title Reservation Indonesian" value="{!! $Reservation->Title_id !!}">
                            </div>
                            <div class="form-group form-group-default">
                              <label>{{ __('Reservations Description Indonesian')}}</label>
                              <input type="text" name="body_id" class="form-control" placeholder="ex: Description Reservation Indonesian" value="{!! $Reservation->body_id !!}">
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            <button class="btn btn-success btn-cons btn-animated from-left fa fa-save pull-right" type="submit">
                <span>{{ __('save')}}</span>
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
