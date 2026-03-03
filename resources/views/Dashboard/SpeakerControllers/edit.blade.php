@extends('Dashboard.main')

@section('Dashboard')
<!-- START PAGE CONTENT -->
<div class="content">
  <!-- START PAGE COVER -->
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <!-- START BREADCRUMB -->
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard') }}</a></li>
          <li class="breadcrumb-item"><a href="{{ route('SpeakerControllers.index') }}">{{ __('Speakers') }}</a></li>
          <li class="breadcrumb-item active">{{ __('Edit') }} {{ $Speaker->speaker_name }}</li>
        </ol>
        <!-- END BREADCRUMB -->
        <div class="container-md-height">
          <div class="row">
            <!-- START card -->
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fab fa-speaker-deck"></i> {{ __('Edit') }} {{ $Speaker->speaker_name }}</h3>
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
  <div class="container-fluid container-fixed-lg">
    <!-- START card -->
    <div class="row">
      <div class="col-lg-6">
        <!-- START card -->
        <div class="card card-default">
          <div class="card-header">
            <div class="card-title">
             {{ __('Edit') }}  {{ $Speaker->speaker_name }}
            </div>
          </div>

          @if ($errors->any())
          <div class="pgn-wrapper top-inline" data-position="top">
            <div class="pgn push-on-sidebar-open pgn-bar">
              <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">×</span><span class="sr-only">{{ __('Close') }}</span></button>
                @foreach ($errors->all() as $error)
                {{ $error }}
                @endforeach
              </div>
            </div>
          </div>
          @endif

          <div class="card-body">
            <form action="{{ route('SpeakerControllers.update', $Speaker->slug) }}" method="POST" role="form" enctype="multipart/form-data">
              @csrf
              @method('PATCH')

              <h5 class="text-muted mb-3">{{ __('Profil Dasar') }}</h5>
              <div class="form-group form-group-default required">
                <label for="speaker_name">{{ __('Nama Speaker') }}</label>
                <input type="text" class="form-control @error('speaker_name') is-invalid @enderror" required placeholder="Contoh: Dr. John Doe" id="speaker_name" name="speaker_name" value="{{ old('speaker_name', $Speaker->speaker_name) }}">
                @error('speaker_name')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="form-group form-group-default">
                <label for="email">{{ __('Email') }}</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" placeholder="email@contoh.com" id="email" name="email" value="{{ old('email', $Speaker->email) }}">
                @error('email')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="form-group form-group-default">
                <label for="phone">{{ __('No. Telepon / WhatsApp') }}</label>
                <input type="text" class="form-control @error('phone') is-invalid @enderror" placeholder="08xxxxxxxxxx" id="phone" name="phone" value="{{ old('phone', $Speaker->phone) }}">
                @error('phone')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="form-group form-group-default required">
                <label for="profession">{{ __('Profesi') }}</label>
                <input type="text" class="form-control @error('profession') is-invalid @enderror" required placeholder="Contoh: Motivator, Coach, Trainer" id="profession" name="profession" value="{{ old('profession', $Speaker->profession) }}">
                @error('profession')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="form-group form-group-default">
                <label for="short_bio">{{ __('Tagline / Slogan') }}</label>
                <input type="text" class="form-control @error('short_bio') is-invalid @enderror" placeholder="Satu kalimat singkat tentang speaker" id="short_bio" name="short_bio" value="{{ old('short_bio', $Speaker->short_bio) }}">
                @error('short_bio')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="location">{{ __('Kota / Domisili') }}</label>
                    <input type="text" class="form-control" name="location" id="location" value="{{ old('location', $Speaker->location) }}">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="experience_years">{{ __('Pengalaman (tahun)') }}</label>
                    <input type="text" class="form-control" name="experience_years" id="experience_years" value="{{ old('experience_years', $Speaker->experience_years) }}">
                  </div>
                </div>
              </div>
              <div class="form-group form-group-default">
                <label for="description">{{ __('Deskripsi / Bio Lengkap') }}</label>
                <textarea class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Ceritakan pengalaman, keahlian, dan pencapaian speaker..." id="description" name="description">{{ old('description', $Speaker->description) }}</textarea>
                @error('description')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>

              <h5 class="text-muted mb-3 mt-4">{{ __('Media Sosial & Web') }}</h5>
              <div class="form-group form-group-default">
                <label for="instagram">{{ __('Instagram') }}</label>
                <input type="text" class="form-control @error('instagram') is-invalid @enderror" placeholder="username atau link" id="instagram" name="instagram" value="{{ old('instagram', $Speaker->instagram) }}">
                @error('instagram')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="form-group form-group-default">
                <label for="facebook">{{ __('Facebook') }}</label>
                <input type="text" class="form-control @error('facebook') is-invalid @enderror" placeholder="username atau link" id="facebook" name="facebook" value="{{ old('facebook', $Speaker->facebook) }}">
                @error('facebook')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="form-group form-group-default">
                <label for="twitter">{{ __('Twitter / X') }}</label>
                <input type="text" class="form-control @error('twitter') is-invalid @enderror" placeholder="username atau link" id="twitter" name="twitter" value="{{ old('twitter', $Speaker->twitter) }}">
                @error('twitter')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="form-group form-group-default">
                <label for="linkedin">{{ __('LinkedIn') }}</label>
                <input type="text" class="form-control @error('linkedin') is-invalid @enderror" placeholder="username atau link" id="linkedin" name="linkedin" value="{{ old('linkedin', $Speaker->linkedin) }}">
                @error('linkedin')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="form-group form-group-default">
                <label for="website">{{ __('Website') }}</label>
                <input type="url" class="form-control @error('website') is-invalid @enderror" placeholder="https://..." id="website" name="website" value="{{ old('website', $Speaker->website) }}">
                @error('website')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>

              <h5 class="text-muted mb-3 mt-4">{{ __('Harga & Lainnya') }}</h5>
              <div class="form-group form-group-default">
                <label for="base_price">{{ __('Harga Dasar (Fee)') }}</label>
                <input type="text" class="form-control @error('base_price') is-invalid @enderror" placeholder="Contoh: 5000000" id="base_price" name="base_price" value="{{ old('base_price', $Speaker->base_price) }}">
                @error('base_price')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
              </div>

              <div class="form-group form-group-default">
                <label for="img_speaker">{{ __('Ganti foto (opsional)') }}</label>
                <input type="file" class="form-control" id="img_speaker" name="img_speaker" accept=".jpeg,.jpg,.png,.gif">
                <small class="text-muted">{{ __('Kosongkan jika tidak ingin mengubah foto.') }}</small>
                @error('img_speaker')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
              </div>
              <div class="form-group form-group-default">
                <label for="cv_file">{{ __('Ganti CV (opsional)') }}</label>
                @if($Speaker->cv_path)
                  <p class="small text-muted mb-1">CV saat ini: <a href="{{ asset($Speaker->cv_path) }}" target="_blank">{{ basename($Speaker->cv_path) }}</a></p>
                @endif
                <input type="file" class="form-control" id="cv_file" name="cv_file" accept=".pdf,.doc,.docx">
                @error('cv_file')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
              </div>

              <button class="btn btn-success btn-cons btn-animated from-left fa fa-save pull-right mb-3" type="submit">
                <span>{{ __('Save Speaker') }}</span>
              </button>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card card-default">
          <div class="card-header">
            <div class="card-title">{{ __('Foto Speaker') }}</div>
          </div>
          <div class="card-body">
            @if($Speaker->img_speaker)
              <p class="text-muted small">{{ __('Foto saat ini:') }}</p>
              <img src="{{ asset($Speaker->img_speaker) }}" alt="{{ $Speaker->speaker_name }}" class="img-fluid rounded" style="max-height: 180px;">
            @else
              <p class="text-muted small">{{ __('Belum ada foto.') }}</p>
            @endif
          </div>
        </div>
      </div>
    </div>
    <!-- END card -->
  </div>
  <!-- END CONTAINER FLUID -->
</div>
<!-- END PAGE CONTENT -->
@endsection
