let formInitialized = false; // Flag to prevent first-load trigger
var _epLang = function(key) {
    return (window.__eventPlannerLang && window.__eventPlannerLang[key]) || '';
};

/**
 * Konversi tanggal dari format datepicker (dd/mm/yyyy) ke format backend (d-m-Y).
 * @param {string} dateStr - Tanggal dari input, e.g. "07/03/2026"
 * @returns {string} - "07-03-2026" atau as-is jika sudah pakai dash / invalid
 */
function epDateToBackend(dateStr) {
    if (!dateStr || typeof dateStr !== 'string') return dateStr || '';
    if (dateStr.indexOf('-') !== -1) return dateStr; // sudah d-m-Y
    var parts = dateStr.trim().split('/');
    if (parts.length !== 3) return dateStr;
    return parts.join('-'); // dd/mm/yyyy -> dd-mm-yyyy (d-m-Y)
}

/**
 * Normalisasi event.schedules[].date ke format d-m-Y sebelum kirim ke server.
 */
function epNormalizeEventDates(event) {
    if (!event || !event.schedules || !event.schedules.length) return;
    event.schedules.forEach(function(schedule) {
        if (schedule.date) schedule.date = epDateToBackend(schedule.date);
    });
}

/**
 * Normalisasi waktu ke format HH:mm agar validasi backend (date_format:H:i) lulus.
 * Contoh: "9:00" -> "09:00", "00:00" -> "00:00".
 */
function epNormalizeTime(val) {
    var s = (val || '').trim();
    if (!s) return '';
    var parts = s.match(/^(\d{1,2}):(\d{2})(?::\d{2})?$/);
    if (parts) {
        var h = ('0' + parseInt(parts[1], 10)).slice(-2);
        var m = ('0' + parseInt(parts[2], 10)).slice(-2);
        return h + ':' + m;
    }
    return s;
}

/**
 * Sinkronkan event.schedules dari nilai form saat ini (agar time_start/time_end dll terisi).
 * Mencegah validasi gagal karena localStorage belum ter-update dari timepicker.
 */
function epSyncSchedulesFromForm(event) {
    if (!event) return;
    if (!event.schedules) event.schedules = [];
    var scheduleCount = $('.set-schedule').length;
    for (var i = 0; i < scheduleCount; i++) {
        if (!event.schedules[i]) event.schedules[i] = { session_id: i, speakers: [] };
        var isOff = $('input[name=is_offline_' + i + ']:checked').val();
        event.schedules[i].is_offline = isOff;
        event.schedules[i].address = isOff == 1 ? ($('#address_' + i).val() || '') : ($('#link_meeting_' + i).val() || $('#address_' + i).val() || '');
        event.schedules[i].topic_id = $('#topic_' + i).val();
        event.schedules[i].topic_name = $('#topic_' + i).find(':selected').data('name');
        event.schedules[i].session_id = i;
        event.schedules[i].session_name = $('#session_name_' + i).val();
        event.schedules[i].date = $('#datepicker_' + i).val();
        event.schedules[i].time_start = epNormalizeTime($('#time_start_' + i).val());
        event.schedules[i].time_end = epNormalizeTime($('#time_end_' + i).val());
    }
    event.schedules = event.schedules.slice(0, scheduleCount);
}

/**
 * Tampilkan modal konfirmasi (ganti alert/confirm native).
 * Kompatibel Bootstrap 4 (jQuery) dan Bootstrap 5 (native).
 * @param {string} message - Teks pesan konfirmasi
 * @param {function} onConfirm - Callback saat user klik Ya/OK
 */
function epShowConfirm(message, onConfirm) {
    var modalEl = document.getElementById('epConfirmModal');
    if (!modalEl) return;
    var msgEl = modalEl.querySelector('.ep-confirm-message');
    if (msgEl) msgEl.textContent = message || '';
    window.__epConfirmCallback = onConfirm;
    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    } else if ($(modalEl).modal) {
        $(modalEl).modal('show');
    }
}

