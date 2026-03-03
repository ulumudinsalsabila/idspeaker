@php
  $paginator = $paginator ?? null;
  $routeName = $routeName ?? null;
  $perPageOptions = $perPageOptions ?? [10, 25, 50, 100];
  $perPage = $perPage ?? 10;
@endphp
@if($paginator)
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3">
  <div class="d-flex align-items-center gap-2">
    @if($routeName)
    <label class="mb-0 text-nowrap">{{ __('Per page') }}:</label>
    <form method="GET" action="{{ route($routeName) }}" class="d-inline" id="per-page-form">
      @foreach(request()->except(['page', 'per_page']) as $key => $val)
        @if(is_array($val))
          @foreach($val as $v)
            <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
          @endforeach
        @else
          <input type="hidden" name="{{ $key }}" value="{{ $val }}">
        @endif
      @endforeach
      <input type="hidden" name="page" value="1">
      <select name="per_page" class="form-control form-control-sm d-inline-block" style="width: auto;" onchange="this.form.submit()">
        @foreach($perPageOptions as $opt)
          <option value="{{ $opt }}" {{ $perPage == $opt ? 'selected' : '' }}>{{ $opt }}</option>
        @endforeach
      </select>
    </form>
    @endif
    <span class="text-muted small">
      {{ __('Showing') }} {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} {{ __('of') }} {{ $paginator->total() }}
    </span>
  </div>
  <div class="pagination-wrap">
    {{ $paginator->withQueryString()->links('vendor.pagination.bootstrap-4') }}
  </div>
</div>
@endif
