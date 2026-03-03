<!-- Modal Speaker Session and Priority -->
<div class="modal fade" id="speakerSessionModal" tabindex="-1" aria-labelledby="speakerSessionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="speakerSessionModalLabel">Pilih Sesi Pembicara</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" data-target="<?php echo e(url('/')); ?>" aria-label="Close"><i class="fa fa-times" style="font-size: 13pt;"></i></button>
        </div>
        <div class="modal-body">
            <p>
                Silakan pilih sesi dan prioritas untuk pembicara yang dipilih:
            </p>
            <div class="session-option"></div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-line" data-bs-dismiss="modal">Batal</button>
            <button type="button" class="btn btn-solid" id="confirm-speaker-session" disabled>Konfirmasi</button>
        </div>
        </div>
    </div>
</div><?php /**PATH /Volumes/Data/Kerja/IDSpeakerNew/idspeakers/Evenio/resources/views/Pages/Speakers/modal-speaker-session.blade.php ENDPATH**/ ?>