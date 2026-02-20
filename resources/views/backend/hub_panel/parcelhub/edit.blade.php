@extends('backend.partials.master')
@section('title')
    {{ __('parcelhub.edit_title') }}
@endsection
@section('maincontent')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="card-title">{{ __('parcelhub.edit_title') }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('hub-panel.parcelhub.update', $parcelhub->id) }}" method="POST" id="parcelhubForm">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="hub_name">{{ __('parcelhub.hub') }}</label>
                                        <input type="text" id="hub_name" class="form-control" value="{{ $hub->company_name ?? '' }}" readonly aria-label="Hub Name">
                                    </div>
                                    <div class="form-group">
                                        <label for="sender_name">{{ __('parcelhub.sender_name') }} <span class="text-danger">*</span></label>
                                        <input type="text" name="sender_name" id="sender_name" class="form-control" value="{{ old('sender_name', $parcelhub->sender_name) }}" required aria-label="Sender Name">
                                        @error('sender_name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="sender_phone">{{ __('parcelhub.sender_phone') }} <span class="text-danger">*</span></label>
                                        <input type="text" name="sender_phone" id="sender_phone" class="form-control" value="{{ old('sender_phone', $parcelhub->sender_phone) }}" required pattern="\d{10}" title="Phone number must be 10 digits" maxlength="10" aria-label="Sender Phone">
                                        @error('sender_phone')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="sender_pincode">{{ __('parcelhub.sender_pincode') }} <span class="text-danger">*</span></label>
                                        <input type="text" name="sender_pincode" id="sender_pincode" class="form-control" value="{{ old('sender_pincode', $parcelhub->sender_pincode) }}" required pattern="\d{6}" title="Pincode must be 6 digits" maxlength="6" aria-label="Sender Pincode">
                                        @error('sender_pincode')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="sender_city">{{ __('parcelhub.sender_city') }} <span class="text-danger">*</span></label>
                                        <input type="text" name="sender_city" id="sender_city" class="form-control" value="{{ old('sender_city', $parcelhub->sender_city) }}" required aria-label="Sender City">
                                        @error('sender_city')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="sender_address">{{ __('parcelhub.sender_address') }} <span class="text-danger">*</span></label>
                                        <textarea name="sender_address" id="sender_address" class="form-control" rows="3" required aria-label="Sender Address">{{ old('sender_address', $parcelhub->sender_address) }}</textarea>
                                        @error('sender_address')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="invoice_no">{{ __('parcelhub.invoice_no') }}</label>
                                        <input type="text" name="invoice_no" id="invoice_no" class="form-control" value="{{ old('invoice_no', $parcelhub->invoice_no) }}" aria-label="Invoice Number">
                                        @error('invoice_no')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="category_id" class="mb-1">{{ __('parcelhub.category') }} <span class="text-danger">*</span></label>
                                        <select id="category_id" name="category_id" class="form-control select2" required aria-label="Parcel Category">
                                            <option value="">{{ __('menus.select') }} {{ __('parcelhub.category') }}</option>
                                            @foreach($deliveryCategories as $category)
                                                <option value="{{ $category->id }}" {{ old('category_id', $parcelhub->category_id) == $category->id ? 'selected' : '' }}>{{ $category->title }}</option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="weight">{{ __('parcelhub.weight') }} <span class="text-danger">*</span></label>
                                        <input type="number" name="weight" id="weight" class="form-control" step="0.01" value="{{ old('weight', $parcelhub->weight) }}" required min="0.01" aria-label="Parcel Weight">
                                        @error('weight')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="quantity">{{ __('parcelhub.quantity') }} <span class="text-danger">*</span></label>
                                        <input type="number" name="quantity" id="quantity" class="form-control" value="{{ old('quantity', $parcelhub->quantity ?? 1) }}" required min="1" aria-label="Parcel Quantity">
                                        @error('quantity')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="dimensions">{{ __('parcelhub.dimensions') }} (L x B x H in cm) <span class="text-danger">*</span></label>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <input type="number" name="length" id="length" class="form-control" step="0.01" value="{{ old('length', $parcelhub->length) }}" placeholder="Length" required min="0.01" aria-label="Length">
                                                @error('length')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <input type="number" name="breadth" id="breadth" class="form-control" step="0.01" value="{{ old('breadth', $parcelhub->breadth) }}" placeholder="Breadth" required min="0.01" aria-label="Breadth">
                                                @error('breadth')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <input type="number" name="height" id="height" class="form-control" step="0.01" value="{{ old('height', $parcelhub->height) }}" placeholder="Height" required min="0.01" aria-label="Height">
                                                @error('height')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="delivery_charge">{{ __('parcelhub.delivery_charge') }}</label>
                                        <input type="text" id="delivery_charge" name="delivery_charge" class="form-control" value="{{ $parcelhub->delivery_charge }}" readonly aria-label="Delivery Charge">
                                    </div>
                                    <div class="form-group">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="fragile_liquid" id="fragileLiquid" {{ old('fragile_liquid', $parcelhub->fragile_liquid) ? 'checked' : '' }} aria-label="Fragile or Liquid">
                                            <label class="form-check-label" for="fragileLiquid">
                                                {{ __('parcelhub.liquid_fragile') }}
                                            </label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="priority">{{ __('parcelhub.priority') }}</label>
                                        <select name="priority_id" id="priority" class="form-control" aria-label="Priority">
                                            <option value="1" {{ old('priority_id', $parcelhub->priority_id) == 1 ? 'selected' : '' }}>{{ __('parcelhub.normal') }}</option>
                                            <option value="2" {{ old('priority_id', $parcelhub->priority_id) == 2 ? 'selected' : '' }}>{{ __('parcelhub.urgent') }}</option>
                                        </select>
                                        @error('priority_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="receiver_name">{{ __('parcelhub.receiver_name') }} <span class="text-danger">*</span></label>
                                        <input type="text" name="receiver_name" id="receiver_name" class="form-control" value="{{ old('receiver_name', $parcelhub->receiver_name) }}" required aria-label="Receiver Name">
                                        @error('receiver_name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="receiver_phone">{{ __('parcelhub.receiver_phone') }} <span class="text-danger">*</span></label>
                                        <input type="text" name="receiver_phone" id="receiver_phone" class="form-control" value="{{ old('receiver_phone', $parcelhub->receiver_phone) }}" required pattern="\d{10}" title="Phone number must be 10 digits" maxlength="10" aria-label="Receiver Phone">
                                        @error('receiver_phone')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="receiver_pincode">{{ __('parcelhub.receiver_pincode') }} <span class="text-danger">*</span></label>
                                        <input type="text" name="receiver_pincode" id="receiver_pincode" class="form-control" value="{{ old('receiver_pincode', $parcelhub->receiver_pincode) }}" required pattern="\d{6}" title="Pincode must be 6 digits" maxlength="6" aria-label="Receiver Pincode">
                                        @error('receiver_pincode')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="receiver_city">{{ __('parcelhub.receiver_city') }} <span class="text-danger">*</span></label>
                                        <input type="text" name="receiver_city" id="receiver_city" class="form-control" value="{{ old('receiver_city', $parcelhub->receiver_city) }}" required aria-label="Receiver City">
                                        @error('receiver_city')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="receiver_address">{{ __('parcelhub.receiver_address') }} <span class="text-danger">*</span></label>
                                        <textarea name="receiver_address" id="receiver_address" class="form-control" rows="3" required aria-label="Receiver Address">{{ old('receiver_address', $parcelhub->receiver_address) }}</textarea>
                                        @error('receiver_address')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="packaging_id">{{ __('parcelhub.packaging') }}</label>
                                        <select name="packaging_id" id="packaging_id" class="form-control select2" aria-label="Packaging Type">
                                            <option value="">{{ __('menus.select') }} {{ __('parcelhub.packaging') }}</option>
                                            <option value="poly" {{ old('packaging_id', $parcelhub->packaging_id) == 'poly' ? 'selected' : '' }}>Poly (₹10.0)</option>
                                            <option value="bubble_poly" {{ old('packaging_id', $parcelhub->packaging_id) == 'bubble_poly' ? 'selected' : '' }}>Bubble Poly (₹20.0)</option>
                                            <option value="box" {{ old('packaging_id', $parcelhub->packaging_id) == 'box' ? 'selected' : '' }}>Box (₹30.0)</option>
                                            <option value="box_poly" {{ old('packaging_id', $parcelhub->packaging_id) == 'box_poly' ? 'selected' : '' }}>Box Poly (₹40.0)</option>
                                        </select>
                                        @error('packaging_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-2">
                                        <label for="parcel_payment_method" class="mb-1">{{ __('parcelhub.payment_method') }} <span class="text-danger">*</span></label>
                                        <select style="width: 100%" class="form-control select2" id="parcel_payment_method" name="parcel_payment_method" required aria-label="Payment Method">
                                            <option value="">{{ __('menus.select') }} {{ __('parcelhub.payment_method') }}</option>
                                            <option value="cod" {{ old('parcel_payment_method', $parcelhub->parcel_payment_method) == 'cod' ? 'selected' : '' }}>COD (Cash on Delivery)</option>
                                            <option value="prepaid" {{ old('parcel_payment_method', $parcelhub->parcel_payment_method) == 'prepaid' ? 'selected' : '' }}>Prepaid</option>
                                        </select>
                                        @error('parcel_payment_method')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group" id="cash_collection_fields" style="display: {{ $parcelhub->parcel_payment_method == 'cod' ? 'block' : 'none' }};">
                                        <label for="cash_collection">{{ __('parcelhub.cash_collection') }}</label>
                                        <input type="number" name="cash_collection" id="cash_collection" class="form-control" step="0.01" value="{{ old('cash_collection', $parcelhub->cash_collection) }}" min="0" aria-label="Cash Collection Amount">
                                        @error('cash_collection')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="note">{{ __('parcelhub.note') }}</label>
                                        <textarea name="note" id="note" class="form-control" rows="3" aria-label="Additional Notes">{{ old('note', $parcelhub->note) }}</textarea>
                                        @error('note')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div id="labelPreview" class="mt-2">
                                @if($parcelhub->fragile_liquid)
                                    <span class="badge badge-danger">{{ __('parcelhub.liquid_fragile') }}</span>
                                @endif
                            </div>
                            <input type="hidden" name="charge_details" id="chargeDetails" value="{{ $parcelhub->charge_details }}">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary">
                                        {{ __('parcelhub.update') }}
                                    </button>
                                    <a href="{{ route('hub-panel.parcelhub.index') }}" class="btn btn-secondary">
                                        {{ __('parcelhub.cancel') }}
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .spinner-border-sm { margin-left: 10px; }
        .select2-container .select2-selection--single { height: calc(1.5em + 0.75rem + 2px); }
        .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: calc(1.5em + 0.75rem); }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize Select2
            $('.select2').select2();

            // Focus on sender_name
            $('#sender_name').focus();

            // Debounce function
            function debounce(func, wait) {
                let timeout;
                return function executedFunction(...args) {
                    const later = () => {
                        clearTimeout(timeout);
                        func(...args);
                    };
                    clearTimeout(timeout);
                    timeout = setTimeout(later, wait);
                };
            }

            // Pincode cache
            let pincodeCache = JSON.parse(localStorage.getItem('pincodeCache')) || {};

            // Fetch city by pincode
            function fetchCity(pincodeInputId, cityInputId) {
                $(pincodeInputId).on('input', debounce(function() {
                    var pincode = $(this).val();
                    if (pincode.length === 6) {
                        if (pincodeCache[pincode]) {
                            $(cityInputId).val(pincodeCache[pincode]);
                            return;
                        }
                        $.ajax({
                            url: '{{ route("hub-panel.parcelhub.pincode-city") }}',
                            type: 'POST',
                            data: {
                                pincode: pincode,
                                _token: '{{ csrf_token() }}'
                            },
                            beforeSend: function() { $(cityInputId).after('<span class="spinner-border spinner-border-sm"></span>'); },
                            success: function(response) {
                                $('.spinner-border').remove();
                                if (response.city) {
                                    $(cityInputId).val(response.city);
                                    pincodeCache[pincode] = response.city;
                                    localStorage.setItem('pincodeCache', JSON.stringify(pincodeCache));
                                } else {
                                    $(cityInputId).val('').prop('readonly', false);
                                    toastr.error('Invalid pincode. Please enter city manually.');
                                }
                            },
                            error: function() {
                                $('.spinner-border').remove();
                                $(cityInputId).val('').prop('readonly', false);
                                toastr.error('Error fetching city. Please enter manually.');
                            }
                        });
                    }
                }, 500));
            }

            fetchCity('#sender_pincode', '#sender_city');
            fetchCity('#receiver_pincode', '#receiver_city');

            // Real-time numeric validation
            $('#weight, #length, #breadth, #height').on('input', function() {
                if ($(this).val() <= 0) {
                    $(this).addClass('is-invalid');
                    $(this).next('.text-danger').text('Value must be greater than 0');
                } else {
                    $(this).removeClass('is-invalid');
                    $(this).next('.text-danger').text('');
                }
            });

            // Delivery charge calculation
            $('#category_id, #weight, #length, #breadth, #height').change(debounce(function() {
                calculateDeliveryCharge();
            }, 500));

            // Function to calculate delivery charge
            function calculateDeliveryCharge() {
                var categoryId = $('#category_id').val();
                var weight = parseFloat($('#weight').val()) || 0;
                var length = parseFloat($('#length').val()) || 0;
                var breadth = parseFloat($('#breadth').val()) || 0;
                var height = parseFloat($('#height').val()) || 0;
                var paymentMethod = $('#parcel_payment_method').val();
                var codSurcharge = {{ config('app.cod_surcharge', 40) }};
                var divisor = {{ config('app.dimensional_weight_divisor', 4000) }};

                if (categoryId && weight > 0 && length > 0 && breadth > 0 && height > 0) {
                    var dimensionalWeight = (length * breadth * height) / divisor;
                    var finalWeight = Math.max(weight, dimensionalWeight);

                    $.ajax({
                        url: '{{ route("hub-panel.parcelhub.deliveryCharge.get") }}',
                        type: 'POST',
                        data: {
                            category_id: categoryId,
                            weight: finalWeight,
                            _token: '{{ csrf_token() }}'
                        },
                        beforeSend: function() { $('#delivery_charge').after('<span class="spinner-border spinner-border-sm"></span>'); },
                        success: function(response) {
                            $('.spinner-border').remove();
                            if (response) {
                                var baseCharge = parseFloat(response.delivery_charge);
                                var totalCharge = baseCharge;
                                
                                // Only add COD surcharge if payment method is COD
                                if (paymentMethod === 'cod') {
                                    totalCharge = baseCharge + codSurcharge;
                                }
                                
                                $('#delivery_charge').val(totalCharge.toFixed(2));
                                $('#weight').val(finalWeight.toFixed(2));
                                $('#chargeDetails').val(JSON.stringify(response));
                            }
                        },
                        error: function() {
                            $('.spinner-border').remove();
                            toastr.error('Error calculating delivery charge.');
                        }
                    });
                }
            }

            // Payment method toggle
            $('#parcel_payment_method').change(function() {
                var codSurcharge = {{ config('app.cod_surcharge', 40) }};
                if ($(this).val() == 'cod') {
                    $('#cash_collection_fields').show();
                    // Recalculate delivery charge with COD surcharge
                    calculateDeliveryCharge();
                } else {
                    $('#cash_collection_fields').hide();
                    // Recalculate delivery charge without COD surcharge
                    calculateDeliveryCharge();
                }
            }).trigger('change');

            // Fragile/Liquid badge
            $('#fragileLiquid').change(function() {
                if ($(this).is(':checked')) {
                    $('#labelPreview').html('<span class="badge badge-danger">{{ __('parcelhub.liquid_fragile') }}</span>');
                } else {
                    $('#labelPreview').empty();
                }
            });

            // Initial delivery charge calculation on page load
            if ($('#category_id').val() && $('#weight').val() && $('#length').val() && $('#breadth').val() && $('#height').val()) {
                calculateDeliveryCharge();
            }
        });
    </script>
@endpush 