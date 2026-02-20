@extends('backend.partials.master')
@section('title')
    {{ __('parcelhub.title') }} {{ __('levels.add') }}
@endsection
@section('maincontent')
    <div class="container-fluid  dashboard-content">
        <!-- pageheader -->
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="page-header">
                    <div class="page-breadcrumb">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}"
                                        class="breadcrumb-link">{{ __('levels.dashboard') }}</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('parcelhub.index') }}"
                                        class="breadcrumb-link">{{ __('parcelhub.title') }}</a></li>
                                <li class="breadcrumb-item"><a href=""
                                        class="breadcrumb-link active">{{ __('levels.create') }}</a></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 col-lg-12 col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <h2 class="pageheader-title">{{ __('parcelhub.create_parcel') }}</h2>
                        <form action="{{ route('parcelhub.store') }}" method="POST" enctype="multipart/form-data" id="basicform">
                            @csrf
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            
                                                         <!-- Row 1: Sender & Receiver Information -->
                             <div class="row">
                                 <!-- Left Column: Sender Information -->
                                 <div class="col-md-6">
                                     <h4 class="mb-3">{{ __('parcelhub.sender_info') }}</h4>
                                     
                                     <div class="form-group mb-2">
                                         <label for="sender_name" class="mb-1">{{ __('levels.name') }} <span class="text-danger">*</span></label>
                                         <input id="sender_name" type="text" name="sender_name" class="form-control @error('sender_name') is-invalid @enderror" placeholder="{{ __('levels.enter_name') }}" value="{{ old('sender_name') }}" required>
                                         @error('sender_name')
                                             <small class="text-danger">{{ $message }}</small>
                                         @enderror
                                     </div>

                                     <div class="form-group mb-2">
                                         <label for="sender_phone" class="mb-1">{{ __('levels.sender_phone') }} <span class="text-danger">*</span></label>
                                         <input id="sender_phone" type="tel" name="sender_phone" class="form-control @error('sender_phone') is-invalid @enderror" placeholder="{{ __('levels.enter_sender_phone') }}" value="{{ old('sender_phone') }}" required maxlength="10" pattern="[0-9]{10}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);">
                                         @error('sender_phone')
                                             <small class="text-danger">{{ $message }}</small>
                                         @enderror
                                     </div>
                                     <div class="form-group mb-2">
                                         <label for="sender_pincode" class="mb-1">{{ __('levels.pincode') }} <span class="text-danger">*</span></label>
                                         <input id="sender_pincode" type="text" name="sender_pincode" class="form-control @error('sender_pincode') is-invalid @enderror" placeholder="{{ __('levels.enter_pincode') }}" value="{{ old('sender_pincode') }}" required maxlength="6" pattern="[0-9]{6}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);">
                                         @error('sender_pincode')
                                             <small class="text-danger">{{ $message }}</small>
                                         @enderror
                                     </div>

                                     

                                     <div class="form-group mb-2">
                                         <label for="sender_city" class="mb-1">{{ __('levels.city') }} <span class="text-danger">*</span></label>
                                         <input id="sender_city" type="text" name="sender_city" class="form-control @error('sender_city') is-invalid @enderror" placeholder="{{ __('levels.enter_city') }}" value="{{ old('sender_city') }}" required>
                                         <input type="hidden" id="sender_city_code" name="sender_city_code" value="{{ old('sender_city_code') }}">
                                         @error('sender_city')
                                             <small class="text-danger">{{ $message }}</small>
                                         @enderror
                                     </div>

                                     <div class="form-group mb-2">
                                         <label for="sender_address" class="mb-1">{{ __('levels.address') }} <span class="text-danger">*</span></label>
                                         <textarea id="sender_address" name="sender_address" class="form-control @error('sender_address') is-invalid @enderror" placeholder="{{ __('levels.enter_address') }}" required>{{ old('sender_address') }}</textarea>
                                         @error('sender_address')
                                             <small class="text-danger">{{ $message }}</small>
                                         @enderror
                                     </div>
                                 </div>
                                 <!-- Right Column: Receiver Information -->
                                 <div class="col-md-6">
                                     <h4 class="mb-3">{{ __('parcelhub.receiver_info') }}</h4>
                                     
                                     <div class="form-group mb-2">
                                         <label for="receiver_name" class="mb-1">{{ __('levels.name') }} <span class="text-danger">*</span></label>
                                         <input id="receiver_name" type="text" name="receiver_name" class="form-control @error('receiver_name') is-invalid @enderror" placeholder="{{ __('levels.enter_name') }}" value="{{ old('receiver_name') }}" required>
                                         @error('receiver_name')
                                             <small class="text-danger">{{ $message }}</small>
                                         @enderror
                                     </div>

                                     <div class="form-group mb-2">
                                         <label for="receiver_phone" class="mb-1">{{ __('levels.receiver_phone') }} <span class="text-danger">*</span></label>
                                         <input id="receiver_phone" type="tel" name="receiver_phone" class="form-control @error('receiver_phone') is-invalid @enderror" placeholder="{{ __('levels.enter_receiver_phone') }}" value="{{ old('receiver_phone') }}" required maxlength="10" pattern="[0-9]{10}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);">
                                         @error('receiver_phone')
                                             <small class="text-danger">{{ $message }}</small>
                                         @enderror
                                     </div>

                                     <div class="form-group mb-2">
                                         <label for="receiver_pincode" class="mb-1">{{ __('levels.pincode') }} <span class="text-danger">*</span></label>
                                         <input id="receiver_pincode" type="text" name="receiver_pincode" class="form-control @error('receiver_pincode') is-invalid @enderror" placeholder="{{ __('levels.enter_pincode') }}" value="{{ old('receiver_pincode') }}" required maxlength="6" pattern="[0-9]{6}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);">
                                         @error('receiver_pincode')
                                             <small class="text-danger">{{ $message }}</small>
                                         @enderror
                                     </div>

                                     <div class="form-group mb-2">
                                         <label for="receiver_city" class="mb-1">{{ __('levels.city') }} <span class="text-danger">*</span></label>
                                         <input id="receiver_city" type="text" name="receiver_city" class="form-control @error('receiver_city') is-invalid @enderror" placeholder="{{ __('levels.enter_city') }}" value="{{ old('receiver_city') }}" required>
                                         <input type="hidden" id="receiver_city_code" name="receiver_city_code" value="{{ old('receiver_city_code') }}">
                                         @error('receiver_city')
                                             <small class="text-danger">{{ $message }}</small>
                                         @enderror
                                     </div>
                                     
                                     <div class="form-group mb-2">
                                         <label for="receiver_address" class="mb-1">{{ __('levels.address') }} <span class="text-danger">*</span></label>
                                         <textarea id="receiver_address" name="receiver_address" class="form-control @error('receiver_address') is-invalid @enderror" placeholder="{{ __('levels.enter_address') }}" required>{{ old('receiver_address') }}</textarea>
                                         @error('receiver_address')
                                             <small class="text-danger">{{ $message }}</small>
                                         @enderror
                                     </div>
                                 </div>
                             </div>

                             <hr>

                             <!-- Row 2: Parcel Details -->
                             <div class="row">
                                 <div class="col-md-12">
                                     <h4 class="mb-3">{{ __('parcelhub.parcel_details') }}</h4>
                                 </div>
                                 
                                 <!-- Left Column: Basic Details -->
                                 <div class="col-md-6">
                                     <div class="form-group mb-2">
                                         <label for="invoice_no" class="mb-1">{{ __('parcel.invoice') }}</label>
                                         <input id="invoice_no" type="text" name="invoice_no" class="form-control @error('invoice_no') is-invalid @enderror" placeholder="{{ __('parcel.enter_invoice_number') }}" value="{{ old('invoice_no') }}">
                                         @error('invoice_no')
                                             <small class="text-danger">{{ $message }}</small>
                                         @enderror
                                     </div>

                                     <div class="form-group mb-2">
                                         <label for="quantity" class="mb-1">{{ __('parcel.quantity') }} <span class="text-danger">*</span></label>
                                         <input id="quantity" type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror" placeholder="Enter quantity" value="{{ old('quantity', 1) }}" required min="1">
                                         @error('quantity')
                                             <small class="text-danger">{{ $message }}</small>
                                         @enderror
                                     </div>

                                     <div class="form-group mb-2">
                                         <label for="weight" class="mb-1">{{ __('parcel.weight') }} <span class="text-danger">*</span></label>
                                         <input id="weight" type="number" step="0.01" name="weight" class="form-control @error('weight') is-invalid @enderror" placeholder="{{ __('parcel.weight_kg') }}" value="{{ old('weight') }}" required>
                                         @error('weight')
                                             <small class="text-danger">{{ $message }}</small>
                                         @enderror
                                     </div>

                                     <div class="form-group mb-2">
                                         <label for="category_id" class="mb-1">{{ __('parcel.category') }} <span class="text-danger">*</span></label>
                                         <select id="category_id" name="category_id" class="form-control select2 @error('category_id') is-invalid @enderror" required>
                                             <option value="">{{ __('menus.select') }} {{ __('parcel.category') }}</option>
                                             @foreach($deliveryCategories as $category)
                                                 <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->title }}</option>
                                             @endforeach
                                         </select>
                                         @error('category_id')
                                             <small class="text-danger">{{ $message }}</small>
                                         @enderror
                                     </div>

                                     <div class="form-group mb-2">
                                         <label for="hub_id" class="mb-1">{{ __('hub.title') }} <span class="text-danger">*</span></label>
                                         <select id="hub_id" name="hub_id" class="form-control select2 @error('hub_id') is-invalid @enderror" required>
                                             <option value="">{{ __('menus.select') }} {{ __('hub.title') }}</option>
                                             @foreach($hubs as $hub)
                                                 <option value="{{ $hub->id }}" {{ old('hub_id') == $hub->id ? 'selected' : '' }}>{{ $hub->company_name }}</option>
                                             @endforeach
                                         </select>
                                         @error('hub_id')
                                             <small class="text-danger">{{ $message }}</small>
                                         @enderror
                                     </div>

                                     <div class="form-group mb-2">
                                         <label for="priority_id" class="mb-1">{{ __('parcel.priority') }} <span class="text-danger">*</span></label>
                                         <select id="priority_id" name="priority_id" class="form-control select2 @error('priority_id') is-invalid @enderror" required>
                                             <option value="">{{ __('menus.select') }} {{ __('parcel.priority') }}</option>
                                             <option value="1" {{ old('priority_id') == 1 ? 'selected' : '' }}>{{ __('parcelhub.normal') }}</option>
                                             <option value="2" {{ old('priority_id') == 2 ? 'selected' : '' }}>{{ __('parcelhub.urgent') }}</option>
                                         </select>
                                         @error('priority_id')
                                             <small class="text-danger">{{ $message }}</small>
                                         @enderror
                                     </div>
                                 </div>

                                 <!-- Right Column: Additional Details -->
                                 <div class="col-md-6">
                                     <div class="form-group mb-2">
                                         <label for="parcel_payment_method" class="mb-1">{{ __('parcel.payment_method') }} <span class="text-danger">*</span></label>
                                         <select id="parcel_payment_method" name="parcel_payment_method" class="form-control select2 @error('parcel_payment_method') is-invalid @enderror" required>
                                             <option value="">{{ __('menus.select') }} {{ __('parcel.payment_method') }}</option>
                                             <option value="prepaid" {{ old('parcel_payment_method') == 'prepaid' ? 'selected' : '' }}>Prepaid</option>
                                             <option value="cod" {{ old('parcel_payment_method') == 'cod' ? 'selected' : '' }}>COD</option>
                                         </select>
                                         @error('parcel_payment_method')
                                             <small class="text-danger">{{ $message }}</small>
                                         @enderror
                                     </div>

                                     <div class="form-group mb-2">
                                         <label for="delivery_charge" class="mb-1">{{ __('parcel.delivery_charge') }} <span class="text-danger">*</span></label>
                                         <input id="delivery_charge" type="number" step="0.01" name="delivery_charge" class="form-control @error('delivery_charge') is-invalid @enderror" placeholder="0.00" value="{{ old('delivery_charge') }}" required>
                                         @error('delivery_charge')
                                             <small class="text-danger">{{ $message }}</small>
                                         @enderror
                                     </div>

                                     <div id="cash_collection_wrapper" class="form-group mb-2" style="display: none;">
                                         <label for="cash_collection" class="mb-1">{{ __('parcel.cash_collection') }}</label>
                                         <input id="cash_collection" type="number" step="0.01" name="cash_collection" class="form-control @error('cash_collection') is-invalid @enderror" placeholder="0.00" value="{{ old('cash_collection') }}">
                                         @error('cash_collection')
                                             <small class="text-danger">{{ $message }}</small>
                                         @enderror
                                     </div>

                                     <div class="form-group mb-2">
                                         <label for="packaging_id" class="mb-1">{{ __('parcel.packaging') }}</label>
                                         <select id="packaging_id" name="packaging_id" class="form-control select2 @error('packaging_id') is-invalid @enderror">
                                             <option value="">{{ __('menus.select') }} {{ __('parcel.packaging') }}</option>
                                             <option value="box_poly" {{ old('packaging_id') == 'box_poly' ? 'selected' : '' }}>Box/Poly</option>
                                             <option value="envelope" {{ old('packaging_id') == 'envelope' ? 'selected' : '' }}>Envelope</option>
                                             <option value="bag" {{ old('packaging_id') == 'bag' ? 'selected' : '' }}>Bag</option>
                                         </select>
                                         @error('packaging_id')
                                             <small class="text-danger">{{ $message }}</small>
                                         @enderror
                                     </div>

                                     <div class="form-group mb-2">
                                         <div class="custom-control custom-checkbox">
                                             <input type="checkbox" class="custom-control-input" id="fragile_liquid" name="fragile_liquid" value="1" {{ old('fragile_liquid') ? 'checked' : '' }}>
                                             <label class="custom-control-label" for="fragile_liquid">{{ __('parcel.fragile_liquid') }}</label>
                                         </div>
                                     </div>

                                     <div class="form-group mb-2">
                                         <label for="note" class="mb-1">{{ __('levels.note') }}</label>
                                         <textarea id="note" name="note" class="form-control @error('note') is-invalid @enderror" placeholder="{{ __('levels.enter_note') }}" rows="3">{{ old('note') }}</textarea>
                                         @error('note')
                                             <small class="text-danger">{{ $message }}</small>
                                         @enderror
                                     </div>
                                 </div>
                             </div>

                                                         <!-- Row 3: Dimensions and Buttons -->
                             <div class="row">
                                 <!-- Left Column: Dimensions -->
                                 <div class="col-md-6">
                                     <h5 class="mb-3">{{ __('parcel.dimensions') }}</h5>
                                     
                                     <div class="row">
                                         <div class="col-md-4">
                                             <div class="form-group mb-2">
                                                 <label for="length" class="mb-1">{{ __('parcel.length') }}</label>
                                                 <input id="length" type="number" step="0.01" name="length" class="form-control @error('length') is-invalid @enderror" placeholder="Length (cm)" value="{{ old('length') }}">
                                                 @error('length')
                                                     <small class="text-danger">{{ $message }}</small>
                                                 @enderror
                                             </div>
                                         </div>

                                         <div class="col-md-4">
                                             <div class="form-group mb-2">
                                                 <label for="breadth" class="mb-1">{{ __('parcel.breadth') }}</label>
                                                 <input id="breadth" type="number" step="0.01" name="breadth" class="form-control @error('breadth') is-invalid @enderror" placeholder="Breadth (cm)" value="{{ old('breadth') }}">
                                                 @error('breadth')
                                                     <small class="text-danger">{{ $message }}</small>
                                                 @enderror
                                             </div>
                                         </div>

                                         <div class="col-md-4">
                                             <div class="form-group mb-2">
                                                 <label for="height" class="mb-1">{{ __('parcel.height') }}</label>
                                                 <input id="height" type="number" step="0.01" name="height" class="form-control @error('height') is-invalid @enderror" placeholder="Height (cm)" value="{{ old('height') }}">
                                                 @error('height')
                                                     <small class="text-danger">{{ $message }}</small>
                                                 @enderror
                                             </div>
                                         </div>
                                     </div>
                                 </div>

                                                                   <!-- Right Column: Buttons -->
                                  <div class="col-md-6">
                                      <div class="form-group" style="margin-top: 2.5rem; text-align: right;">
                                          <button type="submit" class="btn btn-primary">{{ __('levels.submit') }}</button>
                                          <a href="{{ route('parcelhub.index') }}" class="btn btn-secondary">{{ __('levels.cancel') }}</a>
                                      </div>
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
        
        /* Pincode input styling */
        #sender_pincode, #receiver_pincode {
            font-family: monospace;
            letter-spacing: 1px;
        }
        
        /* Loading spinner styling */
        .spinner-border-sm {
            margin-left: 10px;
            width: 1rem;
            height: 1rem;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize Select2
            $('.select2').select2();

            // Pincode cache
            let pincodeCache = JSON.parse(localStorage.getItem('pincodeCache')) || {};

            // Function to fetch city by pincode
            function fetchCityByPincode(pincode, cityInputId, cityCodeInputId) {
                console.log('Fetching city for pincode:', pincode);
                
                if (pincode.length === 6) {
                    // Remove any existing spinner
                    $('.spinner-border').remove();
                    
                    // Show loading spinner
                    $(cityInputId).after('<span class="spinner-border spinner-border-sm text-primary"></span>');
                    
                    // Check cache first
                    if (pincodeCache[pincode]) {
                        console.log('Found in cache:', pincodeCache[pincode]);
                        $('.spinner-border').remove();
                        $(cityInputId).val(pincodeCache[pincode].city);
                        $(cityCodeInputId).val(pincodeCache[pincode].city_code || '');
                        $(cityInputId).prop('readonly', true);
                        return;
                    }
                    
                    $.ajax({
                        url: '{{ route("parcelhub.pincode-city") }}',
                        type: 'POST',
                        data: {
                            pincode: pincode,
                            _token: '{{ csrf_token() }}'
                        },
                        dataType: 'json',
                        timeout: 10000, // 10 second timeout
                        beforeSend: function() {
                            console.log('Sending AJAX request for pincode:', pincode);
                        },
                        success: function(response) {
                            $('.spinner-border').remove();
                            console.log('API Response:', response);

                            if (response && response.success && response.city && response.city.trim() !== '') {
                                var cityName = response.city.trim();
                                var cityCode = response.city_code || '';
                                var postOfficeName = response.post_office_name || '';
                                
                                // Update form fields
                                $(cityInputId).val(cityName);
                                $(cityCodeInputId).val(cityCode);
                                $(cityInputId).prop('readonly', true);
                                
                                // Cache the result
                                pincodeCache[pincode] = {
                                    city: cityName,
                                    city_code: cityCode
                                };
                                localStorage.setItem('pincodeCache', JSON.stringify(pincodeCache));
                                
                                // Show success message with source info
                                var successMessage = 'City auto-filled: ' + cityName;
                                if (postOfficeName && cityName === postOfficeName) {
                                    successMessage += ' (using post office name)';
                                }
                                
                                if (typeof toastr !== 'undefined') {
                                    toastr.success(successMessage);
                                } else {
                                    console.log(successMessage);
                                }
                            } else {
                                // No valid city found
                                $(cityInputId).val('').prop('readonly', false);
                                $(cityCodeInputId).val('');
                                
                                if (typeof toastr !== 'undefined') {
                                    toastr.warning('City not found for pincode ' + pincode + '. Please enter manually.');
                                } else {
                                    console.log('City not found for pincode:', pincode);
                                }
                            }
                        },
                        error: function(xhr, status, error) {
                            $('.spinner-border').remove();
                            $(cityInputId).val('').prop('readonly', false);
                            $(cityCodeInputId).val('');
                            
                            console.error('AJAX Error:', {
                                status: status,
                                error: error,
                                response: xhr.responseText,
                                statusCode: xhr.status
                            });
                            
                            var errorMessage = 'Error fetching city for pincode ' + pincode;
                            if (xhr.status === 404) {
                                errorMessage = 'Pincode service not available. Please enter city manually.';
                            } else if (xhr.status === 500) {
                                errorMessage = 'Server error. Please enter city manually.';
                            }
                            
                            if (typeof toastr !== 'undefined') {
                                toastr.error(errorMessage);
                            } else {
                                alert(errorMessage);
                            }
                        }
                    });
                } else {
                    // Clear city if pincode is incomplete
                    $(cityInputId).val('').prop('readonly', false);
                    $(cityCodeInputId).val('');
                    $('.spinner-border').remove();
                }
            }

            // Focus on sender_name
            $('#sender_name').focus();

            // Handle pincode input and auto-fill city with debouncing
            function handlePincodeInput(pincodeInputId, cityInputId, cityCodeInputId) {
                let debounceTimer;
                
                $(pincodeInputId).on('input', function() {
                    var pincode = $(this).val();
                    console.log('Pincode input changed:', pincode);
                    
                    // Clear previous timer
                    clearTimeout(debounceTimer);
                    
                    // Remove any existing spinner
                    $('.spinner-border').remove();
                    
                    // Set new timer with 500ms delay
                    debounceTimer = setTimeout(function() {
                        if (pincode.length === 6) {
                            fetchCityByPincode(pincode, cityInputId, cityCodeInputId);
                        } else if (pincode.length === 0) {
                            // Clear city when pincode is completely cleared
                            $(cityInputId).val('').prop('readonly', false);
                            $(cityCodeInputId).val('');
                        }
                    }, 500);
                });

                // Clear city when pincode is cleared or on blur if invalid
                $(pincodeInputId).on('blur', function() {
                    var pincode = $(this).val();
                    if (pincode === '' || pincode.length !== 6) {
                        $(cityInputId).val('').prop('readonly', false);
                        $(cityCodeInputId).val('');
                        $('.spinner-border').remove();
                    }
                });
                
                // Handle paste events
                $(pincodeInputId).on('paste', function() {
                    var self = this;
                    setTimeout(function() {
                        var pincode = $(self).val();
                        if (pincode.length === 6) {
                            fetchCityByPincode(pincode, cityInputId, cityCodeInputId);
                        }
                    }, 100);
                });
            }

            // Initialize pincode input handlers
            handlePincodeInput('#sender_pincode', '#sender_city', '#sender_city_code');
            handlePincodeInput('#receiver_pincode', '#receiver_city', '#receiver_city_code');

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

            // Payment method change handler
            $('#parcel_payment_method').change(function() {
                var paymentMethod = $(this).val();
                if (paymentMethod === 'cod') {
                    $('#cash_collection_wrapper').show();
                    $('#cash_collection').prop('required', true);
                } else {
                    $('#cash_collection_wrapper').hide();
                    $('#cash_collection').prop('required', false);
                    $('#cash_collection').val('');
                }
            });
            $('#parcel_payment_method').trigger('change');
        });
    </script>
@endpush 