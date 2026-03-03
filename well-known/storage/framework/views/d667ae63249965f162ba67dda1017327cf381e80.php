<!DOCTYPE html>
<!-- Coding By CodingNepal - codingnepalweb.com -->
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="IDSpeaker Template">
    <meta name="keywords" content="IDSpeaker, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>IDSpeaker</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Work+Sans:400,500,600,700,800,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">

    <!-- Css Styles  -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/bootstrap.min.css')); ?>" type="text/css">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/font-awesome.min.css')); ?>" type="text/css">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/elegant-icons.css')); ?>" type="text/css">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/owl.carousel.min.css')); ?>" type="text/css">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/magnific-popup.css')); ?>" type="text/css">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/slicknav.min.css')); ?>" type="text/css">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/style.css')); ?>" type="text/css">

    <!-- Site Title -->
    <title><?php echo option('SiteTitle'); ?></title>

    <style type="text/css">
        @font-face {
            font-family: OptimusPrinceps;
            src: url("<?php echo e(public_path('fonts/PublicSans-Medium.tff')); ?>");
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        button,
        a,
        div,
        p,
        li {
            font-family: "OptimusPrinceps", sans-serif !important;
        }

        section.book-section {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            width: 100%;
            padding: 0 10px;
            background-color: #F7F9FA;
        }

        .book {
            display: flow;
            align-items: center;
            justify-content: center;
            padding: 3% 0%;
            margin-bottom: 5%;
        }

        section::before {
            content: "";
            position: absolute;
            width: 100%;
            height: 100%;
            background-position: center;
            background-size: cover;
            background-color: #F7F9FA;
        }

        .wrapper {
            width: 900px;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        form {
            display: flex;
            flex-direction: column;
            font-size: 11pt;
        }

        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            text-align: left;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }
        .schedule-section {
            margin-top: 20px;
            border: 1px solid #ccc;
            padding: 20px;
        }

        .schedule {
            margin: 3.5% 2% 1% 2%;
        }

        .speakers-list {
            margin-top: 15px;
        }
        .speakers-list .speaker-item {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            border-bottom: 1px solid #ccc;
        }

        .btn-normal {
            background-color: #146EBE;
            border: none;
            color: white;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            padding: 5px 15px;
            margin: 0px 2px;
            cursor: pointer;
            border-radius: 7px;
            transition-duration: 0.4s;
            border: 2px solid #146EBE;
        }

        .btn-normal:hover {
            background-color: white;
            color: #146EBE;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
            border: 2px solid #146EBE;
        }
        
        #date {
            width: 25%;
            float: left;
            margin-right: 20px;
        }

        #time {
            width: 20%;
            float: left;
        }

        #title-page {
            font-weight: bold;
            margin-bottom: 15px;
            color: #43434c;
        }

        .box {
            border-radius: 10px;
            background-color: #FFFFFF;
            border-bottom: 2px solid #D3D7D8;
            margin-bottom: 2%;
        }

        .title-breadcrumbs a:hover{
            color: #0F82FF;
            text-decoration: underline;
        }

        input, select, textarea#description {
            border: 1px solid #9d9d9d;
            border-radius: 7px;
            padding: 8px 15px !important;
        }

        /* custom css select2 */
        .select2-container--default .select2-selection--single,
        .select2-container--default .select2-selection--multiple {
            border: 1px solid #9d9d9d !important;
            border-radius: 7px !important;
            padding-left: 10px !important;
            text-align: left !important;
        }

        .select2-container .select2-selection--single {
            height: 40px !important;
            padding-top: 5px !important;
        }

        .select2-container .select2-search--inline .select2-search__field {
            margin-bottom: 5px !important;
            height: 20px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 35px !important;
            width: 35px !important;
            top: 3px !important;
        }

        .btn-close {
            border: none;
            background: none;
        }
    </style>
</head>

