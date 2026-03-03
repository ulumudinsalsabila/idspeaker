@extends('Dashboard.main')

@section('Dashboard')
<!-- START PAGE CONTENT -->
  @if ($message = Session::get('success'))
  <div class="container-fluid container-fixed-lg">
    <div class="alert alert-success alert-dismissible fade show text-center" role="alert" style="margin-top: 15px;">
      <button type="button" class="close" data-dismiss="alert" aria-label="{{ __('Close') }}">
        <span aria-hidden="true">&times;</span>
      </button>
      <span>{{ $message }}</span>
    </div>
  </div>
  @endif

  @if ($message = Session::get('Delete'))
  <div class="container-fluid container-fixed-lg">
    <div class="alert alert-success alert-dismissible fade show text-center" role="alert" style="margin-top: 15px;">
      <button type="button" class="close" data-dismiss="alert" aria-label="{{ __('Close') }}">
        <span aria-hidden="true">&times;</span>
      </button>
      <span>{{ $message }}</span>
    </div>
  </div>
  @endif

<div class="content">
  <!-- START PAGE COVER -->
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <!-- START BREADCRUMB -->
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard') }}</a></li>
          <li class="breadcrumb-item active">{{ __('Speakers') }}</li>
        </ol>
        <!-- END BREADCRUMB -->
        <div class="container-md-height">
          <div class="row">
            <!-- START card -->
            <div class="card card-transparent">
              <div class="card-body">
                <h3 class="d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-microphone"></i> {{ __('Speakers') }}</span>
                    <a href="{{ route('SpeakerControllers.create') }}" class="btn btn-success btn-tag-rounded">{{ __('Add Speakers') }}</a>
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
        <div class="card-title">{{ __('Table Speakers') }}</div>
        <div class="float-right">
          <div class="col-xs-12">
            <input type="text" id="search-table" class="form-control" placeholder="{{ __('Search Speakers') }}">
          </div>
        </div>
        <div class="clearfix"></div>
      </div>
      <div class="card-body">
        <table class="table table-hover table-responsive" id="tableWithSearch">
            <thead>
                <tr>
                    <th>{{ __('Image') }}</th>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Profession') }}</th>
                    <th>{{ __('Description') }}</th>
                    <th>{{ __('Instagram') }}</th>
                    <th>{{ __('Facebook') }}</th>
                    <th>{{ __('Twitter') }}</th>
                    <th>{{ __('LinkedIn') }}</th>
                    <th>{{ __('Base Price') }}</th>
                    <th class="text-right">{{ __('Edit') }}</th>
                    <th class="text-right">{{ __('Delete') }}</th>
                </tr>
            </thead>
            <tbody>
                <!-- ================================ Speaker Content Start ======================== -->
                @foreach($SpeakerControllers as $Speaker)
                <tr>
                    <td class="v-align-middle semi-bold">
                        <span class="thumbnail-wrapper d48 circul2 inline">
                        @if(isset($Speaker->img_speaker))
                            <img src="{{ asset($Speaker->img_speaker) }}" alt="{{ $Speaker->speaker_name }}" class="img-fluid" width="32" height="32">
                        @else
                            <img src="{{ asset('default-image.jpg') }}" alt="{{ __('No image available') }}" class="img-fluid" width="32" height="32">
                        @endif
                        </span>
                    </td>
                    <td class="v-align-middle semi-bold">
                        <p>{{ Str::limit($Speaker->speaker_name, 50) }}</p>
                    </td>
                    <td class="v-align-middle">{{ Str::limit($Speaker->profession, 50) }}</td>
                    <td class="v-align-middle">{{ Str::limit($Speaker->description, 50) }}</td>
                    <td class="v-align-middle">{{ Str::limit($Speaker->instagram, 50) }}</td>
                    <td class="v-align-middle">{{ Str::limit($Speaker->facebook, 50) }}</td>
                    <td class="v-align-middle">{{ Str::limit($Speaker->twitter, 50) }}</td>
                    <td class="v-align-middle">{{ Str::limit($Speaker->linkedin, 50) }}</td>
                    <td class="v-align-middle">{{ $Speaker->base_price ? 'Rp ' . number_format((int) preg_replace('/\D/', '', $Speaker->base_price), 0, ',', '.') : '-' }}</td>
                    <td class="v-align-middle text-right">
                        <a href="{{ route('SpeakerControllers.edit', $Speaker->slug) }}" class="btn btn-complete btn-cons btn-animated from-left fa fa-edit">
                            <span>{{ __('Edit') }}</span>
                        </a>
                    </td>
                    <td class="v-align-middle text-right">
                        <form action="{{ route('SpeakerControllers.destroy', $Speaker->speaker_id) }}" method="POST" class="d-inline" id="delete-form-{{ $Speaker->speaker_id }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-cons btn-animated from-top fa fa-remove btn-delete-speaker"
                                    data-form-id="delete-form-{{ $Speaker->speaker_id }}"
                                    data-speaker-name="{{ e($Speaker->speaker_name) }}"
                                    data-toggle="modal"
                                    data-target="#deleteSpeakerModal">
                                <span>{{ __('Delete') }}</span>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
                <!-- ================================ SpeakerControllers Content End ======================== -->
            </tbody>
        </table>
        <div class="float-right">
          <!-- ====================== links Content Start ============================ -->
          {{ $SpeakerControllers->links() }}
          <!-- ====================== links Content End ============================ -->
        </div>
      </div>
    </div>
    <!-- END card -->
  </div>
  <!-- END CONTAINER FLUID -->
</div>
<!-- END PAGE CONTENT -->

<!-- Modal Konfirmasi Hapus Speaker (tengah layar) -->
<style>
#deleteSpeakerModal .modal-dialog { margin: 15% auto; }
</style>
<div class="modal fade" id="deleteSpeakerModal" tabindex="-1" role="dialog" aria-labelledby="deleteSpeakerModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteSpeakerModalLabel">
          <i class="fa fa-exclamation-triangle text-warning"></i> {{ __('Konfirmasi Hapus') }}
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body text-center">
        <p class="mb-0" id="deleteSpeakerModalBody">{{ __('Yakin ingin menghapus speaker ini?') }}</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-default" data-dismiss="modal">{{ __('Batal') }}</button>
        <button type="button" class="btn btn-danger" id="deleteSpeakerModalConfirm">
          <i class="fa fa-trash"></i> {{ __('Ya, Hapus') }}
        </button>
      </div>
    </div>
  </div>
</div>

<script>
jQuery(function($) {
  var formIdToSubmit = null;
  $('#deleteSpeakerModal').on('show.bs.modal', function(event) {
    var btn = $(event.relatedTarget);
    formIdToSubmit = btn.data('form-id');
    var name = btn.data('speaker-name') || '';
    var msg = '{{ __("Yakin ingin menghapus speaker") }}: <strong>' + name + '</strong>?';
    $('#deleteSpeakerModalBody').html(msg);
  });
  $('#deleteSpeakerModalConfirm').on('click', function() {
    if (formIdToSubmit && document.getElementById(formIdToSubmit)) {
      document.getElementById(formIdToSubmit).submit();
    }
    $('#deleteSpeakerModal').modal('hide');
  });
});
</script>
@endsection
