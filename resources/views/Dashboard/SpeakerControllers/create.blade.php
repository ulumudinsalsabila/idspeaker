@extends('Dashboard.main')

@section('Dashboard')
<div class="content">
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard') }}</a></li>
          <li class="breadcrumb-item"><a href="{{ route('SpeakerControllers.index') }}">{{ __('Speakers') }}</a></li>
          <li class="breadcrumb-item active">{{ __('Tambah Speaker') }}</li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fab fa-speaker-deck"></i> {{ __('Tambah Speaker Baru') }}</h3>
                <p class="text-muted mb-0">{{ __('Isi data di bawah. Field bertanda * wajib diisi.') }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid container-fixed-lg">
    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
      <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span></button>
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif

    <form action="{{ route('SpeakerControllers.store') }}" method="POST" enctype="multipart/form-data" id="speaker-create-form">
      @csrf
      <input type="hidden" name="user_id" value="{{ Auth::user()->user_id }}">

      <div class="row">
        <!-- Kolom kiri: Foto & CV -->
        <div class="col-lg-4 col-md-12">
          <div class="card card-default mb-3">
            <div class="card-header">
              <div class="card-title">{{ __('Foto & Dokumen') }}</div>
            </div>
            <div class="card-body">
              <div class="form-group">
                <label for="img_speaker">{{ __('Foto Profil') }} <small class="text-muted">(opsional)</small></label>
                <input type="file" class="form-control" id="img_speaker" name="img_speaker" accept=".jpeg,.jpg,.png,.gif">
                <small class="text-muted">JPG, PNG atau GIF. Max 5MB.</small>
                @error('img_speaker')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
              </div>
              <hr>
              <div class="form-group mb-0">
                <label for="cv_file">{{ __('Upload CV / Resume') }} <small class="text-muted">(opsional)</small></label>
                <input type="file" class="form-control" id="cv_file" name="cv_file" accept=".pdf,.doc,.docx">
                <small class="text-muted">PDF, DOC atau DOCX. Untuk portofolio speaker.</small>
                @error('cv_file')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
              </div>
            </div>
          </div>
        </div>

        <!-- Kolom kanan: Form utama -->
        <div class="col-lg-8 col-md-12">
          <!-- Profil Dasar -->
          <div class="card card-default mb-3">
            <div class="card-header">
              <div class="card-title">{{ __('Profil Dasar') }}</div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group form-group-default required">
                    <label for="speaker_name">{{ __('Nama Lengkap') }} *</label>
                    <input type="text" class="form-control @error('speaker_name') is-invalid @enderror" required name="speaker_name" id="speaker_name" placeholder="Contoh: Dr. John Doe" value="{{ old('speaker_name') }}">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-group-default required">
                    <label for="profession">{{ __('Profesi') }} *</label>
                    <input type="text" class="form-control @error('profession') is-invalid @enderror" required name="profession" id="profession" placeholder="Contoh: Motivator, Coach" value="{{ old('profession') }}">
                  </div>
                </div>
              </div>
              <div class="form-group form-group-default">
                <label for="short_bio">{{ __('Tagline / Slogan') }}</label>
                <input type="text" class="form-control" name="short_bio" id="short_bio" placeholder="Satu kalimat singkat tentang speaker" value="{{ old('short_bio') }}">
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="location">{{ __('Kota / Domisili') }}</label>
                    <input type="text" class="form-control" name="location" id="location" placeholder="Contoh: Jakarta" value="{{ old('location') }}">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="experience_years">{{ __('Pengalaman (tahun)') }}</label>
                    <input type="text" class="form-control" name="experience_years" id="experience_years" placeholder="Contoh: 10+ atau 5 tahun" value="{{ old('experience_years') }}">
                  </div>
                </div>
              </div>
              <div class="form-group form-group-default">
                <label for="description">{{ __('Bio / Deskripsi Lengkap') }}</label>
                <textarea class="form-control" name="description" id="description" rows="4" placeholder="Pengalaman, keahlian, pencapaian, dan hal lain yang relevan...">{{ old('description') }}</textarea>
              </div>
            </div>
          </div>

          <!-- Kontak -->
          <div class="card card-default mb-3">
            <div class="card-header">
              <div class="card-title">{{ __('Kontak') }}</div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-4">
                  <div class="form-group form-group-default">
                    <label for="email">{{ __('Email') }}</label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="email@contoh.com" value="{{ old('email') }}">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group form-group-default">
                    <label for="phone">{{ __('Telepon / WA') }}</label>
                    <input type="text" class="form-control" name="phone" id="phone" placeholder="08xxxxxxxxxx" value="{{ old('phone') }}">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group form-group-default">
                    <label for="website">{{ __('Website') }}</label>
                    <input type="url" class="form-control" name="website" id="website" placeholder="https://..." value="{{ old('website') }}">
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Media Sosial -->
          <div class="card card-default mb-3">
            <div class="card-header">
              <div class="card-title">{{ __('Media Sosial') }}</div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="instagram">{{ __('Instagram') }}</label>
                    <input type="text" class="form-control" name="instagram" id="instagram" placeholder="username atau link" value="{{ old('instagram') }}">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="facebook">{{ __('Facebook') }}</label>
                    <input type="text" class="form-control" name="facebook" id="facebook" placeholder="username atau link" value="{{ old('facebook') }}">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="twitter">{{ __('Twitter / X') }}</label>
                    <input type="text" class="form-control" name="twitter" id="twitter" placeholder="username atau link" value="{{ old('twitter') }}">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="linkedin">{{ __('LinkedIn') }}</label>
                    <input type="text" class="form-control" name="linkedin" id="linkedin" placeholder="username atau link" value="{{ old('linkedin') }}">
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Harga -->
          <div class="card card-default mb-3">
            <div class="card-header">
              <div class="card-title">{{ __('Harga & Fee') }}</div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="base_price">{{ __('Harga Dasar (Fee)') }}</label>
                    <input type="text" class="form-control" name="base_price" id="base_price" placeholder="Contoh: 5000000 atau Rp 5.000.000" value="{{ old('base_price') }}">
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="mb-4">
            <button type="submit" class="btn btn-success btn-lg">
              <i class="fa fa-save"></i> {{ __('Simpan Speaker') }}
            </button>
            <a href="{{ route('SpeakerControllers.index') }}" class="btn btn-default btn-lg">{{ __('Batal') }}</a>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection
