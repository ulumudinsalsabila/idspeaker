$(document).ready(function() {
    let selectedStatus = 'all';

    $('input[name="daterange"]').daterangepicker({
        locale: {
            format: 'DD MMM YYYY', 
            separator: ' - ', 
            applyLabel: 'Terapkan',
            cancelLabel: 'Batal', 
            fromLabel: 'Dari', 
            toLabel: 'Ke', 
            customRangeLabel: 'Custom',
            daysOfWeek: ['Mg', 'Sn', 'Sl', 'Rb', 'Km', 'Jm', 'Sb'], // Days
            monthNames: [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ],
        },
        singleDatePicker: false,
        autoUpdateInput: false,
        maxDate: moment(),
    });

    $('input[name="daterange"]').on('apply.daterangepicker', function(ev, picker) {
        $(this).val(picker.startDate.format('DD MMM YYYY') + ' - ' + picker.endDate.format('DD MMM YYYY'));
        fetchData(1);
    });
  
    $('input[name="daterange"]').on('cancel.daterangepicker', function(ev, picker) {
        $(this).val('');
        fetchData(1);
    });

    // Handle status button click
    $('.status-button').on('click', function () {
        $('.status-button').removeClass('active');
        $(this).addClass('active');
        selectedStatus = $(this).data('status');
        fetchData(1);
    });

    $('#eventCategorySelect').on('change', function() {
        fetchData(1);
    });

    // Handle Enter key press in filter inputs
    $('#filterForm input').on('keypress', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault(); // Prevent form submission or page refresh
            fetchData(1);
        }
    });

    // Handle reset button
    $('.reset-filter').on('click', function () {
        $('#filterForm')[0].reset();
        $('.status-button').removeClass('active');
        $('.status-button[data-status="all"]').addClass('active');
        $('.select2').val('all').trigger('change');
        selectedStatus = 'all';
        fetchData(1);
    });

    // Handle load more
    $('#loadMore').on('click', function (e) {
        e.preventDefault();
        const nextPage = $(this).data('next-page') || 2;
        fetchData(nextPage);
    });

    // function fetchData(page, replace = true) {
    function fetchData(page) {
        var filters = serializeArrayToObject($('#filterForm').serializeArray());
        $.each(filters, function(i, field) {
            filters.status = $('.status-button.active').data('status')
        });

        $('#loadMore').hide();
        $('#loader-data').show();

        $.ajax({
            url: '/my-reservation',
            method: 'GET',
            data: {
                page: page,
                ...filters
            },
            beforeSend: function() {
                $('#loader-data').show();
            },
            success: function (data) {
                if (page === 1) {
                    $('#reservation-list').html(data.html); // Replace the content
                } else {
                    $('#reservation-list').append(data.html); // Append for Load More
                }

                if (data.nextPage <= data.lastPage) {
                    $('#loadMore').show();
                } else {
                    $('#loadMore').hide();
                }

                $('#loader-data').hide();
            },
            error: function(xhr, status, error) {
                console.log("Error: ", error);
                $('#loader-data').hide();
            }
        });
    }

    function serializeArrayToObject(formArray) {
        var formObject = {};
        $.each(formArray, function(i, field) {
            formObject[field.name] = field.value;
        });
        return formObject;
    }

    $('#btn-payment-method').on('click', function() {
        $('#paymentMethod').modal('show');
    });

    $('#submit-payment-method').on('click', function() {
        var method = $('input[name=payment_method]:checked').val();
        var paymentUrl = '/payment/' + method + '/' + encryptedEventId;
        location.replace(paymentUrl);
    });

    $('#btn-download-quotation').on('click', function() {
        fetch($('#btn-download-quotation').data('url'), {
            method: 'GET'
        })
        .then(response => response.blob())
        .then(blob => {
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'Lifeguru_Quotation.pdf';
            document.body.appendChild(a);
            a.click();
            a.remove();
        })
        .catch(error => {
            console.error('Error generating quotation:', error);
        });
    })
});