let formInitialized = false; // Flag to prevent first-load trigger
$(document).ready(function() {
    let scheduleIndex = 0;
    let isFormDirty = false; // Flag to track if the form is changed

    // Set the flag to true once the page fully loads
    $(window).on('load', function() {
        formInitialized = true;
    });

    // When the page tries to reload or the user navigates away
    window.onbeforeunload = function(e) {
        if (isFormDirty) {
            // Custom message for the alert (some browsers may not show this)
            return 'Perubahan yang belum disimpan akan hilang. Apakah Anda yakin ingin meninggalkan halaman ini?';
        }
    };

    // Clone the hidden schedule form and reset the fields
    $('.new-schedule').click(function() {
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

        if(formInitialized) { // Ketika klik Tambah Jadwal
            for(var priority = 1; priority <= 4; priority++) {
                $(`#link-${priority}_${scheduleIndex}`).css('display', 'none');
            }
        }
    });

    // submit from event planner
    $('.btn-book').click(function() {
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
                        $('#guestFormModal').modal('show');
                    } else {
                        showMessage(response.message, 'danger');
                    }
                },
                error: function(xhr, status, error) {
                    var err = JSON.parse(xhr.responseText);
                    showMessage(err.message, 'danger');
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
                        $('#reservationSuccessModal').modal('show');
                    } else {
                        showMessage(response.message, 'danger');
                    }
                },
                error: function(xhr, status, error) {
                    var err = JSON.parse(xhr.responseText);
                    showMessage(err.message, 'danger');
                },
                complete: function() {
                    $("#overlay").css('display', 'none');
                }
            });
        }
    });

    // submit guest form
    $('.btn-submit').click(function(e) {
        e.preventDefault();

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
                    $('#guestFormModal').modal('hide');
                    $('#reservationSuccessModal').modal('show');
                } else {
                    showMessage(response.message, 'danger');
                }
            },
            error: function(xhr, status, error) {
                var err = JSON.parse(xhr.responseText);
                showMessage(err.message, 'danger');
            },
            complete: function() {
                $("#overlay").css('display', 'none');
            }
        });
    });

    // submit update form
    $('.btn-update').click(function() {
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
                var err = JSON.parse(xhr.responseText);
                showMessage(err.message, 'danger');
            },
            complete: function() {
                $("#overlay").css('display', 'none');
            }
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
                formData.schedules[i] = {
                    is_offline: $(`input[name=is_offline_${i}]:checked`).val(),
                    address: $('#address_' + i).val(),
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

                $('#text-draft').text('Sedang menyimpan draft...');
                $('.info-saving-draft').fadeIn();
                setTimeout(function() {
                    $('#text-draft').text('Draft tersimpan!');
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

    fetchFormData();
    fetchSpeakerData();
    initEventHandlers(0);
});

function initEventHandlers(index) {
    $('#topic_' + index).select2({
        placeholder: "-- Pilih --",
        allowClear: true,
    });

    // Online/Offline toggle
    $('.btn-group-toggle input[type="radio"]').on('click', function() {
        var event = JSON.parse(localStorage.getItem(stgEventKey)) || [];
        if($(this).is(':checked')) {
            $(this).parent().addClass('btn-solid').removeClass('btn-default');
        }

        if($('#online_' + index).is(':checked')) {
            $(this).parent().prev().removeClass('btn-solid').addClass('btn-default');
            if($('#address-group_' + index).is(':visible')) {
                $('#offline_' + index).prop('checked', false);
                $('#online_' + index).prop('checked', true).trigger('change');
            }

            $('#address-group_' + index).hide();
            $('#address_' + index).val('');
            event.schedules[index].address = '';
        } else if($('#offline_' + index).is(':checked')) {
            $(this).parent().next().removeClass('btn-solid').addClass('btn-default');
            if($('#address-group_' + index).is(':hidden')) {
                $('#online_' + index).prop('checked', false);
                $('#offline_' + index).prop('checked', true).trigger('change');
            }

            $('#address-group_' + index).show();
        }

        event.schedules[index].is_offline = $(`input[name=is_offline_${index}]:checked`).val();
        localStorage.setItem(stgEventKey, JSON.stringify(event));
    });
    
    $('#remove_' + index).on('click', function() {
        removeSchedule(index);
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
    
    $(`#time_start_${index}, #time_end_${index}`).timepicker({
        timeFormat: 'HH:mm', 
        interval: 30,
        dynamic: false, 
        dropdown: true,
        change: function() {
            let reservations = JSON.parse(localStorage.getItem(stgReservationsKey)) || [];
            if (reservations.length > 0) {
                reservations.forEach(function (speaker, key) {
                    if(index == speaker.session) {
                        reservations[key].price = calculatePrice(parseFloat(speaker.base_price), index, speaker.priority);
                        localStorage.setItem(stgReservationsKey, JSON.stringify(reservations));
                    }
                });
            }

            let lastCurrentPath = $(location).attr('href').split('/').pop();
            if(lastCurrentPath != 'event-planner') {
                let element = $(this);
                element.trigger('change');
            }
        }
    });

    $(document).on('click', '.clear-speaker', function(e) {
        clearSpeaker($(this).data('session'), $(this).data('priority'));
    });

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
    
$(document).on('focus', '.datepicker', function() {
    $(this).datepicker($.extend({}, $.datepicker.regional['id'], { 
        dateFormat: 'dd-mm-yy',
        minDate: 0,
        dayNamesMin: $.datepicker.regional['id'].dayNamesShort
    }));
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
    });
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
                $('#address-group_' + index).hide();
                $('#online_' + index).parent().addClass('btn-solid').removeClass('btn-default');
                $('#offline_' + index).parent().addClass('btn-default').removeClass('btn-solid');
            } else {
                $('#offline_' + index).parent().addClass('btn-solid').removeClass('btn-default');
                $('#online_' + index).parent().addClass('btn-default').removeClass('btn-solid');
            }

            $('#address_' + index).val(schedule.address);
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
            $('#link-' + suffix).text('Ubah');
            $('#clear-' + suffix).html(`<a class="clear-speaker" data-priority="${speaker.priority}" data-session="${speaker.session}">Clear</a>`);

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
            $('#link-' + suffix).text('Cari');
            $('#clear-' + suffix).html('');

            delete reservations[slot];
            reservations = reservations.filter(function(item) {
                return item !== null;
            });

            // Save the updated reservations back to localStorage
            localStorage.setItem(stgReservationsKey, JSON.stringify(reservations));

            showMessage('Reservasi untuk ' + deletedSpeaker + ' berhasil dihapus.', 'success');
            return;
        }
    }
}

function displayFileName() {
    const input = document.getElementById('event_poster');
    const fileName = input.files[0]?.name || 'Belum ada file yang dipilih';
    document.getElementById('fileName').textContent = fileName;
}