$(document).ready(function() {
    // Satu handler untuk modal konfirmasi (Bootstrap 4/5 compatible)
    $(document).on('click', '#epConfirmModal .ep-confirm-ok', function() {
        var modalEl = document.getElementById('epConfirmModal');
        if (modalEl) {
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                var inst = bootstrap.Modal.getInstance(modalEl);
                if (inst) inst.hide();
            } else if ($(modalEl).modal) {
                $(modalEl).modal('hide');
            }
        }
        if (typeof window.__epConfirmCallback === 'function') {
            window.__epConfirmCallback();
            window.__epConfirmCallback = null;
        }
    });
    let scheduleIndex = 0;
    let isFormDirty = false; // Flag to track if the form is changed

    // Set the flag to true once the page fully loads
    $(window).on('load', function() {
        formInitialized = true;
    });

    // When the page tries to reload or the user navigates away
    window.onbeforeunload = function(e) {
        if (isFormDirty) {
            return _epLang('leavePageUnsaved') || 'Unsaved changes will be lost.';
        }
    };

    // Clone the hidden schedule form and reset the fields
    $('.new-schedule').click(function() {
        epShowConfirm(_epLang('confirmAddSchedule') || 'Add a new session schedule?', function() {
        scheduleIndex++;

        var newSchedule = $('.set-schedule-hidden').first().clone().removeClass('set-schedule-hidden').addClass('set-schedule');
        newSchedule.attr('data-index', scheduleIndex);
        newSchedule.css('display', ''); 
        newSchedule.find('input').not("[type='radio']").val('');
        newSchedule.find('select').val('').trigger('change'); 
        newSchedule.attr('id', 'schedule_' + scheduleIndex);

        // Update IDs and Names in the cloned form for uniqueness
        newSchedule.find('[id]').each(function() {
            var newId = $(this).attr('id').replace(/_template$/, '') + '_' + scheduleIndex;
            $(this).attr('id', newId);
        });

        newSchedule.find('[name]').each(function() {
            var newName = $(this).attr('name').replace(/_template$/, '') + '_' + scheduleIndex;
            $(this).attr('name', newName);
        });

        newSchedule.hide(); // for animation purpose
        $('.clone').append(newSchedule);
        newSchedule.slideDown(300);

        initEventHandlers(scheduleIndex);
        newSchedule.find('table tbody tr td a').attr('data-session', scheduleIndex);

        if(formInitialized) {
            for(var priority = 1; priority <= 4; priority++) {
                $(`#link-${priority}_${scheduleIndex}`).css('display', 'none');
            }
        }
        updateSessionCounter();
        });
    });

    // Simpan Draft — force save to localStorage and show feedback
    $(document).on('click', '#btn-save-draft', function() {
        $('#eventForm').trigger('change');
        $('#text-draft').text(_epLang('draftSaved') || 'Draft tersimpan!');
        $('.info-saving-draft').fadeIn();
        setTimeout(function() { $('.info-saving-draft').fadeOut(); }, 2000);
    });

    // submit from event planner
    $(document).on('click', '.btn-book, #btn-kirim-rancangan', function() {
        var $btn = $(this);
        epShowConfirm(_epLang('confirmReservation') || 'Submit this reservation?', function() {
        var origText = $btn.text();
        $btn.prop('disabled', true).text(_epLang('submitLoading') || 'Mengirim...');
        var event = JSON.parse(localStorage.getItem(stgEventKey)) || [];
        var reservations = JSON.parse(localStorage.getItem(stgReservationsKey)) || [];

        if(!$.isEmptyObject(event) && event.schedules.length > 0) {
            event.user_reservation_id = localStorage.getItem('guest_id');
            event._token = $('input[name="_token"]').val();
            event.schedules.forEach(schedule => {
                schedule.speakers = [];
                reservations.forEach(reservation => {
                    if (reservation.session == schedule.session_id) {
                        schedule.speakers.push(reservation);
                    }
                });
            });
        }

        epSyncSchedulesFromForm(event);
        epNormalizeEventDates(event);

        var eventPoster = $('#event_poster')[0].files[0];
        var formData = new FormData();
        formData.append('_token', $('input[name="_token"]').val());
        formData.append('event_poster', eventPoster);  // Add file here
        formData.append('event', JSON.stringify(event));  // Add event data as string
        
        // Append schedules
        event.schedules.forEach((schedule, index) => {
            formData.append('schedules[' + index + ']', JSON.stringify(schedule));  // Use index if necessary
        });

        if(userLogin == null) {
            $.ajax({
                url: $('#eventForm').data('url'),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        var guestModal = document.getElementById('guestFormModal');
                        if (guestModal && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                            bootstrap.Modal.getOrCreateInstance(guestModal).show();
                        } else if (guestModal && $(guestModal).modal) {
                            $(guestModal).modal('show');
                        }
                    } else {
                        if (typeof showMessage === 'function') showMessage(response.message, 'danger');
                    }
                },
                error: function(xhr, status, error) {
                    var msg = 'Error';
                    try {
                        var err = xhr.responseJSON || (xhr.responseText ? JSON.parse(xhr.responseText) : {});
                        msg = err.message || msg;
                    } catch (e) {}
                    if (typeof showMessage === 'function') showMessage(msg, 'danger');
                    $btn.prop('disabled', false).text(origText);
                },
                complete: function() {
                    $btn.prop('disabled', false).text(origText);
                }
            });
        } else {
            if(!$.isEmptyObject(event) && event.schedules.length > 0) {
                event.user_reservation_id = userLogin.user_id;
            }
            $.ajax({
                url: $('#guestForm').data('url'),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $("#overlay").css('display', 'flex');
                },
                success: function(response) {
                    if (response.success) {
                        isFormDirty = false;
                        localStorage.removeItem(stgEventKey);
                        localStorage.removeItem(stgReservationsKey);
                        var successModal = document.getElementById('reservationSuccessModal');
                        if (successModal && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                            bootstrap.Modal.getOrCreateInstance(successModal).show();
                        } else if (successModal && $(successModal).modal) {
                            $(successModal).modal('show');
                        }
                    } else {
                        if (typeof showMessage === 'function') showMessage(response.message, 'danger');
                    }
                },
                error: function(xhr, status, error) {
                    var msg = 'Error';
                    try {
                        var err = xhr.responseJSON || (xhr.responseText ? JSON.parse(xhr.responseText) : {});
                        msg = err.message || msg;
                    } catch (e) {}
                    if (typeof showMessage === 'function') showMessage(msg, 'danger');
                    $btn.prop('disabled', false).text(origText);
                },
                complete: function() {
                    $("#overlay").css('display', 'none');
                    $btn.prop('disabled', false).text(origText);
                }
            });
        }
        });
    });

    // submit guest form (modal)
    $(document).on('click', '#submit-reservation', function(e) {
        e.preventDefault();
        epShowConfirm(_epLang('confirmReservation') || 'Submit this reservation?', function() {
        var event = JSON.parse(localStorage.getItem(stgEventKey)) || [];
        var reservations = JSON.parse(localStorage.getItem(stgReservationsKey)) || [];
        var guestData = {
            guest_id: localStorage.getItem('guest_id'),
            guest_name: $('#fullname').val(),
            email: $('#email').val(),
            phone_number: $('#phone_number').val()
        };

        if(!$.isEmptyObject(event) && event.schedules.length > 0) {
            event.guest_data = guestData;
            event.user_reservation_id = localStorage.getItem('guest_id');
            event._token = $('input[name="_token"]').val();
            event.schedules.forEach(schedule => {
                schedule.speakers = [];
                reservations.forEach(reservation => {
                    if (reservation.session == schedule.session_id) {
                        schedule.speakers.push(reservation);
                    }
                });
            });
        }

        epSyncSchedulesFromForm(event);
        epNormalizeEventDates(event);

        var eventPoster = $('#event_poster')[0].files[0];
        var formData = new FormData();
        formData.append('_token', $('input[name="_token"]').val());
        formData.append('event_poster', eventPoster);  // Add file here
        formData.append('event', JSON.stringify(event));  // Add event data as string
        
        // Append schedules
        event.schedules.forEach((schedule, index) => {
            formData.append('schedules[' + index + ']', JSON.stringify(schedule));  // Use index if necessary
        });

        $.ajax({
            url: $('#guestForm').data('url'), 
            method: 'POST', 
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function() {
                $("#overlay").css('display', 'flex');
            },
            success: function(response) {
                if (response.success) {
                    isFormDirty = false;
                    localStorage.removeItem(stgEventKey);
                    localStorage.removeItem(stgReservationsKey);
                    localStorage.removeItem('guest_id');
                    var guestModalEl = document.getElementById('guestFormModal');
                    var successModalEl = document.getElementById('reservationSuccessModal');
                    if (guestModalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                        var gInst = bootstrap.Modal.getInstance(guestModalEl);
                        if (gInst) gInst.hide();
                    } else if (guestModalEl && $(guestModalEl).modal) {
                        $(guestModalEl).modal('hide');
                    }
                    if (successModalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                        bootstrap.Modal.getOrCreateInstance(successModalEl).show();
                    } else if (successModalEl && $(successModalEl).modal) {
                        $(successModalEl).modal('show');
                    }
                } else {
                    showMessage(response.message, 'danger');
                }
            },
            error: function(xhr, status, error) {
                var msg = 'Error';
                try {
                    var err = xhr.responseJSON || (xhr.responseText ? JSON.parse(xhr.responseText) : {});
                    msg = err.message || msg;
                } catch (e) {}
                if (typeof showMessage === 'function') showMessage(msg, 'danger');
            },
            complete: function() {
                $("#overlay").css('display', 'none');
            }
        });
        });
    });

    // submit update form
    $('.btn-update').click(function() {
        epShowConfirm(_epLang('confirmSaveChanges') || 'Save changes?', function() {
        var event = JSON.parse(localStorage.getItem(stgEventKey)) || [];
        var reservations = JSON.parse(localStorage.getItem(stgReservationsKey)) || [];

        if(!$.isEmptyObject(event) && event.schedules.length > 0) {
            event.user_reservation_id = userLogin.user_id;
            event._token = $('input[name="_token"]').val();
            event.schedules.forEach(schedule => {
                schedule.speakers = [];
                reservations.forEach(reservation => {
                    if (reservation.session == schedule.session_id) {
                        schedule.speakers.push(reservation);
                    }
                });
            });
        }

        epSyncSchedulesFromForm(event);
        epNormalizeEventDates(event);

        var eventPoster = $('#event_poster')[0].files[0];
        var formData = new FormData();
        formData.append('_token', $('input[name="_token"]').val());
        formData.append('event_poster', eventPoster);  // Add file here
        formData.append('event', JSON.stringify(event));  // Add event data as string
        
        // Append schedules
        event.schedules.forEach((schedule, index) => {
            formData.append('schedules[' + index + ']', JSON.stringify(schedule));  // Use index if necessary
        });

        $.ajax({
            url: $('.btn-update').data('url'), 
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function() {
                $("#overlay").css('display', 'flex');
            },
            success: function(response) {
                let msgType;
                if (response.success) {            
                    msgType = 'success';
                } else {
                    msgType = 'danger';
                }
                showMessage(response.message, msgType);
                location.replace(response.backUrl);
            },
            error: function(xhr, status, error) {
                var msg = 'Error';
                try {
                    var err = xhr.responseJSON || (xhr.responseText ? JSON.parse(xhr.responseText) : {});
                    msg = err.message || msg;
                } catch (e) {}
                if (typeof showMessage === 'function') showMessage(msg, 'danger');
            },
            complete: function() {
                $("#overlay").css('display', 'none');
            }
        });
        });
    });

    $('#close-confirm').click(function(e) {
        e.preventDefault(); 
        var url = $(this).data('target');
        location.replace(url);
    });

    $('#reservationSuccessModal').on('hidden.bs.modal', function (e) {
        $('#close-confirm').trigger('click');
    });

    $('#eventForm').on('input', function() {
        isFormDirty = true;
    });

    $('#eventForm').on('change', function(event) {
        if(formInitialized) {
            var existingEvent = JSON.parse(localStorage.getItem(stgEventKey)) || {};
            if (!localStorage.getItem('guest_id')) {
                localStorage.setItem('guest_id', 'GST_' + Math.random().toString(36).substring(2, 8));
            }

            var formData = {
                event_id: null || existingEvent.event_id,
                is_package_program: false || existingEvent.is_package_program,
                event_name: $('#event_name').val(),
                event_category_id: $('#event_category_id').val(),
                event_category_name: $('#event_category_id').find(':selected').data('name'),
                description: $('#description').val() || existingEvent.description,  // Keep old value if description is empty
                schedules: [] || existingEvent.schedules,
            };

            var changedElement = $(event.target);
            var nameAttr = changedElement.attr('name');
            var indexChanged = 0;
            if (nameAttr) {
                indexChanged = nameAttr.split('_').pop();
            } else {
                console.log('Elemen tidak memiliki atribut "name".');
            }

            for(var i = 0; i <= scheduleIndex; i++) {
                // Additional schedule from user input
                var isOff = $('input[name=is_offline_' + i + ']:checked').val();
                formData.schedules[i] = {
                    is_offline: isOff,
                    address: isOff == 1 ? ($('#address_' + i).val() || '') : ($('#link_meeting_' + i).val() || $('#address_' + i).val() || ''),
                    topic_id: $('#topic_' + i).val(),
                    topic_name: $('#topic_' + i).find(':selected').data('name'),
                    session_id: i,
                    session_name: $('#session_name_' + i).val(),
                    date: $('#datepicker_' + i).val(),
                    time_start: $('#time_start_' + i).val(),
                    time_end: $('#time_end_' + i).val(),
                };
            }

            if(!isNaN(nameAttr)) { // Hanya jika end of name number/index
                if(formData.schedules[indexChanged].topic_id != '' && formData.schedules[indexChanged].session_name != '' && 
                    formData.schedules[indexChanged].date != '' && formData.schedules[indexChanged].time_start != '' && formData.schedules[indexChanged].time_end != '') {
                    for(var priority = 1; priority <= 4; priority++) {
                        $(`#link-${priority}_${indexChanged}`).css('display', 'inline-block');
                    }
                } else {
                    for(var priority = 1; priority <= 4; priority++) {
                        $(`#link-${priority}_${indexChanged}`).css('display', 'none');
                    }
                }
            }

            localStorage.setItem(stgEventKey, JSON.stringify(formData));
            
            if (formInitialized) {
                isFormDirty = false;

                $('#text-draft').text(_epLang('draftSaving') || 'Saving draft...');
                $('.info-saving-draft').fadeIn();
                setTimeout(function() {
                    $('#text-draft').text(_epLang('draftSaved') || 'Draft saved!');
                }, 700);
                setTimeout(function() {
                    $('.info-saving-draft').fadeOut();
                }, 2000);
            }
        }
    });

    $('#event_poster').on('change', function(event) {
        const fileInput = event.target;
        const previewImagePoster = $('#previewImagePoster');
        const placeholderText = $('#placeholderText');
    
        if (fileInput.files && fileInput.files[0]) {
            const reader = new FileReader();
    
            reader.onload = function(e) {
                // Tampilkan gambar di preview
                previewImagePoster.attr('src', e.target.result).show();
                placeholderText.hide();
            };
    
            reader.readAsDataURL(fileInput.files[0]);
        } else {
            // Jika tidak ada file yang diunggah, reset preview dan localStorage
            previewImagePoster.hide().attr('src', '');
            placeholderText.show();
        }
    });
   
    var event = JSON.parse(localStorage.getItem(stgEventKey)) || [];
    var reservations = JSON.parse(localStorage.getItem(stgReservationsKey)) || [];
    var maxLength = !$.isEmptyObject(event) ? event.schedules.length : 0;
    reservations.forEach(function(speaker) {
        if(speaker.session >= maxLength) {
            maxLength = parseInt(speaker.session) + 1;
        }
    });

    if(maxLength > 0) {
        for(var i = 1; i < maxLength; i++){
            $('.new-schedule').trigger('click');
        }
    }
    
    if(event.is_package_program) {
        $('#alert-package').removeClass('display-zero');
    }

    $(document).on('click', '.clear-speaker', function(e) {
        e.preventDefault();
        var session = $(this).data('session');
        var priority = $(this).data('priority');
        epShowConfirm(_epLang('confirmClearSpeaker') || 'Remove this speaker from the session?', function() {
            clearSpeaker(session, priority);
        });
    });

    fetchFormData();
    fetchSpeakerData();
    initEventHandlers(0);
    updateSessionCounter();
});

