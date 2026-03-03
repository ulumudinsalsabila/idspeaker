@extends('Dashboard.main')

@section('Dashboard')
<!-- ====================== links Roles Content Start =============================================== -->
@if ($message = Session::get('success'))
<div class="pgn-wrapper" data-position="top-right">
  <div class="pgn push-on-sidebar-open pgn-flip">
    <div class="alert alert-success">
      <button type="button" class="close" data-dismiss="alert">
        <span aria-hidden="true">&times;</span>
        <span class="sr-only">{{ __('Close') }}</span>
      </button>
      <span>{{ $message }}</span>
    </div>
  </div>
</div>
@endif

@if ($message = Session::get('Delete'))
<div class="pgn-wrapper" data-position="bottom-right">
  <div class="pgn push-on-sidebar-open pgn-flip">
    <div class="alert alert-danger">
      <button type="button" class="close" data-dismiss="alert">
        <span aria-hidden="true">&times;</span>
        <span class="sr-only">{{ __('Close') }}</span>
      </button>
      <span>{{ $message }}</span>
    </div>
  </div>
</div>
@endif

<div class="content">
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard') }}</a></li>
          <li class="breadcrumb-item active">{{ __('Category') }}</li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3 class="d-flex justify-content-between align-items-center">
                  <span><i class="fas fa-archive"></i> {{ __('Category') }}</span>
                  <a href="{{ route('CategoryControllers.create') }}" class="btn btn-success btn-tag-rounded">{{ __('Add Category') }}</a>
                </h3>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid container-fixed-lg bg-white">
    <div class="card card-transparent">
      <div class="card-header d-flex justify-content-between">
        <div class="card-title">{{ __('Table Category') }}</div>
        <div class="col-xs-12">
          <input type="text" id="search-table" class="form-control" placeholder="{{ __('Search Category') }}">
        </div>
      </div>
      <div class="card-body">
        <table class="table table-hover table-responsive" id="tableWithSearch">
          <thead>
            <tr>
              <th>{{ __('Category Name') }}</th>
              <th class="text-center">{{ __('Action') }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach($CategoryControllers as $Category)
            <tr>
              <td class="v-align-middle semi-bold">{{ Str::limit($Category->category_name, 50) }}</td>
              <td class="v-align-middle text-center">
                <div class="d-flex justify-content-center">
                  <a href="{{ route('CategoryControllers.edit', $Category->slug) }}" class="btn btn-complete btn-cons btn-animated from-left fa fa-edit mx-2">
                    <span>{{ __('Edit') }}</span>
                  </a>
                  <form action="{{ route('CategoryControllers.destroy', $Category->category_id) }}" method="POST" class="d-inline mx-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-cons btn-animated from-top fa fa-remove" onclick="return confirm('{{ __('Are you sure you want to delete this item?') }}');">
                      <span>{{ __('Delete') }}</span>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
        <div class="float-right">
          {{ $CategoryControllers->links() }}
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
