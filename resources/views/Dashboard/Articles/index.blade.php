@extends('Dashboard.main')

@section('Dashboard')
@if ($message = Session::get('success'))
<div class="pgn-wrapper" data-position="top-right">
  <div class="alert alert-success">
    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    <span>{{ $message }}</span>
  </div>
</div>
@endif
@if ($message = Session::get('Delete'))
<div class="pgn-wrapper" data-position="bottom-right">
  <div class="alert alert-danger">
    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    <span>{{ $message }}</span>
  </div>
</div>
@endif

<div class="content">
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard') }}</a></li>
          <li class="breadcrumb-item active">{{ __('Articles') }}</li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fas fa-newspaper"></i> {{ __('Articles') }} <a href="{{ route('Articles.create') }}" class="btn btn-tag btn-success btn-tag-rounded">{{ __('Add Article') }}</a></h3>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid container-fixed-lg bg-white">
    <form method="GET" action="{{ route('Articles.index') }}" class="form-inline m-b-15">
      <div class="row">
        <div class="col-md-4 col-sm-6 m-b-10">
          <input type="text" name="q" class="form-control" placeholder="{{ __('Search title or excerpt') }}" value="{{ request('q') }}">
        </div>
        <div class="col-md-2 col-sm-4 m-b-10">
          <button type="submit" class="btn btn-primary">{{ __('Search') }}</button>
          <a href="{{ route('Articles.index') }}" class="btn btn-default">{{ __('Reset') }}</a>
        </div>
      </div>
    </form>
    <div class="card card-transparent">
      <div class="card-header">
        <div class="card-title">{{ __('Table Articles') }}</div>
        <div class="pull-right">
          <input type="text" id="search-table" class="form-control pull-right" placeholder="Search">
        </div>
        <div class="clearfix"></div>
      </div>
      <div class="card-body">
        <table class="table table-hover demo-table-search table-responsive-block" id="tableWithSearch">
          <thead>
            <tr>
              <th>{{ __('No.') }}</th>
              <th>{{ __('Image') }}</th>
              <th>{{ __('Title') }}</th>
              <th>{{ __('Author') }}</th>
              <th>{{ __('Published') }}</th>
              <th class="text-right">{{ __('Edit') }}</th>
              <th class="text-right">{{ __('Delete') }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach($Articles as $a)
            <tr>
              <td class="v-align-middle">{{ $Articles->firstItem() + $loop->index }}</td>
              <td class="v-align-middle">
                @if($a->image)
                <img src="{{ asset($a->image) }}" alt="" width="40" height="40" class="img-thumbnail" onerror="this.style.display='none'">
                @else
                <span class="text-muted">-</span>
                @endif
              </td>
              <td class="v-align-middle semi-bold">{{ Str::limit($a->title, 50) }}</td>
              <td class="v-align-middle">{{ $a->author->fullname ?? $a->author->user_name ?? '-' }}</td>
              <td class="v-align-middle">{{ $a->published_at ? $a->published_at->format('d M Y') : __('Draft') }}</td>
              <td class="v-align-middle text-right">
                <a href="{{ route('Articles.edit', $a->id) }}" class="btn btn-complete btn-cons btn-animated from-left fa fa-edit"><span>{{ __('Edit') }}</span></a>
              </td>
              <td class="v-align-middle text-right">
                <form action="{{ route('Articles.destroy', $a->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('Delete this article?') }}');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-cons btn-animated from-top fa fa-remove"><span>{{ __('Delete') }}</span></button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
        @include('Dashboard.partials.pagination', [
          'paginator' => $Articles,
          'routeName' => 'Articles.index',
          'perPageOptions' => $perPageOptions ?? [10, 25, 50, 100],
          'perPage' => $perPage ?? 10,
        ])
      </div>
    </div>
  </div>
</div>
@endsection
