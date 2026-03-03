@extends('Dashboard.main')

@section('Dashboard')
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
          <li class="breadcrumb-item active">{{ __('Options') }}</li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3 class="d-flex justify-content-between align-items-center">
                  <span><i class="fas fa-cog"></i> {{ __('Site Options') }}</span>
                  <a href="{{ route('Settings.create') }}" class="btn btn-success btn-tag-rounded">{{ __('Add Option') }}</a>
                </h3>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid bg-white px-4 pb-4">
    <div class="card card-transparent">
      <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2 py-3">
        <h5 class="card-title mb-0">{{ __('Table Options') }}</h5>
        <div style="min-width: 220px; max-width: 320px;">
          <input type="text" id="search-table" class="form-control" placeholder="{{ __('Search options') }}">
        </div>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0 w-100" id="tableWithSearch" style="table-layout: auto; width: 100%;">
            <thead>
              <tr>
                <th>{{ __('No.') }}</th>
                <th>{{ __('Key') }}</th>
                <th>{{ __('Value') }}</th>
                <th class="text-center" style="width: 1%; white-space: nowrap;">{{ __('Action') }}</th>
              </tr>
            </thead>
            <tbody>
              @foreach($Settings as $Setting)
              <tr>
                <td class="v-align-middle">{{ $Settings->firstItem() ? $Settings->firstItem() + $loop->index : $loop->iteration }}</td>
                <td class="v-align-middle semi-bold">{{ $Setting->key }}</td>
                <td class="v-align-middle">
                  @if(is_string($Setting->value))
                    {{ Str::limit($Setting->value, 80) }}
                  @else
                    <code>{{ Str::limit(json_encode($Setting->value), 80) }}</code>
                  @endif
                </td>
                <td class="v-align-middle text-center">
                  <div class="d-flex justify-content-center flex-nowrap align-items-center gap-2">
                    <a href="{{ route('Settings.edit', $Setting->id) }}" class="btn btn-complete btn-cons btn-animated from-left fa fa-edit">
                      <span>{{ __('Edit') }}</span>
                    </a>
                    <form action="{{ route('Settings.destroy', $Setting->id) }}" method="POST" class="d-inline">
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
        </div>
        @include('Dashboard.partials.pagination', [
          'paginator' => $Settings,
          'routeName' => 'Settings.index',
          'perPageOptions' => $perPageOptions ?? [10, 25, 50, 100],
          'perPage' => $perPage ?? 10,
        ])
      </div>
    </div>
  </div>
</div>
@endsection