function initEventHandlers(index) {
    var topicPlaceholder = $('#topic_' + index).data('placeholder') || 'Pilih kategori acara...';
    $('#topic_' + index).select2({
        placeholder: topicPlaceholder,
        allowClear: true,
    });

    updateAddressGroupForIndex(index);

    // Datepicker untuk tanggal sesi (agar kalender jalan di form & clone)
    var $dateInput = $('#datepicker_' + index);
    if ($dateInput.length && !$dateInput.hasClass('hasDatepicker')) {
        $dateInput.datepicker(getDatepickerOptions());
    }

    // Online/Offline toggle — change label/placeholder, keep field visible
    $('.set-schedule[data-index="' + index + '"] .btn-group-toggle input[type="radio"]').on('click', function() {
        var event = JSON.parse(localStorage.getItem(stgEventKey)) || [];
        if($(this).is(':checked')) {
            $(this).parent().addClass('btn-solid').removeClass('btn-default');
        }

        if($('#online_' + index).is(':checked')) {
            $('.set-schedule[data-index="' + index + '"] .btn-group-toggle label').first().removeClass('btn-solid').addClass('btn-default');
            $('.set-schedule[data-index="' + index + '"] .btn-group-toggle label').last().addClass('btn-solid').removeClass('btn-default');
            $('#address_' + index).val('');
            event.schedules[index] = event.schedules[index] || {};
            event.schedules[index].address = '';
        } else {
            $('.set-schedule[data-index="' + index + '"] .btn-group-toggle label').last().removeClass('btn-solid').addClass('btn-default');
            $('.set-schedule[data-index="' + index + '"] .btn-group-toggle label').first().addClass('btn-solid').removeClass('btn-default');
        }

        updateAddressGroupForIndex(index);
        event.schedules[index] = event.schedules[index] || {};
        event.schedules[index].is_offline = $('input[name=is_offline_' + index + ']:checked').val();
        localStorage.setItem(stgEventKey, JSON.stringify(event));
    });
    
    $('#remove_' + index).on('click', function() {
        epShowConfirm(_epLang('confirmRemoveSchedule') || 'Remove this schedule?', function() {
            removeSchedule(index);
        });
    });

    $('.find-speaker').on('click', function(e) {
        e.preventDefault();
        var priorityValue = $(this).data('priority');
        var sessionValue = $(this).data('session');
        var isUpdateValue = $(this).data('update');
        var newUrl = $(this).attr('href') 
                    + '?priority=' + encodeURIComponent(priorityValue) 
                    + '&session=' + encodeURIComponent(sessionValue) 
                    + '&update=' + encodeURIComponent(isUpdateValue);
        window.location.href = newUrl;
    });
    
    function updateDurationAndValidation(idx) {
        var start = $('#time_start_' + idx).val();
        var end = $('#time_end_' + idx).val();
        var $err = $('#ep-time-error_' + idx);
        var $wrap = $('#ep-duration-wrap_' + idx);
        var $dur = $('#ep-duration_' + idx);
        if (!start || !end) { $err.hide(); $wrap.hide(); return; }
        var startMin = parseTimeToMinutes(start);
        var endMin = parseTimeToMinutes(end);
        if (isNaN(startMin) || isNaN(endMin)) { $err.hide(); $wrap.hide(); return; }
        if (endMin <= startMin) {
            $err.text(_epLang('timeEndError') || 'Waktu selesai harus setelah waktu mulai.').show();
            $wrap.hide();
            return;
        }
        $err.hide();
        var mins = endMin - startMin;
        var h = Math.floor(mins / 60);
        var m = mins % 60;
        var durText = (h ? h + ' jam ' : '') + (m ? m + ' menit' : '').trim() || '0 menit';
        $dur.text(durText);
        $wrap.show();
    }
    $(`#time_start_${index}, #time_end_${index}`).timepicker({
        timeFormat: 'HH:mm',
        interval: 30,
        dynamic: false,
        dropdown: true,
        change: function() {
            updateDurationAndValidation(index);
            var reservations = JSON.parse(localStorage.getItem(stgReservationsKey)) || [];
            if (reservations.length > 0) {
                reservations.forEach(function (speaker, key) {
                    if(index == speaker.session) {
                        reservations[key].price = calculatePrice(parseFloat(speaker.base_price), index, speaker.priority);
                        localStorage.setItem(stgReservationsKey, JSON.stringify(reservations));
                    }
                });
            }
            var lastCurrentPath = $(location).attr('href').split('/').pop();
            if(lastCurrentPath != 'event-planner') $(this).trigger('change');
        }
    });
    updateDurationAndValidation(index);

    var event = JSON.parse(localStorage.getItem(stgEventKey)) || [];
    if(!$.isEmptyObject(event) && event.is_package_program) {
        $('.col-action').css('display', 'none');
        $('.new-schedule, .btn-hapus').attr('disabled', true);
        $(`input:not(.address, .datepicker, .timepicker, #fullname, #email, #phone_number), 
            input[type="radio"], 
            textarea, 
            select`).attr('disabled', true);
    }
}
    
