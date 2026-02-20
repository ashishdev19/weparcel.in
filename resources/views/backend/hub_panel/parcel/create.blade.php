@extends('backend.partials.master')
@section('title')
    {{ __('parcel.title') }}
@endsection
@section('maincontent')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="card-title">{{ __('parcel.title') }}</h4>
                            </div>
                            {{-- <div class="col-md-6 text-end">
                                <a href="{{ route('hub-panel.parcel.index') }}" class="btn btn-secondary">
                                    <i class="fa fa-arrow-left"></i> {{ __('parcel.back_to_list') }}
                                </a>
                            </div> --}}
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('hub-panel.parcel.store') }}" method="POST" id="parcelForm">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <!-- Left column: Pickup and some parcel info -->
                                    <div class="form-group">
                                        <label for="sender_name">{{ __('parcel.sender_name') }}</label>
                                        <input type="text" name="sender_name" id="sender_name" class="form-control" value="{{ old('sender_name') }}">
                                        @error('sender_name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="pickup_address">{{ __('parcel.pickup_address') }} <span class="text-danger">*</span></label>
                                        <textarea name="pickup_address" id="pickup_address" class="form-control" rows="3" required>{{ old('pickup_address') }}</textarea>
                                        @error('pickup_address')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="pickup_pincode">{{ __('parcel.pickup_pincode') }}</label>
                                                <input type="text" name="pickup_pincode" id="pickup_pincode" class="form-control" value="{{ old('pickup_pincode') }}" maxlength="6" pattern="[0-9]{6}">
                                                @error('pickup_pincode')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="pickup_city">{{ __('parcel.pickup_city') }}</label>
                                                <input type="text" name="pickup_city" id="pickup_city" class="form-control" value="{{ old('pickup_city') }}" readonly style="background-color: #f8f9fa;">
                                                @error('pickup_city')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="pickup_phone">{{ __('parcel.pickup_phone') }} <span class="text-danger">*</span></label>
                                        <input type="text" name="pickup_phone" id="pickup_phone" class="form-control" value="{{ old('pickup_phone') }}" required>
                                        @error('pickup_phone')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="invoice_no">Invoice#</label>
                                        <input type="text" name="invoice_no" id="invoice_no" class="form-control" value="{{ old('invoice_no') }}">
                                        @error('invoice_no')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="category_id" class="mb-1">{{ __('parcel.category') }} <span class="text-danger">*</span></label>
                                        <select id="category_id" name="category_id" class="form-control">
                                            <option value="">Select Category</option>
                                            @foreach($deliveryCategories as $category)
                                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->title }}</option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="weight">{{ __('parcel.weight') }} <span class="text-danger">*</span></label>
                                        <input type="number" name="weight" id="weight" class="form-control" step="0.01" value="{{ old('weight') }}" required>
                                        @error('weight')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="cash_collection">{{ __('parcel.cash_collection') }}</label>
                                        <input type="number" name="cash_collection" id="cash_collection" class="form-control" step="0.01" value="{{ old('cash_collection', 0) }}">
                                        @error('cash_collection')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <!-- Right column: Customer and other info -->
                                    <div class="form-group">
                                        <label for="customer_name">{{ __('parcel.customer_name') }} <span class="text-danger">*</span></label>
                                        <input type="text" name="customer_name" id="customer_name" class="form-control" value="{{ old('customer_name') }}" required>
                                        @error('customer_name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="customer_phone">{{ __('parcel.customer_phone') }} <span class="text-danger">*</span></label>
                                        <input type="text" name="customer_phone" id="customer_phone" class="form-control" value="{{ old('customer_phone') }}" required>
                                        @error('customer_phone')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="customer_address">{{ __('parcel.customer_address') }} <span class="text-danger">*</span></label>
                                        <textarea name="customer_address" id="customer_address" class="form-control" rows="3" required>{{ old('customer_address') }}</textarea>
                                        @error('customer_address')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="customer_pincode">{{ __('parcel.customer_pincode') }}</label>
                                                <input type="text" name="customer_pincode" id="customer_pincode" class="form-control" value="{{ old('customer_pincode') }}" maxlength="6" pattern="[0-9]{6}">
                                                @error('customer_pincode')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="customer_city">{{ __('parcel.customer_city') }}</label>
                                                <input type="text" name="customer_city" id="customer_city" class="form-control" value="{{ old('customer_city') }}" readonly style="background-color: #f8f9fa;">
                                                @error('customer_city')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="customer_pincode">{{ __('parcel.customer_pincode') }}</label>
                                                <input type="text" name="customer_pincode" id="customer_pincode" class="form-control" value="{{ old('customer_pincode') }}" maxlength="6" pattern="[0-9]{6}">
                                                @error('customer_pincode')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="customer_city">{{ __('parcel.customer_city') }}</label>
                                                <input type="text" name="customer_city" id="customer_city" class="form-control" value="{{ old('customer_city') }}" readonly style="background-color: #f8f9fa;">
                                                @error('customer_city')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    {{-- <div class="form-group">
                                        <label for="selling_price">{{ __('parcel.selling_price') }}</label>
                                        <input type="number" name="selling_price" id="selling_price" class="form-control" step="0.01" value="{{ old('selling_price', 0) }}">
                                        @error('selling_price')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div> --}}
                                    <div class="form-group">
                                        <label for="packaging_id">{{ __('parcel.packaging') }}</label>
                                        <select name="packaging_id" id="packaging_id" class="form-control">
                                            <option value="">Select Packaging</option>
                                            <option value="poly" {{ old('packaging_id') == 'poly' ? 'selected' : '' }}>Poly (10.0)</option>
                                            <option value="bubble_poly" {{ old('packaging_id') == 'bubble_poly' ? 'selected' : '' }}>Bubble Poly (20.0)</option>
                                            <option value="box" {{ old('packaging_id') == 'box' ? 'selected' : '' }}>Box (30.0)</option>
                                            <option value="box_poly" {{ old('packaging_id') == 'box_poly' ? 'selected' : '' }}>Box Poly (40.0)</option>
                                        </select>
                                        @error('packaging_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="note">{{ __('parcel.note') }}</label>
                                        <textarea name="note" id="note" class="form-control" rows="3">{{ old('note') }}</textarea>
                                        @error('note')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <!-- Hidden fields for calculations -->
                            <input type="hidden" name="chargeDetails" id="chargeDetails" value="">
                            <input type="hidden" name="fragileLiquid" id="fragileLiquid" value="">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary">
                                        Save
                                    </button>
                                    <a href="{{ route('hub-panel.parcel.index') }}" class="btn btn-secondary">
                                        Cancel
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

@push('scripts')
<script>
$(document).ready(function() {
    // Pincode auto-fill functionality
    let debounceTimer;
    const pincodeCache = JSON.parse(localStorage.getItem('pincodeCache') || '{}');
    
    function fetchCityByPincode(pincode, type) {
        console.log('fetchCityByPincode called with:', pincode, type);
        // Clear any existing timer
        clearTimeout(debounceTimer);
        
        debounceTimer = setTimeout(function() {
            if (pincode.length === 6) {
                // Check cache first
                if (pincodeCache[pincode]) {
                    console.log('Using cached data for pincode:', pincode);
                    updateCityField(pincodeCache[pincode], type);
                    return;
                }
                
                // Show loading state
                const cityFieldId = type + '_city';
                $(`#${cityFieldId}`).val('Loading...');
                
                $.ajax({
                    url: '{{ route("hub-panel.parcel.pincode.city") }}',
                    type: 'POST',
                    data: {
                        pincode: pincode,
                        _token: '{{ csrf_token() }}'
                    },
                    timeout: 10000,
                    success: function(response) {
                        if (response.success && response.city) {
                            // Cache the result
                            pincodeCache[pincode] = response;
                            localStorage.setItem('pincodeCache', JSON.stringify(pincodeCache));
                            
                            updateCityField(response, type);
                            console.log('Pincode lookup successful:', response);
                        } else {
                            $(`#${cityFieldId}`).val('');
                            console.log('No city found for pincode:', pincode);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching city:', error);
                        $(`#${cityFieldId}`).val('');
                        
                        if (status === 'timeout') {
                            console.error('Request timed out');
                        } else if (xhr.status === 404) {
                            console.log('Pincode not found in database');
                        } else {
                            console.error('Server error:', xhr.status);
                        }
                    }
                });
            } else {
                $(`#${type}_city`).val('');
            }
        }, 500); // 500ms debounce delay
    }
    
    function updateCityField(data, type) {
        const cityFieldId = type + '_city';
        $(`#${cityFieldId}`).val(data.city || '');
    }
    
    // Bind pincode input events
    $('#pickup_pincode').on('input', function() {
        const pincode = $(this).val().replace(/\D/g, ''); // Remove non-digits
        $(this).val(pincode); // Update the field with cleaned value
        console.log('Pickup pincode changed:', pincode);
        fetchCityByPincode(pincode, 'pickup');
    });
    
    $('#customer_pincode').on('input', function() {
        const pincode = $(this).val().replace(/\D/g, ''); // Remove non-digits
        $(this).val(pincode); // Update the field with cleaned value
        console.log('Customer pincode changed:', pincode);
        fetchCityByPincode(pincode, 'customer');
    });

    // Load delivery charges when category and weight change
    $('#category_id, #weight').change(function() {
        var categoryId = $('#category_id').val();
        var weight = $('#weight').val();
        
        if (categoryId && weight) {
            $.ajax({
                url: '{{ route("hub-panel.parcel.deliveryCharge.get") }}',
                type: 'POST',
                data: {
                    category_id: categoryId,
                    weight: weight,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response) {
                        // Update delivery charge field if it exists
                        if ($('#delivery_charge').length) {
                            $('#delivery_charge').val(response.delivery_charge);
                        }
                    }
                }
            });
        }
    });
});
</script>
@endpush 