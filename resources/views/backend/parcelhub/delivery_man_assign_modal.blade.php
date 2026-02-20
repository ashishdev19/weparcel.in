<div class="modal fade" id="delivery_man_assign_modal" tabindex="-1" role="dialog" aria-labelledby="deliveryManAssignModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deliveryManAssignModalLabel">{{ __('parcelStatus.'.\App\Enums\ParcelStatus::DELIVERY_MAN_ASSIGN) }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="delivery_man_assign_form" action="{{ route('parcelhub.status.update') }}" method="post">
                @csrf
                <input type="hidden" class="modal_parcel_id" id="modal_parcel_id" value="" name="parcel_id" />
                <input type="hidden" name="parcelhub_id" class="modal_parcel_id" value="" />
                <input type="hidden" name="parcel_status" value="{{ \App\Enums\ParcelStatus::DELIVERY_MAN_ASSIGN }}" />
                <div class="modal-body">
                    <div class="form-group">
                        <label for="deliveryman">{{ __('parcel.deliveryman')}} <span class="required">*</span></label>
                        <div class="form-control-wrap">
                            <select class="form-control" style="width: 100%" name="deliveryman" id="deliveryman" data-url="{{ route('parcelhub.deliveryman.search') }}" required>
                                <option value="">{{ __('menus.select') }} {{ __('deliveryman.title') }}</option>
                            </select>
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