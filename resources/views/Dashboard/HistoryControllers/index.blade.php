@extends('Dashboard.main')

@section('Dashboard')

<script src="{{ asset('Dashboard/assets/plugins/jquery/jquery-3.2.1.min.js') }}"></script>
<script src="{{ asset('Dashboard/assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('.btn-review').on('click', function() {
            // Ambil data dari row terpilih
            var row = $(this).closest('tr');
            var eventName = row.find('td:nth-child(1)').text();
            var category = row.find('td:nth-child(2)').text();
            var description = row.find('td:nth-child(3)').text();
            var price = row.find('td:nth-child(4)').text();
            var status = row.find('td:nth-child(6)').text();

            // Set data ke dalam modal
            $('#eventName').text(eventName);
            $('#category').text(category);
            $('#description').text(description);
            $('#price').text(price);

            // Atur status
            $('#statusButton').text(status); // Mengisi teks tombol dengan status

            // Cek status untuk mengatur warna
            var statusColor;

            if (status.trim() === 'completed') {
                statusColor = '#4CAF50'; // Hijau
            } else if (status.trim() === 'cancelled') {
                statusColor = '#f44336'; // Merah
            } else if (status.trim() === 'waiting_for_payment') {
                statusColor = '#2196F3'; // Biru
            } else if (status.trim() === 'paid') {
                statusColor = '#0D47A1'; // Biru gelap
            } else if (status.trim() === 'transfered') {
                statusColor = '#FF5722'; // Oranye
            } else if (status.trim() === 'on_process') {
                statusColor = '#FBC02D'; // Kuning
            } else if (status.trim() === 'payment_deadline') {
                statusColor = '#800080'; // Kuning
            } else if (status.trim() === 'requested') {
                statusColor = '#cccccc'; // Abu-abu
            } else {
                statusColor = '#000000'; // Hitam
            }

            // Ubah warna tombol status
            $('#statusButton').css('background-color', statusColor);
            $('#statusButton').css('color', 'white'); // Warna teks putih untuk kontras

            // Tampilkan modal
            $('#historyDetailModal').modal('show');
        });
    });
</script>

<!-- START PAGE CONTENT -->
<!-- ====================== links Roles Content Start =============================================== -->
  @if ($message = Session::get('success'))
  <div class="pgn-wrapper" data-position="top-right">
    <div class="pgn push-on-sidebar-open pgn-flip">
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="{{ __('Close') }}">
          <span aria-hidden="true">&times;</span>
        </button>
        <span>{{ $message }}</span>
      </div>
    </div>
  </div>
  @endif

  @if ($message = Session::get('Delete'))
  <div class="pgn-wrapper" data-position="bottom-right">
    <div class="pgn push-on-sidebar-open pgn-flip">
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="{{ __('Close') }}">
          <span aria-hidden="true">&times;</span>
        </button>
        <span>{{ $message }}</span>
      </div>
    </div>
  </div>
  @endif
<!-- ====================== links Roles Content End =============================================== -->

