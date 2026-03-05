<form method="post" id="eventForm" data-url="{{ route('event-planner.validate') }}" enctype="multipart/form-data">
    @csrf
    <div class="book flex-fill">
        <div class="alert alert-info alert-dismissible fade show mb-4 display-zero" id="alert-package" role="alert">
            Acara dari <strong>Paket Program</strong> hanya bisa mengubah Alamat, Tanggal, dan Waktu acara.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="wrapper-book flex-lg-1 box">
            <div class="form-group row">
                <label class="col-sm-2 col-form-label required-symbol" for="event_name">{{ __('main.Event_Name') }}</label>
                <div class="col-sm-10">
                    <input type="hidden" id="is_package_program" name="is_package_program">
                    <input type="text" id="event_name" name="event_name">
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label required-symbol" for="event_category">{{ __('main.Event_Category') }}</label>
                <div class="col-sm-10">
                    <select class="select2 category" name="event_category" id="event_category_id">
                        <option></option>
                        @foreach($eventCategories as $eventCategory)
                        <option value="{{ $eventCategory->event_category_id }}" data-name="{{ $eventCategory->event_category_name }}">{{ $eventCategory->event_category_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label" for="description">{{ __('main.Event_Description') }}</label>
                <div class="col-sm-10">
                    <textarea id="description" name="description" rows="4"></textarea>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label" for="event_category">{{ __('main.Event_Poster') }}</label>
                <div class="col-sm-10 text-left">
                    <input type="file" class="form-control-file" id="event_poster" style="display: none;" name="event_poster" accept="image/*" onchange="displayFileName()">
                    <label for="event_poster" class="btn btn-line btn-upload" style="width: fit-content;">Upload File</label>
                    <span id="fileName" style="margin-left: 10px; vertical-align: text-bottom">Belum ada file yang dipilih</span>
                </div>

                <div class="offset-sm-2 col-sm-10">
                    <div class="preview-container-poster mb-3" id="previewContainer" style="position: relative; width: 300px; height: 400px;">
                        <img id="previewImagePoster" 
                            src="{{ $uploadedFileUrl ? (str_starts_with($uploadedFileUrl, 'storage/') ? asset($uploadedFileUrl) : asset('assets/images/event-poster/' . $uploadedFileUrl)) : '' }}" 
                            alt="Preview Poster" 
                            class="preview-image-poster" 
                            style="display: {{ isset($uploadedFileUrl) ? 'block' : 'none' }};">
                        <div id="placeholderText" 
                            class="placeholder-text" 
                            style="display: {{ isset($uploadedFileUrl) ? 'none' : 'flex' }};">
                            300x400
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="schedule row">
            <div class="col-6 schedule-title" style="text-align: left; padding-top: 5px;">
                <h4>Schedule</h4>
            </div>
            <div class="col-6 schedule-title" style="text-align: right;">
                <button type="button" class="btn btn-solid new-schedule"><i class="fa fa-plus"></i>&nbsp; {{ __('main.Add_Schedule') }}</button>
            </div>
        </div>

        @include('Pages.EventPlanner.empty-schedule', ['topics' => $topics, 'eventId' => $eventId])

        <div class="wrapper-book box set-schedule" data-index="0">
            <div class="form-group row">
                <label class="col-sm-2 col-form-label required-symbol" for="event_type_0">{{ __('main.Event_Type') }}</label>
                <div class="col-sm-10" style="text-align: left;">
                    <div class="btn-group btn-group-toggle" data-toggle="buttons">
                        <label class="btn btn-solid active">
                            <input type="radio" name="is_offline_0" id="offline_0" value="1" autocomplete="off" checked> Offline
                        </label>
                        <label class="btn btn-default">
                            <input type="radio" name="is_offline_0" id="online_0" value="0" autocomplete="off"> Online
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-group row" id="address-group_0">
                <label class="col-sm-2 col-form-label required-symbol" for="address_0">{{ __('main.Address') }}</label>
                <div class="col-sm-10">
                    <input type="text" id="address_0" name="address_0" class="address">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label required-symbol" for="topic_0">{{ __('main.Topic') }}</label>
                <div class="col-sm-10">
                    <select class="topic" id="topic_0" name="topic_0">
                        <option></option>
                        @foreach($topics as $topic)
                            <option value="{{ $topic->topic_id }}" data-name="{{ $topic->topic_name }}">{{ $topic->topic_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        
            <div class="form-group row">
                <label class="col-sm-2 col-form-label required-symbol" for="session_name_0">{{ __('main.Session_Name') }}</label>
                <div class="col-sm-10">
                    <input type="text" id="session_name_0" name="session_name_0">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label required-symbol" for="date-time">{{ __('main.Date_Time') }}</label>
                <div class="col-sm-2" style="margin-bottom: 1em;">
                    <input type="text" class="datepicker form-control" id="datepicker_0" name="date_0" autocomplete="off">
                </div>
                <div class="col-sm-2 col-5">
                    <input type="text" class="timepicker form-control" id="time_start_0" name="time_start_0" autocomplete="off">
                </div>
                <div class="col-sm-1 col-2 text-sd" style="align-content: center;"> sampai </div>
                <div class="col-sm-2 col-5">
                    <input type="text" class="timepicker form-control" id="time_end_0" name="time_end_0" autocomplete="off">
                </div>
            </div>

            <div class="form-group row">
                <div class="col-sm-12">
                    <div class="table-responsive">
                        <table class="table table-striped table-speaker">
                            <thead>
                                <tr>
                                    <th style="width: 1%;">No</th>
                                    <th style="width: 4%;">Pembicara</th>
                                    <th style="width: 15%;">Nama</th>
                                    <th style="width: 45%;">Keahlian</th>
                                    <th style="width: 10%;">Institusi</th>
                                    <th style="width: 10%;">Harga</th>
                                    <th style="width: 10%;" class="col-action">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Utama <span class="required-symbol"></span></td>
                                    <td>
                                        <span id="speaker-name-1_0"></span>
                                        <input type="hidden" id="main-speaker_0" name="main-speaker_0">
                                        <input type="hidden" id="priority-1_0" name="priority-1_0" value="1">
                                    </td>
                                    <td class="text-left"><span id="expertise-1_0"></span></td>
                                    <td><span id="company-1_0"></span></td>
                                    <td class="text-right">
                                        <span id="price-1_0"></span>
                                        <input type="hidden" id="price-main-speaker_0" name="price-main-speaker_0"></td>
                                    <td class="col-action">
                                        <a href="{{ url('/speakers') }}" class="find-speaker" 
                                            data-priority="1" 
                                            data-session="0"
                                            data-update="{{ $eventId ?? 0 }}">
                                            <span id="link-1_0">Cari</span>
                                        </a>
                                    </td>
                                </tr>
                                @for($prio = 2; $prio <= 4; $prio++)
                                <tr>
                                    <td>{{ $prio }}</td>
                                    <td>Pengganti</td>
                                    <td>
                                        <span id="speaker-name-{{ $prio }}_0"></span>
                                        <input type="hidden" id="speaker-{{ $prio }}_0" name="speaker-{{ $prio }}_0">
                                        <input type="hidden" id="priority-{{ $prio }}_0" name="priority-{{ $prio }}_0" value="{{ $prio }}">
                                    </td>
                                    <td class="text-left"><span id="expertise-{{ $prio }}_0"></span></td>
                                    <td><span id="company-{{ $prio }}_0"></span></td>
                                    <td class="text-right">
                                        <span id="price-{{ $prio }}_0"></span>
                                        <input type="hidden" id="price-speaker-{{ $prio }}_0" name="price-speaker-{{ $prio }}_0">
                                    </td>
                                    <td class="col-action">
                                        <a href="{{ url('/speakers') }}" class="find-speaker" 
                                            data-priority="{{ $prio }}" 
                                            data-session="0" 
                                            data-update="{{ $eventId ?? 0 }}">
                                            <span id="link-{{ $prio }}_0">Cari</span>
                                        </a>
                                        <span id="clear-{{ $prio }}_0"></span>
                                    </td>
                                </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="clone"></div>
        
        <div class="row">
            <div class="col-sm-8" style="text-align: left; padding-top: 5px;">
            </div>
            <div class="col-sm-4" style="text-align: right;">
                @if(isset($eventId))
                <button type="button" class="btn btn-solid btn-update" data-url="{{ route('event-planner.save-update') }}">Simpan Perubahan</button>
                @else 
                <button type="button" class="btn btn-solid btn-book">{{ __('main.Reservation') }}</button>
                @endif
            </div>
        </div>
    </div>
</form>