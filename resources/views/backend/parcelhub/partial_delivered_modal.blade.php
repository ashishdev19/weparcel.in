<div class="modal fade" id="partial_delivered_modal" tabindex="-1" role="dialog" aria-labelledby="partialDeliveredModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="partialDeliveredModalLabel">{{ __('parcelStatus.'.\App\Enums\ParcelStatus::PARTIAL_DELIVERED) }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="partial_delivered_form" action="{{ route('parcelhub.status.update') }}" method="post">
                @csrf
                <input type="hidden" class="modal_parcel_id" id="modal_parcel_id" value="" name="parcel_id" />
                <input type="hidden" name="parcelhub_id" class="modal_parcel_id" value="" />
                <input type="hidden" name="parcel_status" value="{{ \App\Enums\ParcelStatus::PARTIAL_DELIVERED }}" />
                <div class="modal-body">
                    <div class="form-group">
                        <label for="collected_amount">{{ __('parcel.collectedAmount') }}</label>
                        <div class="form-control-wrap">
                            <input type="number" step="0.01" class="form-control" name="collected_amount" id="collected_amount">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="note">{{ __('parcel.note')}}</label>
                        <div class="form-control-wrap">
                            <textarea class="form-control" name="note" rows="4" id="note"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: none; padding-top: 0;">
                    <button type="button" class="btn btn-danger" style="border-radius: 20px;" data-dismiss="modal">{{ __('levels.cancel') }}</button>
                    <button type="submit" class="btn btn-primary" style="border-radius: 20px;">{{ __('levels.save') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
