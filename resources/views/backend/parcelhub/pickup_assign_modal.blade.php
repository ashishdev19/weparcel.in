<div class="modal fade" id="pickup_assign_modal" tabindex="-1" role="dialog" aria-labelledby="pickupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pickupModalLabel">{{ __('parcel.pickup_man_assign') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="pickup_assign_form" action="{{ route('parcelhub.status.update') }}" method="post">
                @csrf
                <input type="hidden" class="modal_parcel_id" id="modal_parcel_id" value="" name="parcel_id" />
                <input type="hidden" name="parcelhub_id" class="modal_parcel_id" value="" />
                <input type="hidden" name="parcel_status" value="{{ \App\Enums\ParcelStatus::PICKUP_ASSIGN }}" />
                <div class="modal-body">
                    <div class="form-group">
                        <label for="delivery_man_search_assign">{{ __('parcel.pickup_man') }} <span class="text-danger">*</span></label>
                        <div class="form-control-wrap deliveryman-search">
                            <select id="delivery_man_search_assign" class="form-control delivery_man_search" name="delivery_man_id" data-url="{{ route('parcelhub.deliveryman.search') }}" style="width: 100%;">
                                <option value="" disabled selected>Select delivery man</option>
                            </select>
                            @error('delivery_man_id')
                                <small class="text-danger mt-2">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="note">{{ __('parcel.note')}}</label>
                        <div class="form-control-wrap">
                            <textarea class="form-control" name="note" rows="4"></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="checkbox">
                            <input id="send_sms_pickuman" name="send_sms_pickuman" type="checkbox">
                            <span>Send SMS for pickup man</span>
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="checkbox">
                            <input id="send_sms_merchant" name="send_sms_merchant" type="checkbox">
                            <span>Send SMS for merchant</span>
                        </label>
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