function getDatepickerOptions() {
    var regional = ($.datepicker && $.datepicker.regional && $.datepicker.regional['id']) ? $.datepicker.regional['id'] : {};
    return $.extend({}, regional, {
        dateFormat: 'dd/mm/yy',
        minDate: 0,
        dayNamesMin: (regional.dayNamesShort || ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'])
    });
}

$(document).on('focus', '.datepicker', function() {
    var $el = $(this);
    if (!$el.hasClass('hasDatepicker')) {
        $el.datepicker(getDatepickerOptions());
    }
    $el.datepicker('show');
});

function removeSchedule(index) {
    var event = JSON.parse(localStorage.getItem(stgEventKey)) || [];
    var reservations = JSON.parse(localStorage.getItem(stgReservationsKey)) || [];

    event.schedules = event.schedules.filter(schedule => schedule.session_id !== index);
    reservations = reservations.filter(reservation => reservation.session != index);

    localStorage.setItem(stgEventKey, JSON.stringify(event));
    localStorage.setItem(stgReservationsKey, JSON.stringify(reservations));

    $('#schedule_' + index).slideUp(300, function() {
        $(this).remove();
        updateSessionCounter();
    });
}

function updateSessionCounter() {
    var total = $('.set-schedule').length;
    var sessionOf = _epLang('sessionOf') || 'Sesi :n dari :total';
    var text = total <= 0 ? '' : (sessionOf.replace(':n', '1').replace(':total', total));
    $('#epSessionCounter').text(text);
}

function parseTimeToMinutes(timeStr) {
    if (!timeStr || typeof timeStr !== 'string') return NaN;
    var parts = timeStr.trim().split(/[:\s]/);
    if (parts.length < 2) return NaN;
    var h = parseInt(parts[0], 10);
    var m = parseInt(parts[1], 10);
    if (isNaN(h) || isNaN(m)) return NaN;
    return h * 60 + m;
}

function updateAddressGroupForIndex(idx) {
    var isOnline = $('#online_' + idx).is(':checked');
    var $address = $('#address-group_' + idx);
    var $online = $('#online-fields-group_' + idx);
    if ($address.length) {
        if (isOnline) { $address.hide(); $('#address_' + idx).val(''); } else { $address.show(); }
        if ($('#platform_' + idx).length) $('#platform_' + idx).val('');
        if ($('#link_meeting_' + idx).length) $('#link_meeting_' + idx).val('');
    }
    if ($online.length) {
        if (isOnline) $online.slideDown(200); else $online.slideUp(200);
    }
}

// Speaker table js
function fetchFormData() {
    var storedEvent = localStorage.getItem(stgEventKey);
    if (storedEvent) {
        var event = JSON.parse(storedEvent);
        $('#is_package_program').val(event.is_package_program);
        $('#event_name').val(event.event_name);
        $('#event_category_id').val(event.event_category_id).trigger('change');
        $('#description').val(event.description ? event.description.trim() : '');

        event.schedules.forEach(function (schedule, index) {
            if(schedule.is_offline == 1) {
                $('#offline_' + index).prop('checked', true);
                $('#online_' + index).prop('checked', false);
            } else {
                $('#offline_' + index).prop('checked', false);
                $('#online_' + index).prop('checked', true);
            }
            
            if($('#online_' + index).is(':checked')) {
                $('#online_' + index).parent().addClass('btn-solid').removeClass('btn-default');
                $('#offline_' + index).parent().addClass('btn-default').removeClass('btn-solid');
            } else {
                $('#offline_' + index).parent().addClass('btn-solid').removeClass('btn-default');
                $('#online_' + index).parent().addClass('btn-default').removeClass('btn-solid');
            }

            updateAddressGroupForIndex(index);
            if (schedule.is_offline == 1 || !schedule.is_offline) {
                $('#address_' + index).val(schedule.address || '');
                if ($('#link_meeting_' + index).length) $('#link_meeting_' + index).val('');
            } else {
                if ($('#link_meeting_' + index).length) $('#link_meeting_' + index).val(schedule.address || '');
                $('#address_' + index).val('');
            }
            $('#topic_' + index).val(schedule.topic_id).trigger('change');
            $('#session_name_' + index).val(schedule.session_name);
            $('#datepicker_' + index).val(schedule.date);
            $('#time_start_' + index).val(schedule.time_start);
            $('#time_end_' + index).val(schedule.time_end);
        });
        
        // if(!event.is_package_program && (event.event_id == null || event.event_id == undefined)) {
        //     $('input[name="_token"]').val(event._token);
        // }
    }
}

function fetchSpeakerData() {
    let reservations = JSON.parse(localStorage.getItem(stgReservationsKey)) || [];
    
    if (reservations.length > 0) {
        // Create a map to keep only the last occurrence of each priority-session combination
        const uniqueReservations = new Map();
        for (let i = reservations.length - 1; i >= 0; i--) {
            const speaker = reservations[i];
            const key = `${speaker.priority}-${speaker.session}`;
            if (!uniqueReservations.has(key)) {
                uniqueReservations.set(key, speaker);
            }
        }
        
        // Convert the map values back to an array
        reservations = Array.from(uniqueReservations.values()).reverse();

        // Populate the speaker data in the DOM
        reservations.forEach(function (speaker) {
            let suffix = speaker.priority + '_' + speaker.session;
            $('#speaker-name-' + suffix).text(speaker.name);
            $('#expertise-' + suffix).text(speaker.expertise);
            $('#company-' + suffix).text(speaker.company);
            $('#price-' + suffix).text(formatRupiah(speaker.price));
            $('#link-' + suffix).text(_epLang('changeSpeaker') || 'Ubah');
            $('#clear-' + suffix).html('<a class="clear-speaker" data-priority="' + speaker.priority + '" data-session="' + speaker.session + '">' + (_epLang('clear') || 'Clear') + '</a>');
            $('#speaker-name-' + suffix).closest('td.ep-speaker-name-cell').addClass('has-speaker');

            if(!speaker.schedule_speaker_id) {
                // Hanya kalkulasi ketika buat event baru
                calculatePrice(parseFloat(speaker.base_price), speaker.session, speaker.priority);
            }
        });

        localStorage.setItem(stgReservationsKey, JSON.stringify(reservations));
    }
}

function clearSpeaker(session, priority) {
    var reservations = JSON.parse(localStorage.getItem(stgReservationsKey)) || {};
    for (var slot in reservations) {
        let deletedSpeaker = reservations[slot]['name'];
        if (reservations[slot]['session'] == session && reservations[slot]['priority'] == priority) {
            let suffix = priority + '_' + session;
            $('#speaker-name-' + suffix).text('');
            $('#expertise-' + suffix).text('');
            $('#company-' + suffix).text('');
            $('#price-' + suffix).text('');
            $('#link-' + suffix).text(priority === 1 ? (_epLang('searchSpeaker') || 'Cari') : (_epLang('addBackupShort') || '+ Tambah'));
            $('#clear-' + suffix).html('');
            $('#speaker-name-' + suffix).closest('td.ep-speaker-name-cell').removeClass('has-speaker');

            delete reservations[slot];
            reservations = reservations.filter(function(item) {
                return item !== null;
            });

            // Save the updated reservations back to localStorage
            localStorage.setItem(stgReservationsKey, JSON.stringify(reservations));

            showMessage((_epLang('speakerRemoved') || 'Speaker removed from session.'), 'success');
            return;
        }
    }
}

function displayFileName() {
    const input = document.getElementById('event_poster');
    const fileName = input.files[0] ? input.files[0].name : (_epLang('noFileChosen') || 'No file chosen');
    document.getElementById('fileName').textContent = fileName;
}