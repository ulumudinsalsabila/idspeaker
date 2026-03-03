<!-- forms that will be duplicated -->
<div class="wrapper-book box set-schedule-hidden" id="schedule_template" style="display: none;" data-index="template">
    <div class="form-group row">
        <label class="col-sm-2 col-form-label required-symbol" for="event_type_template">{{ __('main.Event_Type') }}</label>
        <div class="col-sm-9" style="text-align: left;">
            <div class="btn-group btn-group-toggle" data-toggle="buttons">
                <label class="btn btn-solid active">
                    <input type="radio" name="is_offline" id="offline" value="1" autocomplete="off" checked> Offline
                </label>
                <label class="btn btn-default">
                    <input type="radio" name="is_offline" id="online" value="0" autocomplete="off"> Online
                </label>
            </div>
        </div>
        <div class="1">
            <button type="button" id="remove" class="btn btn-line btn-hapus" style="padding-left: 1em; padding-right: 1em;">Hapus</button>
        </div>
    </div>
    <div class="form-group row" id="address-group">
        <label class="col-sm-2 col-form-label required-symbol" for="address">{{ __('main.Address') }}</label>
        <div class="col-sm-10">
            <input type="text" id="address" name="address" class="address">
        </div>
    </div>

    <div class="form-group row">
        <label class="col-sm-2 col-form-label required-symbol" for="topic">{{ __('main.Topic') }}</label>
        <div class="col-sm-10">
            <select class="topic" id="topic" name="topic">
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
            <input type="text" id="session_name" name="session_name">
        </div>
    </div>

    <div class="form-group row">
        <label class="col-sm-2 col-form-label required-symbol" for="date-time">{{ __('main.Date_Time') }}</label>
        <div class="col-sm-2 col-date">
            <input type="text" class="datepicker form-control" id="datepicker" name="date" autocomplete="off">
        </div>
        <div class="col-time">
            <input type="text" class="timepicker form-control" id="time_start" name="time_start" autocomplete="off">
        </div>
        <div class="" style="align-content: center;">&emsp; sampai &emsp;</div>
        <div class="col-time">
            <input type="text" class="timepicker form-control" id="time_end" name="time_end" autocomplete="off">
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
                            <span id="speaker-name-1"></span>
                            <input type="hidden" id="main-speaker" name="main-speaker">
                            <input type="hidden" id="priority-1" name="priority-1" value="1">
                        </td>
                        <td class="text-left"><span id="expertise-1"></span></td>
                        <td><span id="company-1"></span></td>
                        <td class="text-right">
                            <span id="price-1"></span>
                            <input type="hidden" id="price-main-speaker" name="price-main-speaker"></td>
                        <td class="col-action">
                            <a href="{{ url('/speakers') }}" class="find-speaker" 
                                data-priority="1" 
                                data-session="template" 
                                data-update="{{ $eventId ?? 0 }}">
                                <span id="link-1">Cari</span>
                            </a>
                        </td>
                    </tr>
                    @for($prio = 2; $prio <= 4; $prio++)
                    <tr>
                        <td>{{ $prio }}</td>
                        <td>Pengganti</td>
                        <td>
                            <span id="speaker-name-{{ $prio }}"></span>
                            <input type="hidden" id="speaker-{{ $prio }}" name="speaker-{{ $prio }}">
                            <input type="hidden" id="priority-{{ $prio }}" name="priority-{{ $prio }}" value="{{ $prio }}">
                        </td>
                        <td class="text-left"><span id="expertise-{{ $prio }}"></span></td>
                        <td><span id="company-{{ $prio }}"></span></td>
                        <td class="text-right">
                            <span id="price-{{ $prio }}"></span>
                            <input type="hidden" id="price-speaker-{{ $prio }}" name="price-speaker-{{ $prio }}">
                        </td>
                        <td class="col-action">
                            <a href="{{ url('/speakers') }}" class="find-speaker" 
                                data-priority="{{ $prio }}" 
                                data-session="template"
                                data-update="{{ $eventId ?? 0 }}">
                                <span id="link-{{ $prio }}">Cari</span>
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