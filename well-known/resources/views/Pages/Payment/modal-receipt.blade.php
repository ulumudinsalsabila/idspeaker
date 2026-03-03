<div class="modal fade" id="zoomModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="">
                <img id="zoomedImage" src="{{ $uploadedFileUrl ? asset('assets/images/payment-proof/' . $uploadedFileUrl) : '' }}" alt="Zoomed Image" style="width: 100%;">
            </div>
        </div>
    </div>
</div>