function formatRupiah(number) {
    return new Intl.NumberFormat('id-ID', { 
        style: 'currency', 
        currency: 'IDR', 
        minimumFractionDigits: 0 
    }).format(number);
}

function formatDate(date) {
    // Split the date string by '-' and rearrange the parts
    const [year, month, day] = date.split('-');
    return `${day}-${month}-${year}`;
}

function formatTime(time) {
    // Split the time string by ':' and take the first two parts (hours and minutes)
    const [hours, minutes] = time.split(':');
    return `${hours}:${minutes}`;
}

function showMessage(message, type) {
    var alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    `;
    // Append to alert container
    $('#alert-container').append(alertHtml);

    // Fade out alert after 5 seconds
    setTimeout(function() {
        $('.alert').last().fadeOut(500, function() {
            $(this).remove();
        });
    }, 5000);
}

function initReservationButton() {
    var urlParams = new URLSearchParams(window.location.search);
    var priority = urlParams.get('priority');
    var session = urlParams.get('session');
    var eventId = urlParams.get('update');

    if (!localStorage.getItem('guest_id')) {
        localStorage.setItem('guest_id', 'GST_' + Math.random().toString(36).substring(2, 8));
    }

    var existingEvent = JSON.parse(localStorage.getItem('event')) || {};
    if(!$.isEmptyObject(existingEvent) && existingEvent.is_package_program && !eventId) {
        $('.reservasi-btn').attr('disabled', true);
    }
    
    $('.reservasi-btn').on('click', function () {
        var speakerData = {
            speaker_id: $(this).data('speaker-id'),
            name: $(this).data('speaker-name'),
            expertise: $(this).data('speaker-expertise'),
            company: $(this).data('speaker-company'),
            base_price: parseFloat($(this).data('speaker-price')),
            priority: priority,
            session: session
        };
        var urlDraft = $(this).data('target');
        
        if(session == null && priority == null) {
            // Reservasi dari halaman pembicara
            reservationBlank(speakerData, urlDraft);
        } else if(session != null && priority != null) {
            // Reservasi dari halaman event planner
            var evKey = 'event';
            if(eventId > 0) {
                evKey = 'event-' + eventId;
            } 
            var event = JSON.parse(localStorage.getItem(evKey)) || {};
            speakerData.price = calculatePrice(parseFloat(speakerData.base_price), speakerData.session, speakerData.priority, event.schedules[speakerData.session]);
            reservationEventPlanner(speakerData, eventId);
            if(eventId == null || eventId <= 0) {
                setTimeout(function() {
                    location.replace(urlDraft);
                }, 1000);
            }
        }
    });
}

function reservationBlank(speakerData, urlDraft) {
    var event = JSON.parse(localStorage.getItem('event')) || [];
    var reservations = JSON.parse(localStorage.getItem('reservations')) || [];
    if(reservations.length > 0) {
        // jika user sudah isi form event planner, tampilkan modal popup untuk pilih sesi speaker
        var htmlContent = '';
        htmlContent += `<div class="container">`;
        $('#speakerSessionModal').modal('show');
        if(!$.isEmptyObject(event)) {
            event.schedules.forEach(function(session) {
                htmlContent += `
                    <div class="col-sm-12 option-session">
                        <div>
                            <input 
                                class="form-check-input session-radio" 
                                type="radio" 
                                name="session_${event.event_category_id}" 
                                id="session_${session.session_id}" 
                                value="${session.session_id}">
                            <label class="form-check-label" for="session_${session.session_id}">
                                <strong>${session.session_name}</strong>
                            </label>
                        </div>

                        <div class="priority-container">
                            sebagai pembicara:
                        </div>

                        <div class="priority-container">
                            <select class="form-control custom-select" name="priority_${session.session_id}">
                                <option value="1">Utama</option>
                                <option value="2">Pengganti 1</option>
                                <option value="3">Pengganti 2</option>
                                <option value="4">Pengganti 3</option>
                            </select>
                        </div>
                    </div>`
            });
        } else {
            htmlContent += `
                <div class="col-sm-12 option-session">
                    <div>
                        <input 
                            class="form-check-input session-radio" 
                            type="radio" 
                            id="session_0" 
                            value="0">
                        <label class="form-check-label" for="session_0">
                            <strong>(Belum ada nama sesi)</strong>
                        </label>
                    </div>

                    <div class="priority-container">
                        sebagai pembicara:
                    </div>

                    <div class="priority-container">
                        <select class="form-control custom-select" name="priority_0">
                            <option value="1">Utama</option>
                            <option value="2">Pengganti 1</option>
                            <option value="3">Pengganti 2</option>
                            <option value="4">Pengganti 3</option>
                        </select>
                    </div>
                </div>`
        }

        htmlContent += `</div>`;
        $('.session-option').html(htmlContent);
        $('.select2').select2({
            placeholder: "-- Pilih --",
            allowClear: true,
        });

        $(".session-radio").change(function() {
            $(".priority-container").hide();
            $(this).closest('.option-session').find('.priority-container').show();
            $('#confirm-speaker-session').attr('disabled', false);
        });
    } else {
        // jika form event planner masih blank, langsung tambah speaker dan redirect ke halaman event planner
        speakerData.session = 0;
        speakerData.priority = 1;
        reservationEventPlanner(speakerData, 0);

        setTimeout(function() {
            location.replace(urlDraft);
        }, 1000);
    }

    $('#confirm-speaker-session').on('click', function(e) {
        e.preventDefault();
        var session = $('.session-radio:checked').val();
        speakerData.priority = $(`select[name=priority_${session}]`).find(':selected').val();
        speakerData.session = session;
        reservationEventPlanner(speakerData, 0);
    });

    $('#speakerSessionModal').on('hidden.bs.modal', function (e) {
        $('#confirm-speaker-session').attr('disabled', true);
        $('#confirm-speaker-session').unbind('click');
    });
}

function reservationEventPlanner(speakerData, eventId) {
    // Get the existing reservation data from localStorage
    var resKey = 'reservations';
    var evKey = 'event';
    if(eventId > 0) {
        resKey = 'reservations-' + eventId;
        evKey = 'event-' + eventId;
    } 
    
    var reservations = JSON.parse(localStorage.getItem(resKey)) || [];
    var event = JSON.parse(localStorage.getItem(evKey)) || [];
    var flagSuccess = true;
    reservations.forEach(function (speaker) {
        if(speaker.session == speakerData.session && speaker.speaker_id == speakerData.speaker_id) {
            flagSuccess = false;
        }        
    });

    if(flagSuccess) {
        reservations.push(speakerData);
        localStorage.setItem(resKey, JSON.stringify(reservations));

        // Auto simpan ke database ketika ubah/tambah speaker di edit reservasi
        if(eventId > 0) {
            var event = JSON.parse(localStorage.getItem(evKey)) || [];
            var reservations = JSON.parse(localStorage.getItem(resKey)) || [];
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            const token = csrfToken.getAttribute('content');

            if(!$.isEmptyObject(event) && event.schedules.length > 0) {
                event.user_reservation_id = userLogin.user_id;
                event._token = token;
                event.schedules.forEach(schedule => {
                    schedule.speakers = [];
                    reservations.forEach(reservation => {
                        if (reservation.session == schedule.session_id) {
                            schedule.speakers.push(reservation);
                        }
                    });
                });
                delete event.event_poster;
            }

            var formData = new FormData();
            formData.append('_token', $('input[name="_token"]').val());
            formData.append('event', JSON.stringify(event)); 
            
            // Append schedules
            event.schedules.forEach((schedule, index) => {
                formData.append('schedules[' + index + ']', JSON.stringify(schedule)); 
            });
            
            $.ajax({
                url: '/save-update', 
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $("#overlay").css('display', 'flex');
                },
                success: function(response) {
                    showMessage('Pembicara '+ speakerData.name +' berhasil ditambahkan.', 'success');
                    $('#speakerSessionModal').modal('hide');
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
        } else {
            showMessage('Pembicara '+ speakerData.name +' berhasil ditambahkan.', 'success');
            $('#speakerSessionModal').modal('hide');
        }
    } else {
        showMessage(`Pembicara ${speakerData.name} sudah terdaftar di sesi yang sama.`, 'danger');
    }
}

function calculatePrice(basePrice = 0, session = 0, priority = 1, scheduleData = []) {
    var startTime = $('#time_start_' + session).val();
    var endTime = $('#time_end_' + session).val();

    if(startTime == undefined && endTime == undefined) {
        // Ketika update reservasi hours dapat dari localStorage
        startTime = scheduleData.time_start;
        endTime = scheduleData.time_end;
    }

    // Create event planner hours dapat dari form
    if (!startTime || !endTime) {
        $('#price-' + priority + '_' + session).text('N/A');
        $('#price-speaker-' + priority + '_' + session).val('');
        return;
    }
    
    // Hitung jumlah jam
    var start = new Date(`1970-01-01T${startTime}`);
    var end = new Date(`1970-01-01T${endTime}`);
    var hours = (end - start) / (1000 * 60 * 60);

    if (hours <= 0) {
        $('#price-' + priority + '_' + session).text('Invalid time');
        $('#price-speaker-' + priority + '_' + session).val('');
        return;
    }

    // Ganti variabel di formula dengan nilai
    let formula = priceFormula;
    $.each(priceVariables, function (key, value) {
        const regex = new RegExp(`\\b${key}\\b`, 'g'); // Cari variabel
        formula = formula.replace(regex, eval(`${value} * (${basePrice} * ${hours})`));
    });

    try {
        // Evaluasi formula
        const price = eval(`(${basePrice} * ${hours}) + ${formula}`);
        $('#price-' + priority + '_' + session).text(formatRupiah(price));
        $('#price-speaker-' + priority + '_' + session).val(formatRupiah(price));
        return price;
    } catch (error) {
        console.error('Error evaluating formula:', error);
        $('#price-' + priority + '_' + session).text('Error');
        $('#price-speaker-' + priority + '_' + session).val('');
    }
}