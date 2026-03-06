<form method="post" id="eventForm" data-url="{{ route('event-planner.validate') }}" enctype="multipart/form-data">
    @csrf
    <div class="book">
        <p class="ep-required-legend">{{ __('main.EP_Required_Legend') }}</p>
        <div class="alert alert-info alert-dismissible fade show display-zero" id="alert-package" role="alert" style="margin-bottom: 1rem;">
            {{ __('main.EP_Package_Alert') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        {{-- Card 1: Informasi Acara --}}
        <div class="ep-card ep-card--info wrapper-book">
            <h3 class="ep-card__title">{{ __('main.EP_Card_Event_Info') }}</h3>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label required-symbol" for="event_name">{{ __('main.Event_Name') }}</label>
                <div class="col-sm-10">
                    <input type="hidden" id="is_package_program" name="is_package_program">
                    <input type="text" id="event_name" name="event_name" placeholder="{{ __('main.EP_Placeholder_Event_Name') }}">
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label required-symbol" for="event_category">{{ __('main.Event_Category') }}</label>
                <div class="col-sm-10">
                    <select class="select2 category" name="event_category" id="event_category_id" data-placeholder="{{ __('main.EP_Placeholder_Category') }}">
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
                    <textarea id="description" name="description" rows="5" placeholder="{{ __('main.EP_Placeholder_Description') }}"></textarea>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label" for="event_poster">{{ __('main.Event_Poster') }}</label>
                <div class="col-sm-10">
                    <div class="ep-poster-zone" id="posterDropZone">
                        <input type="file" class="form-control-file" id="event_poster" name="event_poster" accept="image/jpeg,image/png,image/webp" onchange="displayFileName()">
                        <label for="event_poster" class="ep-poster-zone__label">
                            <i class="fa fa-cloud-upload" aria-hidden="true"></i>
                            <span class="ep-poster-zone__text" id="fileName">{{ __('main.EP_Poster_Hint') }}</span>
                        </label>
                        <div class="ep-poster-zone__preview" id="previewContainer">
                            <img id="previewImagePoster" 
                                src="{{ $uploadedFileUrl ? (str_starts_with($uploadedFileUrl, 'storage/') ? asset($uploadedFileUrl) : asset('assets/images/event-poster/' . $uploadedFileUrl)) : '' }}" 
                                alt="Preview" 
                                class="preview-image-poster" 
                                style="display: {{ isset($uploadedFileUrl) ? 'block' : 'none' }};">
                            <div id="placeholderText" class="ep-poster-zone__placeholder" style="display: {{ isset($uploadedFileUrl) ? 'none' : 'flex' }};">300×400</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 2: Jadwal Sesi --}}
        <div class="ep-card ep-card--schedule">
            <div class="ep-schedule-header">
                <div>
                    <h3 class="ep-card__title ep-card__title--inline">{{ __('main.EP_Card_Schedule') }}</h3>
                    <span class="ep-session-counter" id="epSessionCounter" aria-live="polite"></span>
                </div>
                <button type="button" class="btn btn-solid new-schedule"><i class="fa fa-plus" aria-hidden="true"></i> {{ __('main.EP_Add_New_Session') }}</button>
            </div>

        @include('Pages.EventPlanner.empty-schedule', ['topics' => $topics, 'eventId' => $eventId])

        <div class="wrapper-book box set-schedule" data-index="0" id="schedule_0">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label required-symbol" for="event_type_0">{{ __('main.EP_Format_Type') }}</label>
                <div class="col-sm-8">
                    <div class="btn-group btn-group-toggle" data-toggle="buttons">
                        <label class="btn btn-solid active">
                            <input type="radio" name="is_offline_0" id="offline_0" value="1" autocomplete="off" checked> {{ __('main.Offline') }}
                        </label>
                        <label class="btn btn-default">
                            <input type="radio" name="is_offline_0" id="online_0" value="0" autocomplete="off"> {{ __('main.Online') }}
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-group row ep-offline-field" id="address-group_0">
                <label class="col-sm-2 col-form-label required-symbol" for="address_0">{{ __('main.EP_Address_Venue') }}</label>
                <div class="col-sm-10">
                    <input type="text" id="address_0" name="address_0" class="address" placeholder="{{ __('main.EP_Placeholder_Address') }}">
                </div>
            </div>
            <div class="ep-online-fields" id="online-fields-group_0" style="display: none;">
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label required-symbol" for="platform_0">{{ __('main.EP_Platform') }}</label>
                    <div class="col-sm-10">
                        <select id="platform_0" name="platform_0" class="form-control ep-platform-select">
                            <option value="">{{ __('main.EP_Placeholder_Platform') }}</option>
                            <option value="Zoom">Zoom</option>
                            <option value="Google Meet">Google Meet</option>
                            <option value="Microsoft Teams">Microsoft Teams</option>
                            <option value="Lainnya">{{ __('main.Default_Select') }} Lainnya</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label" for="link_meeting_0">{{ __('main.EP_Link_Meeting') }}</label>
                    <div class="col-sm-10">
                        <input type="text" id="link_meeting_0" name="link_meeting_0" class="form-control" placeholder="{{ __('main.EP_Placeholder_Link_Meeting') }}">
                        <small class="form-text text-muted">{{ __('main.EP_Link_Meeting_Helper') }}</small>
                    </div>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label required-symbol" for="topic_0">{{ __('main.Topic') }}</label>
                <div class="col-sm-10">
                    <select class="topic" id="topic_0" name="topic_0" data-placeholder="{{ __('main.EP_Placeholder_Category') }}">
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
                    <input type="text" id="session_name_0" name="session_name_0" placeholder="{{ __('main.EP_Placeholder_Session_Name') }}">
                </div>
            </div>

            <div class="form-group row ep-datetime-row">
                <label class="col-sm-2 col-form-label required-symbol" for="date_0">{{ __('main.EP_Date') }}</label>
                <div class="col-sm-3">
                    <input type="text" class="datepicker form-control" id="datepicker_0" name="date_0" autocomplete="off" placeholder="DD/MM/YYYY">
                </div>
                <label class="col-sm-2 col-form-label required-symbol" for="time_start_0">{{ __('main.EP_Time_Start') }}</label>
                <div class="col-sm-2">
                    <input type="text" class="timepicker form-control" id="time_start_0" name="time_start_0" autocomplete="off">
                </div>
                <label class="col-sm-1 col-form-label required-symbol text-center" for="time_end_0">–</label>
                <div class="col-sm-2">
                    <input type="text" class="timepicker form-control" id="time_end_0" name="time_end_0" autocomplete="off">
                </div>
            </div>
            <div class="form-group row ep-duration-wrap" id="ep-duration-wrap_0" style="display: none;">
                <div class="col-sm-10 offset-sm-2">
                    <span class="ep-duration-label">{{ __('main.EP_Duration') }}:</span>
                    <span class="ep-duration-value" id="ep-duration_0">–</span>
                </div>
            </div>
            <p class="ep-time-error text-danger small mt-1" id="ep-time-error_0" style="display: none;"></p>

            <div class="form-group row">
                <div class="col-sm-12">
                    <h4 class="ep-speakers-table-title" title="{{ __('main.EP_Speakers_Table_Tooltip') }}">
                        {{ __('main.EP_Speakers_Table_Title') }}
                        <i class="fa fa-info-circle text-muted ml-1" aria-hidden="true"></i>
                    </h4>
                    <div class="table-responsive">
                        <table class="table table-striped table-speaker">
                            <thead>
                                <tr>
                                    <th style="width: 12%;">{{ __('main.EP_Speaker_Col') }}</th>
                                    <th style="width: 18%;">{{ __('main.EP_Name_Col') }}</th>
                                    <th style="width: 38%;">{{ __('main.EP_Expertise_Col') }}</th>
                                    <th style="width: 12%;">{{ __('main.EP_Honorarium') }}</th>
                                    <th style="width: 18%; min-width: 100px;" class="col-action">{{ __('main.EP_Action_Col') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ __('main.EP_Main_Speaker') }} <span class="required-symbol"></span></td>
                                    <td>
                                        <span id="speaker-name-1_0"></span>
                                        <span class="ep-institution-small d-block" id="company-1_0"></span>
                                        <input type="hidden" id="main-speaker_0" name="main-speaker_0">
                                        <input type="hidden" id="priority-1_0" name="priority-1_0" value="1">
                                    </td>
                                    <td class="text-left"><span id="expertise-1_0"></span></td>
                                    <td class="text-right"><span id="price-1_0" class="ep-honorarium-cell" data-placeholder="{{ __('main.EP_Honorarium_NotSet') }}"></span><input type="hidden" id="price-main-speaker_0" name="price-main-speaker_0"></td>
                                    <td class="col-action ep-action-cell">
                                        <a href="{{ url('/speakers') }}" class="find-speaker btn btn-line btn-sm ep-btn-action" 
                                            data-priority="1" 
                                            data-session="0"
                                            data-update="{{ $eventId ?? 0 }}">
                                            <i class="fa fa-search" aria-hidden="true"></i> <span id="link-1_0">{{ __('main.EP_Search_Speaker') }}</span>
                                        </a>
                                    </td>
                                </tr>
                                @for($prio = 2; $prio <= 4; $prio++)
                                <tr>
                                    <td>{{ __('main.EP_Backup_Speaker') }}</td>
                                    <td class="ep-speaker-name-cell">
                                        <span id="speaker-name-{{ $prio }}_0"></span>
                                        <span class="ep-institution-small d-block" id="company-{{ $prio }}_0"></span>
                                        <span class="ep-empty-backup-hint" id="empty-hint-{{ $prio }}_0">{{ __('main.EP_Empty_Backup') }}</span>
                                        <input type="hidden" id="speaker-{{ $prio }}_0" name="speaker-{{ $prio }}_0">
                                        <input type="hidden" id="priority-{{ $prio }}_0" name="priority-{{ $prio }}_0" value="{{ $prio }}">
                                    </td>
                                    <td class="text-left"><span id="expertise-{{ $prio }}_0"></span></td>
                                    <td class="text-right"><span id="price-{{ $prio }}_0" class="ep-honorarium-cell" data-placeholder="{{ __('main.EP_Honorarium_NotSet') }}"></span><input type="hidden" id="price-speaker-{{ $prio }}_0" name="price-speaker-{{ $prio }}_0"></td>
                                    <td class="col-action ep-action-cell">
                                        <a href="{{ url('/speakers') }}" class="find-speaker btn btn-outline-secondary btn-sm ep-btn-action" 
                                            data-priority="{{ $prio }}" 
                                            data-session="0" 
                                            data-update="{{ $eventId ?? 0 }}"
                                            title="{{ __('main.EP_Add_Backup_Speaker') }}">
                                            <i class="fa fa-plus" aria-hidden="true"></i> {{ __('main.EP_Add_Backup_Short') }}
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

        <div class="ep-action-bar ep-action-bar--sticky">
            <a href="{{ url()->previous() }}" class="btn btn-line">{{ __('main.EP_Back') }}</a>
            <button type="button" class="btn btn-line btn-save-draft" id="btn-save-draft" title="{{ __('main.EP_Save_Draft') }}"><i class="fa fa-save" aria-hidden="true"></i> {{ __('main.EP_Save_Draft') }}</button>
            @if(isset($eventId))
            <button type="button" class="btn btn-solid btn-update" data-url="{{ route('event-planner.save-update') }}">{{ __('main.EP_Save_Changes') }}</button>
            @else
            <button type="button" class="btn btn-solid btn-book" id="btn-kirim-rancangan">{{ __('main.EP_Submit_Label') }}</button>
            @endif
        </div>
    </div>
</form>