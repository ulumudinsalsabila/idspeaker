<div class="modal fade" id="paymentMethod" tabindex="-1" aria-labelledby="paymentMethodLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentMethodLabel">Metode Pembayaran</h5>
                <button type="button" class="btn-close" id="close-confirm" data-bs-dismiss="modal" data-target="{{ url('/') }}" aria-label="Close"><i class="fa fa-times" style="font-size: 13pt;"></i></button>
            </div>
            <div class="modal-body">
                <p>
                    Silakan pilih metode pembayaran Anda:
                </p>
                <div class="col-sm-12 option-session">
                    <div>
                        <input 
                            class="form-check-input session-radio" 
                            type="radio" 
                            name="payment_method" 
                            id="transfer-payment" 
                            value="transfer"
                            checked>
                        <label class="form-check-label" for="transfer-payment">
                            <strong>Transfer</strong>
                        </label>
                    </div>
                </div>
                <div class="col-sm-12 option-session">
                    <div>
                        <input 
                            class="form-check-input session-radio" 
                            type="radio" 
                            name="payment_method" 
                            id="quotation-payment" 
                            value="quotation">
                        <label class="form-check-label" for="quotation-payment">
                            <strong>Quotation</strong>
                        </label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="submit-payment-method" class="btn btn-solid">Selanjutnya</button>
            </div>
        </div>
    </div>
</div>