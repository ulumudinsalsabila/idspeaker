@extends('Dashboard.main')

@section('Dashboard')
<!-- ====================== links Roles Content Start =============================================== -->
  @if ($message = Session::get('success'))
  <div class="pgn-wrapper" data-position="top-right">
    <div class="pgn push-on-sidebar-open pgn-flip">
      <div class="alert alert-success">
        <button type="button" class="close" data-dismiss="alert">
          <span aria-hidden="true">×</span>
          <span class="sr-only">{{ __('Close')}}</span>
        </button><span>{{ $message }}</span>
      </div>
    </div>
  </div>
  @endif 
  <!-- ====================== links Roles Content Start =============================================== -->
  @if ($message = Session::get('Delete'))
  <div class="pgn-wrapper" data-position="bottom-right">
    <div class="pgn push-on-sidebar-open pgn-flip">
      <div class="alert alert-danger">
        <button type="button" class="close" data-dismiss="alert">
          <span aria-hidden="true">×</span>
          <span class="sr-only">{{ __('Close')}}</span>
        </button><span>{{ $message }}</span>
      </div>
    </div>
  </div>
  @endif
  <!-- ====================== links Roles Content Start =============================================== -->
<!-- START PAGE CONTENT -->
<div class="content ">
  <!-- START PAGE COVER -->
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class=" container-fluid  container-fixed-lg">
      <div class="inner">
        <!-- START BREADCRUMB -->
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard')}}</a></li>
          <li class="breadcrumb-item active">{{ __('Users')}}</li>
        </ol>
        <!-- END BREADCRUMB -->
        <div class="container-md-height">
          <div class="row">
            <!-- START card -->
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fa fa-user"></i> {{ __('Users')}} <a href="{{ route('Users.create') }}" class="btn btn-tag btn-success btn-tag-rounded">{{ __('Add User')}}</a></h3>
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
  <div class=" container-fluid   container-fixed-lg bg-white">
    <form method="GET" action="{{ route('Users.index') }}" class="form-inline m-b-15" id="users-filter-form">
      <div class="row">
        <div class="col-md-3 col-sm-6 m-b-10">
          <input type="text" name="q" class="form-control" placeholder="{{ __('Search name, email, phone') }}" value="{{ request('q') }}">
        </div>
        <div class="col-md-2 col-sm-4 m-b-10">
          <select name="role" class="form-control">
            <option value="">{{ __('All roles') }}</option>
            @isset($Roles)
            @foreach($Roles as $r)
            <option value="{{ $r->id }}" {{ request('role') == $r->id ? 'selected' : '' }}>{{ $r->name }}</option>
            @endforeach
            @endisset
          </select>
        </div>
        <div class="col-md-2 col-sm-4 m-b-10">
          <button type="submit" class="btn btn-primary">{{ __('Filter') }}</button>
          <a href="{{ route('Users.index') }}" class="btn btn-default">{{ __('Reset') }}</a>
        </div>
        <div class="col-md-2 col-sm-4 m-b-10">
          <a href="{{ route('Users.index', array_merge(request()->only(['q','role','per_page']), ['export' => 'csv'])) }}" class="btn btn-success">{{ __('Export CSV') }}</a>
        </div>
      </div>
    </form>
    <!-- START card -->
    <div class="card card-transparent">
      <div class="card-header ">
        <div class="card-title">{{ __('Table Users')}}
        </div>
        <div class="pull-right">
          <div class="col-xs-12">
            <input type="text" id="search-table" class="form-control pull-right" placeholder="Search">
          </div>
        </div>
        <div class="clearfix"></div>
      </div>
      <div class="card-body">
        <table class="table table-hover demo-table-search table-responsive-block" id="tableWithSearch">
          <thead>
            <tr>
              <th>{{ __('No.') }}</th>
              <th>{{ __('Avatar')}}</th>
              <th>{{ __('Name')}}</th>
              <th>{{ __('Role')}}</th>
              <th>{{ __('Email')}}</th>
              <th>{{ __('Edit')}}</th>
              <th class="text-right">{{ __('DELETE')}}</th>
            </tr>
          </thead>
          <tbody>
            <!-- ================================ Users Content Start ======================== -->
            @foreach($Users as $User)
            <tr>
              <td class="v-align-middle">{{ $Users->firstItem() + $loop->index }}</td>
              <td class="v-align-middle semi-bold">
                <span class="thumbnail-wrapper d48 circul2 inline">
                @if(!empty($User->user_img))
                 <img src="{{ asset($User->user_img) }}" data-src="{{ asset($User->user_img) }}" width="32" height="32" alt="">
                 @endif
                </span>
              </td>
              <td class="v-align-middle semi-bold">
                <p>{{ $User->name }}</p>
              </td>
               <td class="v-align-middle semi-bold">
                <p>{{  $User->roles()->pluck('name')->implode(' ') }}</p>
              </td>
              <td class="v-align-middle semi-bold">
                <p>{{ $User->email }}</p>
              </td>
              <td class="v-align-middle text-right">
                <a href="{{ route('Users.edit', ['User' => $User->user_id]) }}" class="btn btn-complete btn-cons btn-animated from-left fa fa-edit"><span>{{ __('Edit')}}</span></a>
              </td> 
              <td class="v-align-middle text-right">
                <p>
                  <form action="{{ route('Users.destroy', $User->user_id) }}" method="POST" role="form">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-cons btn-animated from-top fa  fa-remove">
                    <span>{{ __('Delete')}}</span>
                  </button>
                  </form>
                  </p>
              </td>
            </tr>
            @endforeach
            <!-- ================================ Users Content Start ======================== -->
          </tbody>
        </table>
        @include('Dashboard.partials.pagination', [
          'paginator' => $Users,
          'routeName' => 'Users.index',
          'perPageOptions' => $perPageOptions ?? [10, 25, 50, 100],
          'perPage' => $perPage ?? 10,
        ])
      </div>
    </div>
    <!-- END card -->
  </div>
</div>
@endsection