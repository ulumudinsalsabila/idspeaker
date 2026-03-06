@extends('Dashboard.main')

@section('Dashboard')

<script src="{{ asset('Dashboard/assets/plugins/jquery/jquery-3.2.1.min.js') }}"></script>
<script src="{{ asset('Dashboard/assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
<script>
    $(document).ready(function() {
        // View reservation detail in modal (content same as email)
$(document).on('click', '.btn-view-reservation', function(e) {
    e.preventDefault();
    var id = $(this).data('event-id');
    var $modal = $('#reservationDetailModal');
    var $body = $modal.find('.modal-body');
    $modal.data('event-id', id);
    $body.html('<div class="text-center py-5"><span class="fa fa-spinner fa-spin fa-2x"></span><p class="mt-2">' + '{{ __("Loading...") }}' + '</p></div>');
    $('#modal-footer-wa').empty();
    $modal.modal('show');
    $.get('{{ route("Reservations.detail", ["id" => "__ID__"]) }}'.replace('__ID__', id))
        .done(function(html) {
            $body.html(html);
            var $wa = $body.find('#reservation-wa-url');
            var url = $wa.length ? ($wa.attr('data-url') || $wa.data('url')) : '';
            if (url) {
                $('#modal-footer-wa').html('<a href="' + url + '" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm">{{ __("Kontak WhatsApp") }}</a>');
            } else {
                $('#modal-footer-wa').empty();
            }
            // Tombol Approve/Completed/Reject dari partial (Blade if/else)
            var $actions = $body.find('#reservation-modal-footer-actions');
            if ($actions.length) {
                $('#modal-footer-actions').html($actions.html());
            } else {
                $('#modal-footer-actions').empty();
            }
        })
        .fail(function() {
            $body.html('<p class="text-danger">' + '{{ __("Failed to load detail.") }}' + '</p>');
        });
});
// Approve reservation from modal
$(document).on('click', '#reservationDetailModal .btn-approve-reservation', function(e) {
    e.preventDefault();
    var id = $('#reservationDetailModal').data('event-id');
    if (!id) return;
    var $btn = $(this);
    var originalHtml = $btn.html();
    var loadingHtml = '<i class="fa fa-spinner fa-spin"></i> {{ __("Loading...") }}';
    $btn.prop('disabled', true).html(loadingHtml);
    var url = '{{ route("Reservations.approve", ["id" => "__ID__"]) }}'.replace('__ID__', id);
    $.ajax({ url: url, method: 'POST', data: { _token: '{{ csrf_token() }}' } })
        .done(function() { $('#reservationDetailModal').modal('hide'); location.reload(); })
        .fail(function() {
            $btn.prop('disabled', false).html(originalHtml);
            alert('{{ __("Failed to approve.") }}');
        });
});
// Reject reservation from modal
$(document).on('click', '#reservationDetailModal .btn-reject-reservation', function(e) {
    e.preventDefault();
    var id = $('#reservationDetailModal').data('event-id');
    if (!id) return;
    if (!confirm('{{ __("Are you sure you want to reject this reservation?") }}')) return;
    var $btn = $(this);
    var originalHtml = $btn.html();
    var loadingHtml = '<i class="fa fa-spinner fa-spin"></i> {{ __("Loading...") }}';
    $btn.prop('disabled', true).html(loadingHtml);
    var url = '{{ route("Reservations.reject", ["id" => "__ID__"]) }}'.replace('__ID__', id);
    $.ajax({ url: url, method: 'POST', data: { _token: '{{ csrf_token() }}' } })
        .done(function() { $('#reservationDetailModal').modal('hide'); location.reload(); })
        .fail(function() {
            $btn.prop('disabled', false).html(originalHtml);
            alert('{{ __("Failed to reject.") }}');
        });
});
// Completed (saat status sudah On Process)
$(document).on('click', '#reservationDetailModal .btn-complete-reservation', function(e) {
    e.preventDefault();
    var id = $('#reservationDetailModal').data('event-id');
    if (!id) return;
    var $btn = $(this);
    var originalHtml = $btn.html();
    var loadingHtml = '<i class="fa fa-spinner fa-spin"></i> {{ __("Loading...") }}';
    $btn.prop('disabled', true).html(loadingHtml);
    var url = '{{ route("Reservations.complete", ["id" => "__ID__"]) }}'.replace('__ID__', id);
    $.ajax({ url: url, method: 'POST', data: { _token: '{{ csrf_token() }}' } })
        .done(function() { $('#reservationDetailModal').modal('hide'); location.reload(); })
        .fail(function() {
            $btn.prop('disabled', false).html(originalHtml);
            alert('{{ __("Failed to complete.") }}');
        });
});

$('.btn-review').on('click', function() {
            // Ambil data dari row terpilih
            var row = $(this).closest('tr');
            var eventName = row.find('td:nth-child(1)').text();
            var speaker = row.find('td:nth-child(2)').text();
            var replacementSpeakers = row.find('td:nth-child(3)').text();
            var topic = row.find('td:nth-child(4)').text();
            var description = row.find('td:nth-child(5)').text();
            var category = row.find('td:nth-child(6)').text();
            var type = row.find('td:nth-child(7)').text();
            var date = row.find('td:nth-child(8)').text();
            var time = row.find('td:nth-child(9)').text();
            var address = row.find('td:nth-child(10)').text();
            var status = row.find('td:nth-child(11)').text();

            // Set data ke dalam modal
            $('#eventName').text(eventName);
            $('#speakerName').text(speaker);
            $('#replacementSpeakers').text(replacementSpeakers);
            $('#topic').text(topic);
            $('#description').text(description);
            $('#category').text(category);
            $('#type').text(type);
            $('#date').text(date);
            $('#time').text(time);
            $('#address').text(address);

            // Atur status
            $('#statusButton').text(status); // Mengisi teks tombol dengan status

            // Cek status untuk mengatur warna
            var statusColor;
            console.log("Status: ", status); // Debugging log

            if (status.trim() === 'Complate') {
                statusColor = '#4CAF50'; // Hijau
            } else if (status.trim() === 'Cancelled') {
                statusColor = '#f44336'; // Merah
            } else if (status.trim() === 'Soon') {
                statusColor = '#2196F3'; // Biru
              } else if (status.trim() === 'Paid') {
                statusColor = '#0D47A1';
            } else if (status.trim() === 'Transfered') {
                statusColor = '#FF5722';
            } else if (status.trim() === 'On Progress') {
                statusColor = '#FBC02D';
            } else {
                statusColor = '#cccccc'; // Abu-abu
            }

            // Ubah warna tombol status
            $('#statusButton').css('background-color', statusColor);
            $('#statusButton').css('color', 'white'); // Warna teks putih untuk kontras

            // Tampilkan modal
            $('#historyDetailModal').modal('show');
        });
    });
