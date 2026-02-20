<div class="modal fade" id="pickup_re_schedule_modal" tabindex="-1" role="dialog" aria-labelledby="rescheduleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rescheduleModalLabel">{{ __('parcel.pickup_re_schedule') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="pickup_reschedule_form" action="{{ route('parcelhub.status.update') }}" method="post">
                @csrf
                <input type="hidden" class="modal_parcel_id" id="modal_parcel_id" value="" name="parcel_id" />
                <input type="hidden" name="parcelhub_id" class="modal_parcel_id" value="" />
                <input type="hidden" name="parcel_status" value="{{ \App\Enums\ParcelStatus::PICKUP_RE_SCHEDULE }}" />
                <div class="modal-body">
                    <div class="form-group">
                        <label for="delivery_man_search_reschedule">{{ __('parcel.pickup_man')}}</label> <span class="text-danger">*</span>
                        <div class="form-control-wrap deliveryman-search">
                            <select id="delivery_man_search_reschedule" class="form-control delivery_man_search " name="delivery_man_id" data-url="{{ route('parcelhub.deliveryman.search') }}" >
                                <option selected disabled>Select delivery man</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="date">{{ __('parcel.date') }} <span class="required">*</span></label>
                        <div class="form-control-wrap">
                            <input type="date" class="form-control" name="date" id="date" required>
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