<body>
    <?php echo $__env->make('partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <section class="book-section spad">
        <form method="post" action="">
            <div class="book">
                <div class="wrapper title-breadcrumbs">
                    <h3 id="title-page">Book Speaker</h3>
                    <span><a href="">Home</a> &raquo; Book Speaker</span>
                </div>
                <div class="wrapper box">
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label" for="event-name">Event Name</label>
                        <div class="col-sm-10">
                            <input type="text" id="event-name" name="event-name">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label" for="description">Description</label>
                        <div class="col-sm-10">
                            <textarea id="description" name="description" rows="4"></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label" for="location">Location</label>
                        <div class="col-sm-10">
                            <input type="text" id="location" name="location">
                        </div>
                    </div>
                </div>
                
                <div class="schedule row">
                    <div class="col-sm-8" style="text-align: left; padding-top: 5px;">
                        <h4>Schedule</h4>
                    </div>
                    <div class="col-sm-4" style="text-align: right;">
                        <button type="button" class="btn-normal new-schedule"><i class="fa fa-plus"></i>&nbsp; Add Schedule</button>
                    </div>
                </div>

                <div class="wrapper box set-schedule">
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label" for="topic">Topic</label>
                        <div class="col-sm-10">
                            <select class="topic" name="topic">
                                <!-- Options from master topics -->
                                <option></option>
                                <option value="Mining">Data Mining</option>
                                <option value="PHP">PHP</option>
                                <option value="JS">Javascript</option>
                                <option value="BigData">Big Data</option>
                                <option value="JAVA">Java</option>
                                <option value="REACT">ReactJS</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label" for="date-time">Date & Time</label>
                        <div class="col-sm-10">
                            <input type="date" id="date" name="date">
                            <input type="time" id="time" name="time">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label" for="speakers">Speakers</label>
                        <div class="col-sm-3">
                            <select class="speakers" name="speakers">
                                <!-- Options for speakers -->
                                <option></option>
                                <option value="MS">Muhajir Shiddiq</option>
                                <option value="FA">Ferdian Adhi</option>
                            </select>
                        </div>

                        <label class="col-sm-2 col-form-label" for="backup-speaker">Backup Speaker</label>
                        <div class="col-sm-5">
                            <select class="backup-speaker" name="backup-speaker" multiple="multiple">
                                <!-- Options for backup speakers -->
                                <option value="AL">Alabama</option>
                                <option value="WY">Wyoming</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="clone"></div>
                
                <div class="row">
                    <div class="col-sm-8" style="text-align: left; padding-top: 5px;">
                    </div>
                    <div class="col-sm-4" style="text-align: right;">
                        <button type="button" class="btn-normal btn-book" data-bs-toggle="modal" data-bs-target="#bookingModal">Book Speaker</button>
                    </div>
                </div>
            </div>
        </form>
    </section>

    <!-- Modal Structure -->
    <div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bookingModalLabel">Booking Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fa fa-times-circle"></i></button>
            </div>
            <div class="modal-body">
                <!-- Content for the modal goes here -->
                <p>Are you sure you want to confirm this booking?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                <button type="button" class="btn btn-primary">Yes</button>
            </div>
            </div>
        </div>
    </div>

    <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- Js Plugins -->
    <script src="<?php echo e(asset('assets/js/jquery-3.3.1.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/bootstrap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/jquery.magnific-popup.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/jquery.countdown.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/jquery.slicknav.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/owl.carousel.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/main.js')); ?>"></script>

    <!-- Include jQuery (required for Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Include Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- Include Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Bootstrap JS (with Popper.js for modal functionality) -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.new-schedule').click(function() {
                // Clone the set-schedule div and append it to the wrapper
                var newSchedule = $('.set-schedule').first().clone();
                newSchedule.find('input').val(''); // Clear input fields
                newSchedule.find('select').val(''); // Clear select fields
                $('.clone').append(newSchedule);

                // bugs
                // $('.topic').select2({
                //     placeholder: "Select topic", // Optional placeholder
                //     allowClear: true // Allows the user to clear the selection
                // });

                // $('.speakers').select2({
                //     placeholder: "Select main speaker", // Optional placeholder
                //     allowClear: true // Allows the user to clear the selection
                // });

                // $('.backup-speaker').select2({
                //     placeholder: "Select backup speakers", // Optional placeholder
                //     allowClear: true // Allows the user to clear the selection
                // });
            });

            $('.topic').select2({
                placeholder: "Select topic", // Optional placeholder
                allowClear: true // Allows the user to clear the selection
            });

            $('.speakers').select2({
                placeholder: "Select main speaker", // Optional placeholder
                allowClear: true // Allows the user to clear the selection
            });

            $('.backup-speaker').select2({
                placeholder: "Select backup speakers", // Optional placeholder
                allowClear: true // Allows the user to clear the selection
            });

            $('.btn-book').click(function() {
                $('#bookingModal').modal('show');
            });
        });
    </script>
</body>

</html><?php /**PATH /Volumes/Data/Kerja/IDSpeakerNew/idspeakers/Evenio/resources/views/Pages/book-speaker.blade.php ENDPATH**/ ?>