@extends('Dashboard.main')

@section('Dashboard')
<div class="content">
  <!-- START PAGE COVER -->
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <!-- START BREADCRUMB -->
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard') }}</a></li>
          <li class="breadcrumb-item active">{{ __('Categories') }}</li>
        </ol>
        <!-- END BREADCRUMB -->
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fa fa-archive"></i> {{ __('Categories') }}
                  <a href="{{ route('Categories.create') }}" class="btn btn-tag btn-success btn-tag-rounded">{{ __('Add Category') }}</a>
                </h3>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- END PAGE COVER -->

  <div class="container-fluid container-fixed-lg bg-white">
    <div class="card card-transparent">
      <div class="card-header">
        <div class="card-title">{{ __('Table Categories') }}</div>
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
              <th>{{ __('Title') }}</th>
              <th>{{ __('Description') }}</th>
              <th class="text-center">{{ __('Action') }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach($Categories as $Category)
            <tr>
              <td class="v-align-middle">{{ $Categories->firstItem() + $loop->index }}</td>
              <td class="v-align-middle semi-bold">
                <p>{{ $Category->Title_en }}</p>
              </td>
              <td class="v-align-middle semi-bold">
                <p>{{ Str::limit($Category->body_en, 50) }}</p>
              </td>
              <td class="v-align-middle text-center">
                <div class="d-flex justify-content-center">
                    <a href="{{ route('Categories.edit', $Category->slug) }}" class="btn btn-complete btn-cons btn-animated from-left fa fa-edit mx-2">
                        <span>{{ __('Edit') }}</span>
                    </a>
                    <form action="{{ route('Categories.destroy', $Category->id) }}" method="POST" class="d-inline mx-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-cons btn-animated from-top fa fa-remove" onclick="return confirm('{{ __('Are you sure you want to delete this item?') }}');">
                            <span>{{ __('Delete') }}</span>
                        </button>
                    </form>
                </div>
            </td>
              {{-- <td class="v-align-middle text-right">
                <a href="{{ route('Categories.edit', $Category->slug) }}" class="btn btn-complete btn-cons btn-animated from-left fa fa-edit">
                  <span>{{ __('Edit') }}</span>
                </a>
              </td>
              <td class="v-align-middle text-right">
                <form action="{{ route('Categories.destroy', $Category->id) }}" method="POST" class="displayinline-block">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-cons btn-animated from-top fa fa-remove">
                    <span>{{ __('Delete') }}</span>
                  </button>
                </form>
              </td> --}}
            </tr>
            @endforeach
          </tbody>
        </table>
        @include('Dashboard.partials.pagination', [
          'paginator' => $Categories,
          'routeName' => 'Categories.index',
          'perPageOptions' => $perPageOptions ?? [10, 25, 50, 100],
          'perPage' => $perPage ?? 10,
        ])
      </div>
    </div>
  </div>
</div>
@endsection
