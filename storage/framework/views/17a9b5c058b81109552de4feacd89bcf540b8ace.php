<form method="post" id="eventForm" data-url="<?php echo e(route('event-planner.validate')); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <div class="book flex-fill">
        <div class="alert alert-info alert-dismissible fade show mb-4 display-zero" id="alert-package" role="alert">
            Acara dari <strong>Paket Program</strong> hanya bisa mengubah Alamat, Tanggal, dan Waktu acara.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="wrapper-book flex-lg-1 box">
            <div class="form-group row">
                <label class="col-sm-2 col-form-label required-symbol" for="event_name"><?php echo e(__('main.Event_Name')); ?></label>
                <div class="col-sm-10">
                    <input type="hidden" id="is_package_program" name="is_package_program">
                    <input type="text" id="event_name" name="event_name">
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label required-symbol" for="event_category"><?php echo e(__('main.Event_Category')); ?></label>
                <div class="col-sm-10">
                    <select class="select2 category" name="event_category" id="event_category_id">
                        <option></option>
                        <?php $__currentLoopData = $eventCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $eventCategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($eventCategory->event_category_id); ?>" data-name="<?php echo e($eventCategory->event_category_name); ?>"><?php echo e($eventCategory->event_category_name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label" for="description"><?php echo e(__('main.Event_Description')); ?></label>
                <div class="col-sm-10">
                    <textarea id="description" name="description" rows="4"></textarea>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label" for="event_category"><?php echo e(__('main.Event_Poster')); ?></label>
                <div class="col-sm-10 text-left">
                    <input type="file" class="form-control-file" id="event_poster" style="display: none;" name="event_poster" accept="image/*" onchange="displayFileName()">
                    <label for="event_poster" class="btn btn-line btn-upload" style="width: fit-content;">Upload File</label>
                    <span id="fileName" style="margin-left: 10px; vertical-align: text-bottom">Belum ada file yang dipilih</span>
                </div>

                <div class="offset-sm-2 col-sm-10">
                    <div class="preview-container-poster mb-3" id="previewContainer" style="position: relative; width: 300px; height: 400px;">
                        <img id="previewImagePoster" 
                            src="<?php echo e($uploadedFileUrl ? asset('assets/images/event-poster/' . $uploadedFileUrl) : ''); ?>" 
                            alt="Preview Poster" 
                            class="preview-image-poster" 
                            style="display: <?php echo e(isset($uploadedFileUrl) ? 'block' : 'none'); ?>;">
                        <div id="placeholderText" 
                            class="placeholder-text" 
                            style="display: <?php echo e(isset($uploadedFileUrl) ? 'none' : 'flex'); ?>;">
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
                <button type="button" class="btn btn-solid new-schedule"><i class="fa fa-plus"></i>&nbsp; <?php echo e(__('main.Add_Schedule')); ?></button>
            </div>
        </div>

        <?php echo $__env->make('Pages.EventPlanner.empty-schedule', ['topics' => $topics, 'eventId' => $eventId], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <div class="wrapper-book box set-schedule" data-index="0">
            <div class="form-group row">
                <label class="col-sm-2 col-form-label required-symbol" for="event_type_0"><?php echo e(__('main.Event_Type')); ?></label>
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
                <label class="col-sm-2 col-form-label required-symbol" for="address_0"><?php echo e(__('main.Address')); ?></label>
                <div class="col-sm-10">
                    <input type="text" id="address_0" name="address_0" class="address">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label required-symbol" for="topic_0"><?php echo e(__('main.Topic')); ?></label>
                <div class="col-sm-10">
                    <select class="topic" id="topic_0" name="topic_0">
                        <option></option>
                        <?php $__currentLoopData = $topics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $topic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($topic->topic_id); ?>" data-name="<?php echo e($topic->topic_name); ?>"><?php echo e($topic->topic_name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>
        
            <div class="form-group row">
                <label class="col-sm-2 col-form-label required-symbol" for="session_name_0"><?php echo e(__('main.Session_Name')); ?></label>
                <div class="col-sm-10">
                    <input type="text" id="session_name_0" name="session_name_0">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label required-symbol" for="date-time"><?php echo e(__('main.Date_Time')); ?></label>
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
                                        <a href="<?php echo e(url('/speakers')); ?>" class="find-speaker" 
                                            data-priority="1" 
                                            data-session="0"
                                            data-update="<?php echo e($eventId ?? 0); ?>">
                                            <span id="link-1_0">Cari</span>
                                        </a>
                                    </td>
                                </tr>
                                <?php for($prio = 2; $prio <= 4; $prio++): ?>
                                <tr>
                                    <td><?php echo e($prio); ?></td>
                                    <td>Pengganti</td>
                                    <td>
                                        <span id="speaker-name-<?php echo e($prio); ?>_0"></span>
                                        <input type="hidden" id="speaker-<?php echo e($prio); ?>_0" name="speaker-<?php echo e($prio); ?>_0">
                                        <input type="hidden" id="priority-<?php echo e($prio); ?>_0" name="priority-<?php echo e($prio); ?>_0" value="<?php echo e($prio); ?>">
                                    </td>
                                    <td class="text-left"><span id="expertise-<?php echo e($prio); ?>_0"></span></td>
                                    <td><span id="company-<?php echo e($prio); ?>_0"></span></td>
                                    <td class="text-right">
                                        <span id="price-<?php echo e($prio); ?>_0"></span>
                                        <input type="hidden" id="price-speaker-<?php echo e($prio); ?>_0" name="price-speaker-<?php echo e($prio); ?>_0">
                                    </td>
                                    <td class="col-action">
                                        <a href="<?php echo e(url('/speakers')); ?>" class="find-speaker" 
                                            data-priority="<?php echo e($prio); ?>" 
                                            data-session="0" 
                                            data-update="<?php echo e($eventId ?? 0); ?>">
                                            <span id="link-<?php echo e($prio); ?>_0">Cari</span>
                                        </a>
                                        <span id="clear-<?php echo e($prio); ?>_0"></span>
                                    </td>
                                </tr>
                                <?php endfor; ?>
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
                <?php if(isset($eventId)): ?>
                <button type="button" class="btn btn-solid btn-update" data-url="<?php echo e(route('event-planner.save-update')); ?>">Simpan Perubahan</button>
                <?php else: ?> 
                <button type="button" class="btn btn-solid btn-book"><?php echo e(__('main.Reservation')); ?></button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</form><?php /**PATH /home/mantradx/life-coach.id/resources/views/Pages/EventPlanner/forms.blade.php ENDPATH**/ ?>