@extends('Dashboard.main')

@section('Dashboard')
@php
  $isEdit = isset($Speaker) && $Speaker;
  $speaker = $Speaker ?? null;
@endphp
<div class="content">
  <div class="jumbotron page-cover" data-pages="parallax">
    <div class="container-fluid container-fixed-lg">
      <div class="inner">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('admin') }}">{{ __('Dashboard') }}</a></li>
          <li class="breadcrumb-item"><a href="{{ route('SpeakerControllers.index') }}">{{ __('Speakers') }}</a></li>
          <li class="breadcrumb-item active">{{ $isEdit ? __('Edit') . ': ' . $speaker->speaker_name : __('Tambah Speaker') }}</li>
        </ol>
        <div class="container-md-height">
          <div class="row">
            <div class="card card-transparent">
              <div class="card-body">
                <h3><i class="fab fa-speaker-deck"></i> {{ $isEdit ? __('Edit Speaker') : __('Tambah Speaker Baru') }}</h3>
                <p class="text-muted mb-0">{{ $isEdit ? __('Perbarui data speaker di bawah.') : __('Isi data di bawah. Field bertanda * wajib diisi.') }}</p>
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

    <form action="{{ $isEdit ? route('SpeakerControllers.update', $speaker->slug) : route('SpeakerControllers.store') }}" method="POST" enctype="multipart/form-data" id="speaker-form">
      @csrf
      @if($isEdit) @method('PATCH') @endif
      <input type="hidden" name="user_id" value="{{ Auth::user()->user_id }}">

      <div class="row">
        <!-- Kolom kiri: Foto & CV -->
        <div class="col-lg-4 col-md-12">
          <div class="card card-default mb-3">
            <div class="card-header">
              <div class="card-title">{{ __('Foto & Dokumen') }}</div>
            </div>
            <div class="card-body">
              @if($isEdit && $speaker->img_speaker)
                <p class="text-muted small mb-2">{{ __('Foto saat ini:') }}</p>
                <img src="{{ asset($speaker->img_speaker) }}" alt="{{ $speaker->speaker_name }}" class="img-fluid rounded mb-3" style="max-height: 140px;">
              @endif
              <div class="form-group">
                <label for="img_speaker">{{ $isEdit ? __('Ganti foto') : __('Foto Profil') }} <small class="text-muted">(opsional)</small></label>
                <input type="file" class="form-control" id="img_speaker" name="img_speaker" accept=".jpeg,.jpg,.png,.gif">
                <small class="text-muted">JPG, PNG atau GIF. {{ $isEdit ? __('Kosongkan jika tidak mengubah.') : 'Max 5MB.' }}</small>
                @error('img_speaker')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
              </div>
              <hr>
              @if($isEdit && $speaker->cv_path)
                <p class="small text-muted mb-1">{{ __('CV saat ini:') }} <a href="{{ asset($speaker->cv_path) }}" target="_blank">{{ basename($speaker->cv_path) }}</a></p>
              @endif
              <div class="form-group mb-0">
                <label for="cv_file">{{ $isEdit ? __('Ganti CV') : __('Upload CV / Resume') }} <small class="text-muted">(opsional)</small></label>
                <input type="file" class="form-control" id="cv_file" name="cv_file" accept=".pdf,.doc,.docx">
                <small class="text-muted">PDF, DOC atau DOCX.</small>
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
                    <input type="text" class="form-control @error('speaker_name') is-invalid @enderror" required name="speaker_name" id="speaker_name" placeholder="Contoh: Dr. John Doe" value="{{ old('speaker_name', $speaker->speaker_name ?? '') }}">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-group-default required">
                    <label for="profession">{{ __('Profesi') }} *</label>
                    <input type="text" class="form-control @error('profession') is-invalid @enderror" required name="profession" id="profession" placeholder="Contoh: Motivator, Coach" value="{{ old('profession', $speaker->profession ?? '') }}">
                  </div>
                </div>
              </div>
              <div class="form-group form-group-default">
                <label for="short_bio">{{ __('Tagline / Slogan') }}</label>
                <input type="text" class="form-control" name="short_bio" id="short_bio" placeholder="Satu kalimat singkat tentang speaker" value="{{ old('short_bio', $speaker->short_bio ?? '') }}">
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="location">{{ __('Kota / Domisili') }}</label>
                    <input type="text" class="form-control" name="location" id="location" placeholder="Contoh: Jakarta" value="{{ old('location', $speaker->location ?? '') }}">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="experience_years">{{ __('Pengalaman (tahun)') }}</label>
                    <input type="text" class="form-control" name="experience_years" id="experience_years" placeholder="Contoh: 10+ atau 5 tahun" value="{{ old('experience_years', $speaker->experience_years ?? '') }}">
                  </div>
                </div>
              </div>
              <div class="form-group form-group-default">
                <label for="summernote">{{ __('Bio / Deskripsi Lengkap') }}</label>
                <div class="summernote-wrapper">
                  <textarea class="form-control @error('description') is-invalid @enderror" id="summernote" name="description" rows="4" placeholder="Pengalaman, keahlian, pencapaian...">{!! old('description', $speaker->description ?? '') !!}</textarea>
                </div>
                @error('description') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                <small class="text-muted">{{ __('Anda bisa pakai bold, list, dan link. Sama seperti deskripsi package.') }}</small>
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
                    <input type="email" class="form-control" name="email" id="email" placeholder="email@contoh.com" value="{{ old('email', $speaker->email ?? '') }}">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group form-group-default">
                    <label for="phone">{{ __('Telepon / WA') }}</label>
                    <input type="text" class="form-control" name="phone" id="phone" placeholder="628xxxxxxxxxx (maks. 20 digit)" maxlength="50" value="{{ old('phone', $speaker->phone ?? '') }}">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group form-group-default">
                    <label for="website">{{ __('Website') }}</label>
                    <input type="url" class="form-control" name="website" id="website" placeholder="https://..." value="{{ old('website', $speaker->website ?? '') }}">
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
                    <input type="text" class="form-control" name="instagram" id="instagram" placeholder="username atau link" value="{{ old('instagram', $speaker->instagram ?? '') }}">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="facebook">{{ __('Facebook') }}</label>
                    <input type="text" class="form-control" name="facebook" id="facebook" placeholder="username atau link" value="{{ old('facebook', $speaker->facebook ?? '') }}">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="twitter">{{ __('Twitter / X') }}</label>
                    <input type="text" class="form-control" name="twitter" id="twitter" placeholder="username atau link" value="{{ old('twitter', $speaker->twitter ?? '') }}">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="linkedin">{{ __('LinkedIn') }}</label>
                    <input type="text" class="form-control" name="linkedin" id="linkedin" placeholder="username atau link" value="{{ old('linkedin', $speaker->linkedin ?? '') }}">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-group-default">
                    <label for="youtube">{{ __('YouTube') }}</label>
                    <input type="text" class="form-control" name="youtube" id="youtube" placeholder="channel atau link" value="{{ old('youtube', $speaker->youtube ?? '') }}">
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Topik / Bidang Keahlian -->
          <div class="card card-default mb-3">
            <div class="card-header">
              <div class="card-title">{{ __('Topik / Bidang Keahlian') }}</div>
            </div>
            <div class="card-body">
              <p class="text-muted small mb-3">{{ __('Pilih topik yang sesuai dengan keahlian speaker. Satu speaker bisa memiliki banyak topik.') }}</p>
              @if(isset($topics) && $topics->isNotEmpty())
                @php $selectedTopicIds = old('topic_ids', $speaker ? $speaker->topics->pluck('topic_id')->toArray() : []); @endphp
                @foreach($topics->groupBy('category_id') as $categoryId => $categoryTopics)
                  @php $categoryName = $categoryTopics->first()->category->category_name ?? __('Lainnya'); @endphp
                  <div class="mb-3">
                    <strong class="d-block text-muted mb-2">{{ $categoryName }}</strong>
                    <div class="row">
                      @foreach($categoryTopics as $topic)
                        <div class="col-md-6 col-lg-4">
                          <label class="checkbox-inline checkbox-styled mt-1">
                            <input type="checkbox" name="topic_ids[]" value="{{ $topic->topic_id }}" {{ in_array($topic->topic_id, $selectedTopicIds) ? 'checked' : '' }}>
                            <span>{{ $topic->topic_name }}</span>
                          </label>
                        </div>
                      @endforeach
                    </div>
                  </div>
                @endforeach
              @else
                <p class="text-muted mb-0">{{ __('Belum ada topik.') }} <a href="{{ route('TopicControllers.index') }}">{{ __('Tambah topik di menu Topic.') }}</a></p>
              @endif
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
                    @php
                      $basePriceRaw = old('base_price', $speaker->base_price ?? '');
                      $basePriceFormatted = $basePriceRaw !== '' && $basePriceRaw !== null ? 'Rp ' . number_format((int) preg_replace('/\D/', '', $basePriceRaw), 0, ',', '.') : '';
                    @endphp
                    <input type="text" class="form-control input-nominal" name="base_price" id="base_price" placeholder="Contoh: 5.000.000" value="{{ $basePriceFormatted }}" autocomplete="off">
                    <small class="text-muted">{{ __('Format: Rp 5.000.000') }}</small>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="mb-4">
            <button type="submit" class="btn btn-success btn-lg">
              <i class="fa fa-save"></i> {{ $isEdit ? __('Perbarui Speaker') : __('Simpan Speaker') }}
            </button>
            <a href="{{ route('SpeakerControllers.index') }}" class="btn btn-default btn-lg">{{ __('Batal') }}</a>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
<script>
(function() {
  function initBasePriceFormat() {
    var el = document.getElementById('base_price');
    if (!el) return;
    function formatNominal() {
      var v = el.value.replace(/\D/g, '');
      if (v === '') { el.value = ''; return; }
      var n = parseInt(v, 10);
      if (isNaN(n)) { el.value = ''; return; }
      el.value = 'Rp ' + n.toLocaleString('id-ID');
    }
    el.addEventListener('blur', formatNominal);
    el.addEventListener('keyup', function() {
      var v = el.value;
      if (v === '' || /^[\d\s.,Rp]+$/.test(v)) return;
      el.value = v.replace(/\D/g, '');
    });
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initBasePriceFormat);
  } else {
    initBasePriceFormat();
  }
})();
</script>
@endsection
