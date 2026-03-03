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
          <li class="breadcrumb-item active">{{ __('Testimonials') }}</li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fas fa-quote-right"></i> {{ __('Testimonials') }} <a href="{{ route('Testimonials.create') }}" class="btn btn-tag btn-success btn-tag-rounded">{{ __('Add Testimonial') }}</a></h3>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid container-fixed-lg bg-white">
    <div class="card card-transparent">
      <div class="card-header">
        <div class="card-title">{{ __('Table Testimonials') }}</div>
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
              <th>{{ __('Photo') }}</th>
              <th>{{ __('Name') }}</th>
              <th>{{ __('Role') }}</th>
              <th>{{ __('Quote') }}</th>
              <th class="text-right">{{ __('Edit') }}</th>
              <th class="text-right">{{ __('Delete') }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach($Testimonials as $t)
            <tr>
              <td class="v-align-middle">{{ $Testimonials->firstItem() + $loop->index }}</td>
              <td class="v-align-middle">
                @if($t->image)
                <img src="{{ asset($t->image) }}" alt="" width="40" height="40" class="img-thumbnail" onerror="this.style.display='none'">
                @else
                <span class="text-muted">-</span>
                @endif
              </td>
              <td class="v-align-middle semi-bold">{{ $t->name }}</td>
              <td class="v-align-middle">{{ $t->role }}</td>
              <td class="v-align-middle">{{ Str::limit($t->quote, 50) }}</td>
              <td class="v-align-middle text-right">
                <a href="{{ route('Testimonials.edit', $t->id) }}" class="btn btn-complete btn-cons btn-animated from-left fa fa-edit"><span>{{ __('Edit') }}</span></a>
              </td>
              <td class="v-align-middle text-right">
                <form action="{{ route('Testimonials.destroy', $t->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('Delete this testimonial?') }}');">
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
          'paginator' => $Testimonials,
          'routeName' => 'Testimonials.index',
          'perPageOptions' => $perPageOptions ?? [10, 25, 50, 100],
          'perPage' => $perPage ?? 10,
        ])
      </div>
    </div>
  </div>
</div>
@endsection