</script>

<div class="content">
  <!-- START PAGE COVER -->
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <!-- START BREADCRUMB -->
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard') }}</a></li>
          <li class="breadcrumb-item active">{{ __('Reservations') }}</li>
        </ol>
        <!-- END BREADCRUMB -->
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="far fa-calendar-alt"></i> {{ __('Reservations') }}
                  <a href="{{ route('Reservations.create') }}" class="btn btn-tag btn-success btn-tag-rounded">{{ __('Add Reservation') }}</a>
                </h3>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- END PAGE COVER -->

  <div class="container-fluid bg-white px-4 pb-4">
    <form method="GET" action="{{ route('Reservations.index') }}" class="m-b-15">
      <div class="row align-items-end">
        <div class="col-md-2 col-sm-4 m-b-10">
          <label class="control-label">{{ __('Status') }}</label>
          <select name="status_id" class="form-control">
            <option value="">{{ __('All') }}</option>
            @isset($Statuses)
            @foreach($Statuses as $s)
            <option value="{{ $s->status_id }}" {{ request('status_id') == $s->status_id ? 'selected' : '' }}>{{ $s->status_name }}</option>
            @endforeach
            @endisset
          </select>
        </div>
        <div class="col-md-2 col-sm-4 m-b-10">
          <label class="control-label">{{ __('From date') }}</label>
          <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        </div>
        <div class="col-md-2 col-sm-4 m-b-10">
          <label class="control-label">{{ __('To date') }}</label>
          <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
        </div>
        <div class="col-md-2 col-sm-4 m-b-10">
          <button type="submit" class="btn btn-primary">{{ __('Filter') }}</button>
          <a href="{{ route('Reservations.index') }}" class="btn btn-default">{{ __('Reset') }}</a>
        </div>
        <div class="col-md-2 col-sm-4 m-b-10">
          <a href="{{ route('Reservations.index', array_merge(request()->only(['status_id','date_from','date_to','per_page']), ['export' => 'csv'])) }}" class="btn btn-success">{{ __('Export CSV') }}</a>
        </div>
      </div>
    </form>
    <div class="card card-transparent">
      <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2 py-3">
        <h5 class="card-title mb-0">{{ __('Table Reservations') }}</h5>
        <div style="min-width: 220px; max-width: 320px;">
          <input type="text" id="search-table" class="form-control" placeholder="Search">
        </div>
      </div>

      <div class="card-body p-0">
        <div class="table-responsive">
          <style>
            #tableWithSearch .status-badge.status-on-progress { background-color: #FBC02D !important; color: #333 !important; border: none; }
            #tableWithSearch .status-badge.status-requested { background-color: #2196F3 !important; color: #fff !important; border: none; }
            #tableWithSearch .status-badge.status-completed { background-color: #4CAF50 !important; color: #fff !important; border: none; }
            #tableWithSearch .status-badge.status-cancelled { background-color: #f44336 !important; color: #fff !important; border: none; }
            #tableWithSearch .status-badge.status-paid { background-color: #0D47A1 !important; color: #fff !important; border: none; }
            #tableWithSearch .status-badge.status-transfered { background-color: #FF5722 !important; color: #fff !important; border: none; }
            #tableWithSearch .status-badge.status-waiting { background-color: #9C27B0 !important; color: #fff !important; border: none; }
            #tableWithSearch .status-badge.status-default { background-color: #9e9e9e !important; color: #fff !important; border: none; }
            /* Sama untuk badge status di modal detail */
            #reservationDetailModal .status-badge.status-on-progress { background-color: #FBC02D !important; color: #333 !important; border: none; }
            #reservationDetailModal .status-badge.status-requested { background-color: #2196F3 !important; color: #fff !important; border: none; }
            #reservationDetailModal .status-badge.status-completed { background-color: #4CAF50 !important; color: #fff !important; border: none; }
            #reservationDetailModal .status-badge.status-cancelled { background-color: #f44336 !important; color: #fff !important; border: none; }
            #reservationDetailModal .status-badge.status-paid { background-color: #0D47A1 !important; color: #fff !important; border: none; }
            #reservationDetailModal .status-badge.status-transfered { background-color: #FF5722 !important; color: #fff !important; border: none; }
            #reservationDetailModal .status-badge.status-waiting { background-color: #9C27B0 !important; color: #fff !important; border: none; }
            #reservationDetailModal .status-badge.status-default { background-color: #9e9e9e !important; color: #fff !important; border: none; }
          </style>
          <table class="table table-hover demo-table-search mb-0 w-100" id="tableWithSearch" style="table-layout: auto; width: 100%;">
            <thead>
              <tr>
                <th>{{ __('No.') }}</th>
                <th>{{ __('Event Name') }}</th>
                <th>{{ __('Category') }}</th>
                <th>{{ __('Description') }}</th>
                <th>{{ __('Status') }}</th>
                <th class="text-center" style="width: 1%; white-space: nowrap;">{{ __('Action') }}</th>
              </tr>
            </thead>
            <tbody>
            @foreach($Reservations as $Reservation)
            <tr>
              <td class="v-align-middle">{{ $Reservations->firstItem() + $loop->index }}</td>
              <td class="v-align-middle semi-bold">
                <p>{{ $Reservation->event_name }}</p>
              </td>
              <td class="v-align-middle semi-bold">
                <p>{{ $Reservation->eventCategory?->event_category_name ?? '-' }}</p>
              </td>
              <td class="v-align-middle semi-bold" style="overflow: hidden; text-overflow: ellipsis;" title="{{ $Reservation->description }}">
                <p class="mb-0" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ Str::limit($Reservation->description, 50) }}</p>
              </td>
              <td class="v-align-middle">
                @php
                  $statusDisplay = \App\Services\StatusService::getDisplayForStatus($Reservation->status);
                  $statusStyles = [
                    'status-on-progress' => 'background-color:#FBC02D !important;color:#333 !important;',
                    'status-requested' => 'background-color:#2196F3 !important;color:#fff !important;',
                    'status-completed' => 'background-color:#4CAF50 !important;color:#fff !important;',
                    'status-cancelled' => 'background-color:#f44336 !important;color:#fff !important;',
                    'status-paid' => 'background-color:#0D47A1 !important;color:#fff !important;',
                    'status-transfered' => 'background-color:#FF5722 !important;color:#fff !important;',
                    'status-waiting' => 'background-color:#9C27B0 !important;color:#fff !important;',
                    'status-default' => 'background-color:#9e9e9e !important;color:#fff !important;',
                  ];
                  $statusStyle = $statusStyles[$statusDisplay['class']] ?? $statusStyles['status-default'];
                @endphp
                <span class="badge status-badge d-inline-block px-2 py-1 {{ $statusDisplay['class'] }}" style="{{ $statusStyle }}">{{ $statusDisplay['label'] }}</span>
             </td>
              <td class="v-align-middle text-center">
                <a href="#" class="btn btn-complete btn-cons btn-animated from-left fa fa-eye btn-view-reservation" data-event-id="{{ $Reservation->event_id }}" title="{{ __('View') }}">
                    <span>{{ __('View') }}</span>
                </a>
            </td>
              {{-- <td class="v-align-middle text-right">
                <a href="{{ route('Reservations.edit', $Reservation->slug) }}" class="btn btn-complete btn-cons btn-animated from-left fa fa-edit">
                  <span>{{ __('Edit') }}</span>
                </a>
              </td>
              <td class="v-align-middle text-right">
                <form action="{{ route('Reservations.destroy', $Reservation->id) }}" method="POST" class="displayinline-block">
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
        </div>
        @include('Dashboard.partials.pagination', [
          'paginator' => $Reservations,
          'routeName' => 'Reservations.index',
          'perPageOptions' => $perPageOptions ?? [10, 25, 50, 100],
          'perPage' => $perPage ?? 10,
        ])
      </div>
    </div>
  </div>
</div>

{{-- Modal: Reservation detail (content same as email), full width, Approve/Reject --}}
<div class="modal fade" id="reservationDetailModal" tabindex="-1" role="dialog" aria-labelledby="reservationDetailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document" style="max-width: 720px;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="reservationDetailModalLabel">{{ __('Detail Reservasi') }}</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="text-center py-4 text-muted">{{ __('Klik View pada baris untuk melihat detail.') }}</div>
      </div>
      <div class="modal-footer">
        <span id="modal-footer-wa" class="mr-auto"></span>
        <div id="modal-footer-actions"></div>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Tutup') }}</button>
      </div>
    </div>
  </div>
</div>
@endsection