<div class="content">
  <!-- START PAGE COVER -->
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <!-- START BREADCRUMB -->
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard') }}</a></li>
          <li class="breadcrumb-item active">{{ __('Histories') }}</li>
        </ol>
        <!-- END BREADCRUMB -->
        <div class="container-md-height">
          <div class="row">
            <!-- START card -->
            <div class="card card-transparent">
              <div class="card-body">
                <h3>
                    <i class="fas fa-book"></i> {{ __('Histories') }}
                </h3>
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
  <div class="container-fluid container-fixed-lg bg-white">
    <!-- START card -->
    <div class="card card-transparent">
      <div class="card-header">
        <div class="card-title">{{ __('Table History') }}</div>
        <div class="float-right">
          <div class="col-xs-12">
            <input type="text" id="search-table" class="form-control" placeholder="{{ __('Search Histories') }}">
          </div>
        </div>
        <div class="clearfix"></div>
      </div>
      <div class="card-body">
        <table class="table table-hover table-responsive" id="tableWithSearch">
            <thead>
                <tr>
                    <th>{{ __('No.') }}</th>
                    <th>{{ __('Event Name') }}</th>
                    <th>{{ __('Category') }}</th>
                    <th>{{ __('Description') }}</th>
                    <th>{{ __('Price') }}</th>
                    <th>{{ __('Poster') }}</th>
                    <th class="text-center">{{ __('Status') }}</th>
                    <th class="text-center">{{ __('Action') }}</th>
                </tr>
            </thead>
            <tbody>
                <!-- ================================ History Content Start ======================== -->
                    @foreach($HistoryControllers as $Event)
                    <tr>
                      <td class="v-align-middle">{{ $HistoryControllers->firstItem() + $loop->index }}</td>
                      <td class="v-align-middle semi-bold">{{ Str::limit($Event->event_name, 50) }}</td>
                      <td class="v-align-middle">{{ Str::limit($Event->eventCategory->event_category_name ?? '', 50) }}</td>
                      <td class="v-align-middle">{{ Str::limit($Event->description, 50) }}</td>
                      <td class="v-align-middle">{{ Str::limit($Event->price, 50) }}</td>
                      <td class="v-align-middle semi-bold">
                        <span class="thumbnail-wrapper d48 circul2 inline">
                        @if(isset($Event->event_poster))
                            <img src="{{ asset($Event->event_poster) }}" alt="{{ $Event->event_name }}" class="img-fluid" width="32" height="32">
                        @else
                            <img src="{{ asset('default-image.jpg') }}" alt="{{ __('No image available') }}" class="img-fluid" width="32" height="32">
                        @endif
                        </span>
                    </td>
                    <td class="v-align-middle">
                        @php
                            $statusName = $Event->status?->status_name;
                        @endphp

                        @if ($statusName == 'completed')
                            <button style="background-color: #4CAF50; color: white; padding: 8px 12px; border: none; border-radius: 10px; min-width: 120px; max-width: 120px; text-align: center; white-space: normal; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); font-weight: bold; transition: all 0.3s ease;">
                                {{ Str::limit($statusName, 50) }}
                            </button>
                        @elseif ($statusName == 'cancelled')
                            <button style="background-color: #f44336; color: white; padding: 8px 12px; border: none; border-radius: 10px; min-width: 120px; max-width: 120px; text-align: center; white-space: normal; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); font-weight: bold; transition: all 0.3s ease;">
                                {{ Str::limit($statusName, 50) }}
                            </button>
                        @elseif ($statusName == 'waiting_for_payment')
                            <button style="background-color: #2196F3; color: white; padding: 8px 12px; border: none; border-radius: 10px; min-width: 120px; max-width: 120px; text-align: center; white-space: normal; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); font-weight: bold; transition: all 0.3s ease;">
                                {{ Str::limit($statusName, 50) }}
                            </button>
                        @elseif ($statusName == 'paid')
                            <button style="background-color: #0D47A1; color: white; padding: 8px 12px; border: none; border-radius: 10px; min-width: 120px; max-width: 120px; text-align: center; white-space: normal; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); font-weight: bold; transition: all 0.3s ease;">
                                {{ Str::limit($statusName, 50) }}
                            </button>
                        @elseif ($statusName == 'transfered')
                            <button style="background-color: #FF5722; color: white; padding: 8px 12px; border: none; border-radius: 10px; min-width: 120px; max-width: 120px; text-align: center; white-space: normal; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); font-weight: bold; transition: all 0.3s ease;">
                                {{ Str::limit($statusName, 50) }}
                            </button>
                        @elseif ($statusName == 'on_process')
                            <button style="background-color: #FBC02D; color: white; padding: 8px 12px; border: none; border-radius: 10px; min-width: 120px; max-width: 120px; text-align: center; white-space: normal; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); font-weight: bold; transition: all 0.3s ease;">
                                {{ Str::limit($statusName, 50) }}
                            </button>
                        @elseif ($statusName == 'payment_deadline')
                            <button style="background-color: #800080; color: white; padding: 8px 12px; border: none; border-radius: 10px; min-width: 120px; max-width: 120px; text-align: center; white-space: normal; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); font-weight: bold; transition: all 0.3s ease;">
                                {{ Str::limit($statusName, 50) }}
                            </button>
                        @elseif ($statusName == 'requested')
                            <button style="background-color: #cccccc; color: white; padding: 8px 12px; border: none; border-radius: 10px; min-width: 120px; max-width: 120px; text-align: center; white-space: normal; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); font-weight: bold; transition: all 0.3s ease;">
                                {{ Str::limit($statusName, 50) }}
                            </button>
                        @else
                            <button style="background-color: black; color: white; padding: 8px 12px; border: none; border-radius: 10px; min-width: 120px; max-width: 120px; text-align: center; white-space: normal; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); font-weight: bold; transition: all 0.3s ease;">
                                {{ __('Status Not Available') }}
                            </button>
                        @endif
                    </td>
                    <td class="v-align-middle text-center">
                        <div class="d-flex justify-content-center">
                          <a href="#" class="btn btn-complete btn-cons btn-animated btn-review from-left fa fa-eye mx-2">
                            <span>{{ __('Review') }}</span>
                          </a>
                        </div>
                      </td>
                        {{-- <button class="btn-review" style="background-color: #abadab; color: white; padding: 8px 12px; border: none; border-radius: 10px; min-width: 120px; max-width: 120px; text-align: center; white-space: normal; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); font-weight: bold; transition: all 0.3s ease;">
                            <i class="fas fa-eye"></i> Review
                        </button> --}}
                </tr>
                @endforeach
                <!-- ================================ Historys Content End ======================== -->
            </tbody>
        </table>
        @include('Dashboard.partials.pagination', [
          'paginator' => $HistoryControllers,
          'routeName' => 'HistoryControllers.index',
          'perPageOptions' => $perPageOptions ?? [10, 25, 50, 100],
          'perPage' => $perPage ?? 10,
        ])
      </div>
    </div>
    <!-- END card -->
  </div>
  <!-- END CONTAINER FLUID -->
