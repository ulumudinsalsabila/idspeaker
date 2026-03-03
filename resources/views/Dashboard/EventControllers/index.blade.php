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
          <li class="breadcrumb-item active">{{ __('Package Program') }}</li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3 class="d-flex justify-content-between align-items-center">
                  <span><i class="fas fa-box-open"></i> {{ __('Package Program') }}</span>
                  <a href="{{ route('EventControllers.create') }}" class="btn btn-success btn-tag-rounded">{{ __('Add Package') }}</a>
                </h3>
                <p class="text-muted mb-0 small">{{ __('Create and manage your package programs. These are the offerings that clients can view and book.') }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid container-fixed-lg bg-white">
    <div class="card card-transparent">
      <div class="card-header d-flex justify-content-between flex-wrap">
        <div class="card-title">{{ __('My Package Programs') }}</div>
        <div class="col-xs-12 col-md-4 px-0">
          <input type="text" id="search-table" class="form-control" placeholder="{{ __('Search by name or category...') }}">
        </div>
      </div>
      <div class="card-body">
        <table class="table table-hover table-responsive" id="tableWithSearch">
          <thead>
            <tr>
              <th>{{ __('No.') }}</th>
              <th>{{ __('Package Name') }}</th>
              <th>{{ __('Category') }}</th>
              <th>{{ __('Description') }}</th>
              <th>{{ __('Location') }}</th>
              <th>{{ __('Duration') }}</th>
              <th>{{ __('Price') }}</th>
              <th>{{ __('Poster') }}</th>
              <th class="text-center">{{ __('Action') }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach($EventControllers as $Event)
            <tr>
              <td class="v-align-middle">{{ $EventControllers->firstItem() + $loop->index }}</td>
              <td class="v-align-middle semi-bold">{{ Str::limit($Event->event_name, 40) }}</td>
              <td class="v-align-middle">{{ Str::limit($Event->eventCategory->event_category_name ?? '-', 25) }}</td>
              <td class="v-align-middle">{{ Str::limit(strip_tags($Event->description ?? ''), 50) ?: '-' }}</td>
              <td class="v-align-middle">
                @if($Event->location_type)
                  <span class="badge badge-default">{{ ucfirst($Event->location_type) }}</span>
                @else
                  -
                @endif
              </td>
              <td class="v-align-middle">
                @if($Event->duration_days || $Event->duration_sessions)
                  @if($Event->duration_days) {{ $Event->duration_days }} {{ __('days') }} @endif
                  @if($Event->duration_days && $Event->duration_sessions) · @endif
                  @if($Event->duration_sessions) {{ $Event->duration_sessions }} {{ __('sessions') }} @endif
                @else
                  -
                @endif
              </td>
              <td class="v-align-middle">{{ $Event->price ? 'Rp ' . number_format((int) preg_replace('/\D/', '', $Event->price), 0, ',', '.') : '-' }}</td>
              <td class="v-align-middle semi-bold">
                <span class="thumbnail-wrapper d48 circul2 inline">
                @if($Event->event_poster)
                    <img src="{{ asset($Event->event_poster) }}" alt="{{ $Event->event_name }}" class="img-fluid" width="32" height="32" onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2232%22 height=%2232%22%3E%3Crect fill=%22%23eee%22 width=%2232%22 height=%2232%22/%3E%3Ctext x=%2216%22 y=%2220%22 text-anchor=%22middle%22 font-size=%2210%22 fill=%22%23999%22%3E?%3C/text%3E%3C/svg%3E';">
                @else
                    <span class="text-muted small">-</span>
                @endif
                </span>
            </td>
              <td class="v-align-middle text-center">
                <div class="d-flex justify-content-center">
                  <a href="{{ route('EventControllers.edit', $Event->slug) }}" class="btn btn-complete btn-cons btn-animated from-left fa fa-edit mx-2">
                    <span>{{ __('Edit') }}</span>
                  </a>
                  <form action="{{ route('EventControllers.destroy', $Event->event_id) }}" method="POST" class="d-inline mx-2">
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
        @include('Dashboard.partials.pagination', [
          'paginator' => $EventControllers,
          'routeName' => 'EventControllers.index',
          'perPageOptions' => $perPageOptions ?? [10, 25, 50, 100],
          'perPage' => $perPage ?? 10,
        ])
      </div>
    </div>
  </div>
</div>
@endsection
