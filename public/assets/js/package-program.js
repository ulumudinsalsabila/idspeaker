function toggleFilters(event) {
    if (event) event.preventDefault();
    var additionalFilters = $('#additional-filters');
    var chevronIcon = $('#togglePackageFilters .chevron-icon').length ? $('#togglePackageFilters .chevron-icon') : $(event && event.target).find('.chevron-icon');
    var isVisible = additionalFilters.is(':visible');
    chevronIcon.css('transform', 'rotate(' + (isVisible ? 0 : 180) + 'deg)');
    additionalFilters.stop().slideToggle(300);
}

$(document).ready(function() {
    var page = 2;
    var counter = $('.paket-box').length;

    // Slider price (may not exist if not yet expanded)
    var fromSlider = document.querySelector('#fromSlider');
    var toSlider = document.querySelector('#toSlider');
    var fromInput = document.querySelector('#fromInput');
    var toInput = document.querySelector('#toInput');

    function getFilters() {
        var o = {};
        $('#searchForm').find('input, select').each(function() {
            if (this.name && this.name !== '' && !$(this).prop('disabled')) o[this.name] = $(this).val();
        });
        if ($('#topicSelectDropdown').length && !$('#topicSelectDropdown').prop('disabled')) {
            o.topic = $('#topicSelectDropdown').val() || $('#topicHiddenInput').val();
        }
        return o;
    }

    function fetchData(page, filters = {}) {
        $('#loadMore').hide();
        $('#loader-data').show();
        var url = $('#searchForm').find('button[type="submit"]').data('url') || $('.home-search-btn').data('url');
        if (!url) url = $('.search-btn').data('url');

        $.ajax({
            url: url,
            type: 'GET',
            data: {
                page: page,
                ...filters,
                counter: counter
            },
            beforeSend: function() {
                $('#loader-data').show();
            },
            success: function(data) {
                // For Load More, append data; for Search/Reset, replace the content
                if (page === 1) {
                    $('#package-program-list').html(data.html); // Replace the content
                } else {
                    $('#package-program-list').append(data.html); // Append for Load More
                }

                if (data.nextPage <= data.lastPage) {
                    $('#loadMore').show();
                } else {
                    $('#loadMore').hide();
                }

                $('#loader-data').hide();
                counter += $(data.html).find('.paket-box').length;
                initializeTabs();
            },
            error: function(xhr, status, error) {
                console.log("Error: ", error);
                $('#loader-data').hide();
            }
        });
    }

    function initializeTabs() {
        $(document).off('click', '.tab-link');

        $(document).on('click', '.tab-link', function(e) {
            e.preventDefault();
            var tabID = $(this).data('tab');

            if ($(this).hasClass('active')) {
                $('#' + tabID).slideToggle(300);
                $('.tab-link').removeClass('active');
            } else {
                $('.tab-link').removeClass('active');
                $(this).addClass('active');
                $('.tab-pane').slideUp(300);
                $('#' + tabID).delay(300).slideDown(300);
            }
        });

        $(document).on('click', '.choose-package', function(e) {
            e.preventDefault();

            var urlDraft = $(this).data('url-draft');
            var eventID = $(this).data('event-id');
            var existingEvent = JSON.parse(localStorage.getItem('event')) || {};
            var reservations = JSON.parse(localStorage.getItem('reservations')) || [];

            if($.isEmptyObject(existingEvent) && reservations.length == 0) {
                // Jika draft acara kosong
                $.ajax({
                    url: '/get-package/' + eventID,
                    type: 'GET',
                    success: function(response) {
                        addPackageProgram(response);
                        showMessage('Paket berhasil ditambahkan ke rancangan acara.', 'success');
                        setTimeout(function() {
                            location.replace(urlDraft);
                        }, 1000);
                    },
                    error: function(xhr) {
                        var err = JSON.parse(xhr.responseText);
                        showMessage(err.message, 'danger');
                    }
                });
            } else {
                // Jika sudah ada draft
                $('#confirmAddPackage').modal('show');
                $('.btn-confirm-package').attr('data-event-id', eventID);
            }
        })
    }

    $(document).on('click', '.btn-confirm-package', function(e) {
        localStorage.removeItem('event');
        localStorage.removeItem('reservations');
        localStorage.removeItem('guest_id');
        var eventID = $(this).data('event-id');

        $.ajax({
            url: '/get-package/' + eventID,
            type: 'GET',
            success: function(response) {
                addPackageProgram (response);
                $('#confirmAddPackage').modal('hide');
                showMessage('Paket berhasil ditambahkan ke rancangan acara.', 'success');
                setTimeout(function() {
                    location.replace('/event-planner');
                }, 1000);
            },
            error: function(xhr) {
                var err = JSON.parse(xhr.responseText);
                showMessage(err.message, 'danger');
            }
        });
    });

    function addPackageProgram(response) {
        var eventData = response[0];
        if (!localStorage.getItem('guest_id')) {
            localStorage.setItem('guest_id', 'GST_' + Math.random().toString(36).substring(2, 8));
        }
        
        var existingEvent = JSON.parse(localStorage.getItem('event')) || {};
        if($.isEmptyObject(existingEvent)) {
            var reservations = [];
            var formData = {
                is_package_program: true,
                event_name: eventData.event_name,
                event_category_id: eventData.event_category_id,
                event_category_name: eventData.event_category_name,
                description: eventData.description,
                schedules: []
            };

            response.forEach(function(schedule, index) {
                var scheduleDate = (schedule.date || schedule.session_date) ? moment(schedule.date || schedule.session_date).format('DD-MM-YYYY') : moment().format('DD-MM-YYYY');
                formData.schedules[index] = {
                    is_offline: schedule.is_offline,
                    address: schedule.address || '',
                    topic_id: schedule.topic_id,
                    topic_name: schedule.topic_name,
                    session_id: index,
                    session_name: schedule.session_name,
                    date: scheduleDate,
                    time_start: schedule.time_start ? moment(schedule.time_start, 'HH:mm:ss').format('HH:mm') : '09:00',
                    time_end: schedule.time_end ? moment(schedule.time_end, 'HH:mm:ss').format('HH:mm') : '12:00'
                };

                schedule.speakers.forEach(function(speaker) {
                    var speakerData = {
                        speaker_id: speaker.speaker_id,
                        name: speaker.speaker_name,
                        expertise: speaker.expertise,
                        company: speaker.company,
                        price: speaker.price,
                        base_price: speaker.base_price,
                        priority: speaker.priority,
                        session: index
                    };

                    reservations.push(speakerData);
                });
            });

            localStorage.setItem('reservations', JSON.stringify(reservations));
            localStorage.setItem('event', JSON.stringify(formData));
        }
    }

    function serializeArrayToObject(formArray) {
        var formObject = {};
        $.each(formArray, function(i, field) {
            formObject[field.name] = field.value;
        });
        return formObject;
    }

    initializeTabs();

    $('#togglePackageFilters').on('click', function(e) {
        e.preventDefault();
        toggleFilters(e);
    });

    $('.reset-btn').on('click', function(e) {
        e.preventDefault();
        $('#searchForm').trigger("reset");
        $('.select2').val('all').trigger('change');
        $('#keyword').val('');
        $('#topicHiddenInput').val('all');
        $('#topicSelectDropdown').empty().append('<option value="all">-- Semua --</option>').attr('disabled', true);
        if (fromSlider && toSlider && typeof fillSlider === 'function') fillSlider(fromSlider, toSlider, '#C6C6C6', '#f76363', toSlider);
        page = 2;
        fetchData(1, getFilters());
    });

    $('#searchForm').on('submit', function(e) {
        e.preventDefault();
        page = 2;
        fetchData(1, getFilters());
    });

    $('#loadMore').on('click', function(e) {
        e.preventDefault();
        fetchData(page, getFilters());
        page++;
    });

    function bindPackageChipClick() {
        $('.home-search-trending-tag-package').off('click').on('click', function(e) {
            e.preventDefault();
            var cat = $(this).data('category');
            var categoryId = $(this).data('category-id');
            $('#categorySelect').val(cat || 'all');
            $('#topicHiddenInput').val('all');
            $('.home-search-trending-tag-package').removeClass('active');
            $(this).addClass('active');
            $('#topicSelectDropdown').attr('disabled', true).empty().append('<option value="all">-- Semua --</option>');
            if (categoryId && cat && cat !== 'all') {
                $('#topicSelectDropdown').append('<option>Loading...</option>');
                $.ajax({
                    url: '/topics-by-category/' + categoryId,
                    type: 'GET',
                    success: function(data) {
                        $('#topicSelectDropdown').empty().append('<option value="all">-- Semua --</option>');
                        $.each(data, function(index, topic) {
                            $('#topicSelectDropdown').append('<option value="' + topic.topic_name + '">' + topic.topic_name + '</option>');
                        });
                        $('#topicSelectDropdown').attr('disabled', false);
                        if ($('#topicSelectDropdown').hasClass('select2-hidden-accessible')) {
                            $('#topicSelectDropdown').trigger('change.select2');
                        }
                    },
                    error: function() {
                        $('#topicSelectDropdown').attr('disabled', false);
                    }
                });
            }
            page = 2;
            fetchData(1, getFilters());
        });
    }
    bindPackageChipClick();

    $('#topicSelectDropdown').on('change', function() {
        $('#topicHiddenInput').val($(this).val() || 'all');
    });

    $('#categorySelect').change(function() {
        var selectedOption = $(this).find('option:selected');
        var categoryId = selectedOption.data('id');
        $('#topicSelectDropdown').attr('disabled', true);
        if ($(this).val() === 'all') {
            $('#topicHiddenInput').val('all');
            $('#topicSelectDropdown').empty().append('<option value="all">-- Semua --</option>');
        } else if (categoryId) {
            $('#topicSelectDropdown').empty().append('<option>Loading...</option>');
            $.ajax({
                url: '/topics-by-category/' + categoryId,
                type: 'GET',
                success: function(data) {
                    $('#topicSelectDropdown').attr('disabled', false).empty().append('<option value="all">-- Semua --</option>');
                    $.each(data, function(index, topic) {
                        $('#topicSelectDropdown').append('<option value="' + topic.topic_name + '">' + topic.topic_name + '</option>');
                    });
                    if ($('#topicSelectDropdown').hasClass('select2-hidden-accessible')) $('#topicSelectDropdown').trigger('change.select2');
                },
                error: function() {
                    $('#topicSelectDropdown').attr('disabled', false);
                }
            });
        }
    });

    function controlFromInput(fromSlider, fromInput, toInput, controlSlider) {
        const [from, to] = getParsed(fromInput, toInput);
        fillSlider(fromInput, toInput, '#C6C6C6', '#f76363', controlSlider);
        if (from > to) {
            fromSlider.value = to;
            fromInput.value = formatRupiah(to);
        } else {
            fromSlider.value = from;
        }
    }

    function controlToInput(toSlider, fromInput, toInput, controlSlider) {
        const [from, to] = getParsed(fromInput, toInput);
        fillSlider(fromInput, toInput, '#C6C6C6', '#f76363', controlSlider);
        setToggleAccessible(toInput);
        if (from <= to) {
            toSlider.value = to;
            toInput.value = formatRupiah(to);
        } else {
            toInput.value = formatRupiah(from);
        }
    }

    function controlFromSlider(fromSlider, toSlider, fromInput) {
        const [from, to] = getParsed(fromSlider, toSlider);
        fillSlider(fromSlider, toSlider, '#C6C6C6', '#f76363', toSlider);
        if (from > to) {
            fromSlider.value = to;
            fromInput.value = formatRupiah(to);
        } else {
            fromInput.value = formatRupiah(from);
        }
    }

    function controlToSlider(fromSlider, toSlider, toInput) {
        const [from, to] = getParsed(fromSlider, toSlider);
        fillSlider(fromSlider, toSlider, '#C6C6C6', '#f76363', toSlider);
        setToggleAccessible(toSlider);
        if (from <= to) {
            toSlider.value = to;
            toInput.value = formatRupiah(to);
        } else {
            toInput.value = formatRupiah(from);
            toSlider.value = from;
        }
    }

    function getParsed(currentFrom, currentTo) {
        const from = parseInt(currentFrom.value, 10);
        const to = parseInt(currentTo.value, 10);
        return [from, to];
    }

    function fillSlider(from, to, sliderColor, rangeColor, controlSlider) {
        const rangeDistance = to.max - to.min;
        const fromPosition = from.value - to.min;
        const toPosition = to.value - to.min;
        controlSlider.style.background = `linear-gradient(
            to right,
            ${sliderColor} 0%,
            ${sliderColor} ${(fromPosition)/(rangeDistance)*100}%,
            ${rangeColor} ${((fromPosition)/(rangeDistance))*100}%,
            ${rangeColor} ${(toPosition)/(rangeDistance)*100}%, 
            ${sliderColor} ${(toPosition)/(rangeDistance)*100}%, 
            ${sliderColor} 100%
        )`;
    }

    function setToggleAccessible(currentTarget) {
        const toSlider = document.querySelector('#toSlider');
        if (Number(currentTarget.value) <= 0) {
            toSlider.style.zIndex = 2;
        } else {
            toSlider.style.zIndex = 0;
        }
    }

    fillSlider(fromSlider, toSlider, '#C6C6C6', '#f76363', toSlider);
    setToggleAccessible(toSlider);

    fromSlider.oninput = () => controlFromSlider(fromSlider, toSlider, fromInput);
    toSlider.oninput = () => controlToSlider(fromSlider, toSlider, toInput);
    fromInput.oninput = () => controlFromInput(fromSlider, fromInput, toInput, toSlider);
    toInput.oninput = () => controlToInput(toSlider, fromInput, toInput, toSlider);

});