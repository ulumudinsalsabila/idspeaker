<!-- forms that will be duplicated -->
<div class="wrapper-book box set-schedule-hidden" id="schedule_template" style="display: none;" data-index="template">
    <div class="form-group row">
        <label class="col-sm-4 col-form-label required-symbol" for="event_type_template">{{ __('main.EP_Format_Type') }}</label>
        <div class="col-sm-8 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="btn-group btn-group-toggle" data-toggle="buttons">
                <label class="btn btn-solid active">
                    <input type="radio" name="is_offline" id="offline" value="1" autocomplete="off" checked> {{ __('main.Offline') }}
                </label>
                <label class="btn btn-default">
                    <input type="radio" name="is_offline" id="online" value="0" autocomplete="off"> {{ __('main.Online') }}
                </label>
            </div>
            <button type="button" id="remove" class="btn btn-line btn-hapus ep-btn-remove-schedule">{{ __('main.EP_Remove_Schedule') }}</button>
        </div>
    </div>
    <div class="form-group row ep-offline-field" id="address-group">
        <label class="col-sm-2 col-form-label required-symbol" for="address">{{ __('main.EP_Address_Venue') }}</label>
        <div class="col-sm-10">
            <input type="text" id="address" name="address" class="address" placeholder="{{ __('main.EP_Placeholder_Address') }}">
        </div>
    </div>
    <div class="ep-online-fields" id="online-fields-group" style="display: none;">
        <div class="form-group row">
            <label class="col-sm-2 col-form-label required-symbol" for="platform">{{ __('main.EP_Platform') }}</label>
            <div class="col-sm-10">
                <select id="platform" name="platform" class="form-control ep-platform-select">
                    <option value="">{{ __('main.EP_Placeholder_Platform') }}</option>
                    <option value="Zoom">Zoom</option>
                    <option value="Google Meet">Google Meet</option>
                    <option value="Microsoft Teams">Microsoft Teams</option>
                    <option value="Lainnya">{{ __('main.Default_Select') }} Lainnya</option>
                </select>
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-2 col-form-label" for="link_meeting">{{ __('main.EP_Link_Meeting') }}</label>
            <div class="col-sm-10">
                <input type="text" id="link_meeting" name="link_meeting" class="form-control" placeholder="{{ __('main.EP_Placeholder_Link_Meeting') }}">
                <small class="form-text text-muted">{{ __('main.EP_Link_Meeting_Helper') }}</small>
            </div>
        </div>
    </div>

    <div class="form-group row">
        <label class="col-sm-2 col-form-label required-symbol" for="topic">{{ __('main.Topic') }}</label>
        <div class="col-sm-10">
            <select class="topic" id="topic" name="topic" data-placeholder="{{ __('main.EP_Placeholder_Category') }}">
                <option></option>
                @foreach($topics as $topic)
                    <option value="{{ $topic->topic_id }}" data-name="{{ $topic->topic_name }}">{{ $topic->topic_name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="form-group row">
        <label class="col-sm-2 col-form-label required-symbol" for="session_name">{{ __('main.Session_Name') }}</label>
        <div class="col-sm-10">
            <input type="text" id="session_name" name="session_name" placeholder="{{ __('main.EP_Placeholder_Session_Name') }}">
        </div>
    </div>

    <div class="form-group row ep-datetime-row">
        <label class="col-sm-2 col-form-label required-symbol" for="date">{{ __('main.EP_Date') }}</label>
        <div class="col-sm-3">
            <input type="text" class="datepicker form-control" id="datepicker" name="date" autocomplete="off" placeholder="DD/MM/YYYY">
        </div>
        <label class="col-sm-2 col-form-label required-symbol" for="time_start">{{ __('main.EP_Time_Start') }}</label>
        <div class="col-sm-2">
            <input type="text" class="timepicker form-control" id="time_start" name="time_start" autocomplete="off">
        </div>
        <label class="col-sm-1 col-form-label required-symbol text-center" for="time_end">–</label>
        <div class="col-sm-2">
            <input type="text" class="timepicker form-control" id="time_end" name="time_end" autocomplete="off">
        </div>
    </div>
    <div class="form-group row ep-duration-wrap" id="ep-duration-wrap" style="display: none;">
        <div class="col-sm-10 offset-sm-2">
            <span class="ep-duration-label">{{ __('main.EP_Duration') }}:</span>
            <span class="ep-duration-value" id="ep-duration">–</span>
        </div>
    </div>
    <p class="ep-time-error text-danger small mt-1" id="ep-time-error" style="display: none;"></p>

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
                                <span id="speaker-name-1"></span>
                                <span class="ep-institution-small d-block" id="company-1"></span>
                                <input type="hidden" id="main-speaker" name="main-speaker">
                                <input type="hidden" id="priority-1" name="priority-1" value="1">
                            </td>
                            <td class="text-left"><span id="expertise-1"></span></td>
                            <td class="text-right"><span id="price-1" class="ep-honorarium-cell" data-placeholder="{{ __('main.EP_Honorarium_NotSet') }}"></span><input type="hidden" id="price-main-speaker" name="price-main-speaker"></td>
                            <td class="col-action ep-action-cell">
                                <a href="{{ url('/speakers') }}" class="find-speaker btn btn-line btn-sm ep-btn-action" data-priority="1" data-session="template" data-update="{{ $eventId ?? 0 }}">
                                    <i class="fa fa-search" aria-hidden="true"></i> <span id="link-1">{{ __('main.EP_Search_Speaker') }}</span>
                                </a>
                            </td>
                        </tr>
                        @for($prio = 2; $prio <= 4; $prio++)
                        <tr>
                            <td>{{ __('main.EP_Backup_Speaker') }}</td>
                            <td class="ep-speaker-name-cell">
                                <span id="speaker-name-{{ $prio }}"></span>
                                <span class="ep-institution-small d-block" id="company-{{ $prio }}"></span>
                                <span class="ep-empty-backup-hint" id="empty-hint-{{ $prio }}">{{ __('main.EP_Empty_Backup') }}</span>
                                <input type="hidden" id="speaker-{{ $prio }}" name="speaker-{{ $prio }}">
                                <input type="hidden" id="priority-{{ $prio }}" name="priority-{{ $prio }}" value="{{ $prio }}">
                            </td>
                            <td class="text-left"><span id="expertise-{{ $prio }}"></span></td>
                            <td class="text-right"><span id="price-{{ $prio }}" class="ep-honorarium-cell" data-placeholder="{{ __('main.EP_Honorarium_NotSet') }}"></span><input type="hidden" id="price-speaker-{{ $prio }}" name="price-speaker-{{ $prio }}"></td>
                            <td class="col-action ep-action-cell">
                                <a href="{{ url('/speakers') }}" class="find-speaker btn btn-outline-secondary btn-sm ep-btn-action" data-priority="{{ $prio }}" data-session="template" data-update="{{ $eventId ?? 0 }}" title="{{ __('main.EP_Add_Backup_Speaker') }}">
                                    <i class="fa fa-plus" aria-hidden="true"></i> <span id="link-{{ $prio }}">{{ __('main.EP_Add_Backup_Short') }}</span>
                                </a>
                                <span id="clear-{{ $prio }}"></span>
                            </td>
                        </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>