</div>
<!-- END PAGE CONTENT -->

<!-- Modal -->
<div class="modal fade" id="historyDetailModal" tabindex="-1" role="dialog" aria-labelledby="historyDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content" style="border-radius: 16px; overflow: hidden; box-shadow: 0 10px 20px rgba(0, 0, 0, 0.25);">
            <div class="modal-header" style="background-color: #0056b3; color: white; padding: 25px;">
                <h5 class="modal-title" id="historyDetailModalLabel" style="font-size: 1.75rem; font-weight: 700;">
                    {{ __('History Detail') }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white; font-size: 1.22rem;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 35px; background-color: #fafafa;">
                <table class="table table-borderless" style="font-size: 1.22rem; line-height: 1.8;">
                    <tbody>
                        <tr>
                            <th style="color: #0056b3; width: 30%; text-align: left; font-weight: 600;">{{ __('Event Name') }}</th>
                            <td id="eventName" style="color: #444; font-weight: 500;"></td>
                        </tr>
                        <tr>
                            <th style="color: #0056b3; font-weight: 600;">{{ __('Category') }}</th>
                            <td id="category" style="color: #444; font-weight: 500;"></td>
                        </tr>
                        <tr>
                            <th style="color: #0056b3; font-weight: 600;">{{ __('Description') }}</th>
                            <td id="description" style="color: #444; font-weight: 500;"></td>
                        </tr>
                        <tr>
                            <th style="color: #0056b3; font-weight: 600;">{{ __('Price') }}</th>
                            <td id="price" style="color: #444; font-weight: 500;"></td>
                        </tr>
                        <tr>
                            <th style="color: #0056b3; font-weight: 600;">{{ __('Poster') }}</th>
                            <td class="v-align-middle semi-bold">
                                <span class="thumbnail-wrapper d48 circul2 inline">
                                    @if(isset($Event->img_poster))
                                        <img src="{{ asset($Event->img_poster) }}"
                                             alt="{{ $Event->event_name }}"
                                             class="img-fluid image-preview"
                                             style="max-width: 150px; max-height: 200px; object-fit: cover; cursor: pointer;"
                                             data-bs-toggle="modal"
                                             data-bs-target="#imageModal"
                                             data-image="{{ asset($Event->img_poster) }}">
                                    @else
                                        <img src="{{ asset('default-image.jpg') }}"
                                             alt="{{ __('No image available') }}"
                                             class="img-fluid image-preview"
                                             style="max-width: 150px; max-height: 200px; object-fit: cover; cursor: pointer;"
                                             data-bs-toggle="modal"
                                             data-bs-target="#imageModal"
                                             data-image="{{ asset('default-image.jpg') }}">
                                    @endif
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th style="color: #0056b3; font-weight: 600;">{{ __('Status') }}</th>
                            <td>
                                <button id="statusButton" style="padding: 8px 15px; border: none; border-radius: 8px; font-size: 0.95rem; font-weight: bold; text-transform: uppercase; background-color: #28a745; color: white; transition: all 0.3s ease;">
                                    {{ __('Status Text') }}
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer" style="background-color: #e9ecef; padding: 20px;">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px; padding: 10px 20px; font-size: 1.22rem;">{{ __('Close') }}</button>
            </div>
        </div>
    </div>
</div>



@endsection
