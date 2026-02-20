<div class="modal fade" id="transfer_to_hub_modal" tabindex="-1" role="dialog" aria-labelledby="transferHubModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="transferHubModalLabel">{{ __('parcelStatus.'.\App\Enums\ParcelStatus::TRANSFER_TO_HUB) }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="transfer_to_hub_form" action="{{ route('parcelhub.status.update') }}" method="post">
                @csrf
                <input type="hidden" class="modal_parcel_id" id="modal_parcel_id" value="" name="parcel_id" />
                <input type="hidden" name="parcelhub_id" class="modal_parcel_id" value="" />
                <input type="hidden" name="parcel_status" value="{{ \App\Enums\ParcelStatus::TRANSFER_TO_HUB }}" />
                <div class="modal-body">
                    <div class="form-group">
                        <label for="from_hub">{{ __('hub.from_hub')}}</label> <span class="required">*</span>
                        <div class="form-control-wrap">
                            <select class="form-control" name="from_hub_id" id="from_hub" required>
                                <option value="" disabled selected>Select From Hub</option>
                                @if(isset($hubs))
                                    @foreach ($hubs as $hub)
                                        <option value="{{ $hub->id }}">{{ $hub->company_name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="transfer_hub">{{ __('hub.to_hub')}}</label> <span class="required">*</span>
                        <div class="form-control-wrap">
                            <select class="form-control" name="hub_id" id="transfer_hub" required>
                                <option value="" disabled selected>Select To Hub</option>
                                @if(isset($hubs))
                                    @foreach ($hubs as $hub)
                                        <option value="{{ $hub->id }}">{{ $hub->company_name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="transfer_delivery_man">{{ __('parcel.transfer_delivery_man')}}</label> <span class="required">*</span>
                        <div class="form-control-wrap deliveryman-search">
                            <select id="transfer_delivery_man" class="form-control delivery_man_search" name="transfer_delivery_man_id" data-url="{{ route('parcelhub.deliveryman.search') }}" style="width: 100%;" required>
                                <option value="" disabled selected>Select Transfer Delivery Man</option>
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
