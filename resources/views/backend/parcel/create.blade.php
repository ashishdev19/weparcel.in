@extends('backend.partials.master')
@section('title')
    {{ __('parcel.title') }} {{ __('levels.add') }}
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
                                        class="breadcrumb-link">{{ __('parcel.dashboard') }}</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('parcel.index') }}"
                                        class="breadcrumb-link">{{ __('parcel.title') }}</a></li>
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
                <h2 class="pageheader-title mb-4">{{ __('parcel.create_parcel') }}</h2>
                <form action="{{ route('parcel.store') }}" method="POST" enctype="multipart/form-data" id="basicform">
                            @csrf
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            
                            <!-- Row 1: Sender & Receiver Information -->
                            <div class="row mb-4">
                                <!-- Left Column: Sender Information -->
                                <div class="col-md-6">
                                    <h5 class="text-primary mb-3"><i class="fas fa-user-circle"></i> Sender Information</h5>
                                    
                                    <div class="form-group mb-2">
                                        <label for="merchant_id" class="mb-1">{{ __('merchant.title') }} <span class="text-danger">*</span></label>
                                        <select style="width: 100%" id="merchant_id" name="merchant_id" class="form-control @error('merchant_id') is-invalid @enderror" data-url="{{ route('parcel.merchant.shops') }}" required>
                                            <option value="">{{ __('menus.select') }} {{ __('merchant.title') }}</option>
                                        </select>
                                        {{-- cod charge calculation --}}
                                        <input type="hidden" id="merchanturl" data-url="{{ route('get.merchant.cod') }}" />
                                        <input type="hidden" id="inside_city" value="0" />
                                        <input type="hidden" id="sub_city" value="0" />
                                        <input type="hidden" id="outside_city" value="0" />
                                        @error('merchant_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="shopID" class="mb-1">{{ __('parcel.shop') }}</label>
                                        <select style="width: 100%" id="shopID" name="shop_id" class="form-control" data-url="{{ route('parcel.merchant.shops') }}"></select>
                                        @error('shop_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="pickup_phone" class="mb-1">{{ __('parcel.pickup_phone') }}</label>
                                        <input id="pickup_phone" type="text" name="pickup_phone" class="form-control" placeholder="{{ __('levels.pickup') }} {{ __('levels.phone') }}" value="{{ old('pickup_phone') }}" required data-parsley-type="number" minlength="10" maxlength="10" pattern="^\d{10}$">
                                        @error('pickup_phone')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="pickup_address" class="mb-1">{{ __('parcel.pickup_address') }}</label>
                                        <input id="pickup_address" type="text" name="pickup_address" class="form-control" placeholder="{{ __('levels.pickup') }} {{ __('levels.address') }}" value="{{ old('pickup_address') }}" required>
                                        <input type="hidden" id="pickup_lat" name="pickup_lat" value="">
                                        <input type="hidden" id="pickup_long" name="pickup_long" value="">
                                        @error('pickup_address')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Right Column: Receiver Information -->
                                <div class="col-md-6">
                                    <h5 class="text-primary mb-3"><i class="fas fa-user-check"></i> Receiver Information</h5>
                                    
                                    <div class="form-group mb-2">
                                        <label for="customer_name" class="mb-1">{{ __('parcel.customer_name') }} <span class="text-danger">*</span></label>
                                        <input id="customer_name" type="text" name="customer_name" class="form-control" placeholder="{{ __('levels.customer_name') }}" value="{{ old('customer_name') }}" required>
                                        @error('customer_name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="phone" class="mb-1">{{ __('parcel.customer_phone') }} <span class="text-danger">*</span></label>
                                        <input id="phone" type="text" name="customer_phone" class="form-control" placeholder="{{ __('levels.customer_phone') }}" value="{{ old('customer_phone') }}" required data-parsley-type="number" minlength="10" maxlength="10" pattern="^\d{10}$">
                                        @error('customer_phone')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="customer_address" class="mb-1">{{ __('parcel.customer_address') }} <span class="text-danger">*</span></label>
                                        <div class="main-search-input-item location location-search">
                                            <div id="autocomplete-container" class="form-group random-search">
                                                <input id="autocomplete-input" type="text" name="customer_address" class="recipe-search2 form-control" placeholder="Location Here!" required>
                                                <a href="javascript:void(0)" class="submit-btn btn current-location" id="locationIcon" onclick="getLocation()">
                                                    <i class="fa fa-crosshairs"></i>
                                                </a>
                                            </div>
                                        </div>
                                        @error('customer_address')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Row 2: Parcel Details -->
                            <div class="row mb-4">
                                <!-- Left Column: Basic Details -->
                                <div class="col-md-6">
                                    <h5 class="text-primary mb-3"><i class="fas fa-box"></i> Parcel Details</h5>
                                    
                                    <div class="form-group mb-2">
                                        <label for="product_name" class="mb-1">Product Name<span class="text-danger">*</span></label>
                                        <input id="product_name" type="text" name="product_name" class="form-control" placeholder="Enter product name" value="{{ old('product_name') }}" required>
                                        @error('product_name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-2">
                                        <label for="invoice_no" class="mb-1">{{ __('parcel.invoice') }}</label>
                                        <input id="invoice_no" type="text" name="invoice_no" class="form-control" placeholder="{{ __('parcel.enter_invoice_number') }}" value="{{ old('invoice_no') }}">
                                        @error('invoice_no')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-2">
                                        <label for="category_id" class="mb-1">{{ __('parcel.category') }} <span class="text-danger">*</span></label>
                                        <select style="width: 100%" id="category_id" name="category_id" class="form-control select2" data-url="{{ route('parcel.deliveryCategory.deliveryWeight') }}">
                                            <option value="">{{ __('menus.select') }} {{ __('levels.category') }}</option>
                                            @foreach($deliveryCategories as $category)
                                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="weight" class="mb-1">{{ __('parcel.weight') }} <span class="text-danger">*</span></label>
                                        <input id="weight" type="number" step="0.01" name="weight" class="form-control" placeholder="{{ __('parcel.weight_kg') }}" value="{{ old('weight') }}" required>
                                        @error('weight')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="quantity" class="mb-1">{{ __('parcel.quantity') }} <span class="text-danger">*</span></label>
                                        <input id="quantity" type="number" name="quantity" class="form-control" placeholder="Enter quantity" value="{{ old('quantity', '1') }}" min="1" required>
                                        @error('quantity')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    
                                </div>

                                <!-- Right Column: Additional Details -->
                                <div class="col-md-6">
                                    <h5 class="text-primary mb-3"><i class="fas fa-cogs"></i> Additional Details</h5>

                                    <div class="form-group mb-1">
                                        <label for="priority_id" class="mb-1">{{ __('parcel.priority') }}</label>
                                        <select id="priority_id" class="form-control" name="priority_id">
                                            <option value="2" {{ old('priority_id') == 2 ? 'selected' : '' }}>{{ __('parcel.normal') }}</option>
                                            <option value="1" {{ old('priority_id') == 1 ? 'selected' : '' }}>{{ __('parcel.high') }}</option>
                                        </select>
                                        @error('priority_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-2">
                                        <label for="packaging_id" class="mb-1">{{ __('parcel.packaging') }}</label>
                                        <select id="packaging_id" class="form-control" name="packaging_id">
                                            <option value="">{{ __('menus.select') }} {{ __('menus.packaging') }}</option>
                                            @foreach ($packagings as $packaging)
                                                <option data-packagingamount="{{ $packaging->price }}" value="{{ $packaging->id }}" {{ old('packaging_id') == $packaging->id ? 'selected' : '' }}>
                                                    {{ $packaging->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('packaging_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Hidden field for delivery type - always set to NEXTDAY (2) -->
                                    <input type="hidden" id="delivery_type_id" name="delivery_type_id" value="2">

                                    @if (SettingHelper('fragile_liquid_status') == \App\Enums\Status::ACTIVE)
                                        <div class="form-group mb-1">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="fragileLiquid" data-amount="{{ SettingHelper('fragile_liquid_charge') }}" name="fragileLiquid" onchange="processCheck(this);">
                                                <label class="custom-control-label" for="fragileLiquid">{{ __('parcel.liquid_fragile') }} (+{{ SettingHelper('fragile_liquid_charge') }})</label>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="form-group mb-2">
                                        <label for="parcel_payment_method" class="mb-1">{{ __('parcel.payment_method') }} <span class="text-danger">*</span></label>
                                        <select style="width: 100%" class="form-control select2" id="parcel_payment_method" name="parcel_payment_method" required>
                                            <option value="">{{ __('menus.select') }} Payment Method</option>
                                            <option value="{{ App\Enums\ParcelPaymentMethod::COD }}">COD (Cash on Delivery)</option>
                                            <option value="{{ App\Enums\ParcelPaymentMethod::PREPAID }}">Prepaid</option>
                                        </select>
                                        @error('parcel_payment_method')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    
                                    <div class="form-group mb-2" id="cash-collection-group" style="display: none;">
                                        <label for="cash_collection" class="mb-1">{{ __('parcel.cash_collection') }} <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control cash-collection" id="cash_collection" name="cash_collection" placeholder="{{ __('parcel.Cash_amount_including_delivery_charge') }}" value="{{ old('cash_collection') }}">
                                        @error('cash_collection')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Row 3: Dimensions and Notes -->
                            <div class="row mb-4">
                                <!-- Left Column: Dimensions -->
                                <div class="col-md-6">
                                    <h5 class="text-primary mb-3"><i class="fas fa-ruler-combined"></i> Dimensions & Size</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group mb-2">
                                                <label for="length" class="mb-1">{{ __('parcel.length') }}</label>
                                                <input id="length" type="number" step="0.01" name="length" class="form-control" placeholder="Length" value="{{ old('length') }}">
                                                @error('length')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-2">
                                                <label for="breadth" class="mb-1">{{ __('parcel.breadth') }}</label>
                                                <input id="breadth" type="number" step="0.01" name="breadth" class="form-control" placeholder="Breadth" value="{{ old('breadth') }}">
                                                @error('breadth')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-2">
                                                <label for="height" class="mb-1">{{ __('parcel.height') }}</label>
                                                <input id="height" type="number" step="0.01" name="height" class="form-control" placeholder="Height" value="{{ old('height') }}">
                                                @error('height')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Column: Notes -->
                                <div class="col-md-6">
                                    <h5 class="text-primary mb-3"><i class="fas fa-sticky-note"></i> Notes & Instructions</h5>
                                    
                                    <div class="form-group mb-2">
                                        <label for="note" class="mb-1">{{ __('parcel.note') }}</label>
                                        <textarea id="note" name="note" class="form-control" rows="4" placeholder="{{ __('parcel.parcel_note') }}">{{ old('note') }}</textarea>
                                        @error('note')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" id="merchantVat" name="vat_tex" value="0" />
                            <input type="hidden" id="merchantCodCharge" name="cod_charge" value="0" />
                            <input type="hidden" id="chargeDetails" name="chargeDetails" value="" />

                            <!-- Buttons Row -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="form-actions text-right">
                                        <a href="{{ route('parcel.index') }}" class="btn btn-secondary btn-lg mr-3">
                                            <i class="fas fa-arrow-left"></i> {{ __('levels.back') }}
                                        </a>
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save"></i> {{ __('levels.save') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
            </div>
        </div>
    </div>
@endsection()
@push('styles')
    <style>
        .main-search-input-item {
            flex: 1;
            margin-top: 3px;
            position: relative;
        }

        #autocomplete-container,
        #autocomplete-input {
            position: relative;
            z-index: 101;
        }

        .main-search-input input,
        .main-search-input input:focus {
            font-size: 16px;
            border: none;
            background: #fff;
            margin: 0;
            padding: 0;
            height: 44px;
            line-height: 44px;
            box-shadow: none;
        }

        .input-with-icon i,
        .main-search-input-item.location a {
            padding: 5px 10px;
            z-index: 101;
        }

        .main-search-input-item.location a {
            position: absolute;
            right: -50px;
            top: 40%;
            transform: translateY(-50%);
            color: #999;
            padding: 10px;
        }

        .current-location {
            margin-right: 50px;
            margin-top: 5px;
            color: #FFCC00 !important;
        }

        .custom-map {
            width: 100%;
            height: 17rem;
        }

        .pac-container {
            width: 295px;
            position: absolute;
            left: 0px !important;
            top: 28px !important;
        }

        /* Simple flat styling for sections */
        .row.mb-4 {
            margin-bottom: 30px !important;
        }

        .form-actions {
            padding: 20px 0;
        }

        h5 i {
            margin-right: 8px;
        }

        .btn-lg {
            padding: 12px 24px;
            font-size: 16px;
            border-radius: 6px;
        }

        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }

        .form-group label {
            font-weight: 600;
            color: #495057;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush
@push('scripts')
    <script>
        var mapLat = '';
        var mapLong = '';
    </script>
    <script type="text/javascript" src="{{ static_asset('backend/js/parcel/map-current.js') }}"></script>
    <script async
        src="https://maps.googleapis.com/maps/api/js?key={{ googleMapSettingKey() }}&libraries=places&callback=initMap">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        var deliverChargeUrl = '{{ route('parcel.deliveryCharge.get') }}';
        var merchantUrl = '{{ route('parcel.merchant.get') }}';
    </script>
    <script src="{{ static_asset('backend/js/parcel/create.js') }}"></script>
    <script>
        function toggleCashCollection() {
            var paymentMethod = document.getElementById('parcel_payment_method').value;
            var cashGroup = document.getElementById('cash-collection-group');
            var cashInput = document.getElementById('cash_collection');
            
            console.log('Payment method changed to:', paymentMethod); // Debug log
            console.log('COD enum value:', '{{ App\Enums\ParcelPaymentMethod::COD }}'); // Debug log
            
            if (paymentMethod === '{{ App\Enums\ParcelPaymentMethod::COD }}') {
                cashGroup.style.display = 'block';
                cashInput.style.display = 'block';
                console.log('Showing cash collection field'); // Debug log
                
                // Set default value to 0.00 if field is empty
                var currentValue = parseFloat(cashInput.value) || 0;
                if (currentValue === 0) {
                    cashInput.value = '0.00';
                }
                
                // Update cash collection display and calculate COD charge
                var cashAmount = parseFloat(cashInput.value) || 0;
                $('#totalCashCollection').text(cashAmount.toFixed(2));
                $('#codChargeAmount').text('40.00'); // Fixed COD charge
                
                totalSum();
            } else {
                cashGroup.style.display = 'none';
                cashInput.value = '';
                $('#totalCashCollection').text('0.00');
                $('#codChargeAmount').text('0.00');
                console.log('Hiding cash collection field'); // Debug log
                totalSum();
            }
        }
        
        // Enhanced delivery charge calculation function
        function deliveryCharge() {
            var merchant_id = $("#merchant_id").val();
            var category_id = $("#category_id").val();
            var weight = $("#weight").val();
            var delivery_type_id = 2; // Always use NEXTDAY delivery type
            
            console.log('Delivery charge calculation:', {
                merchant_id, category_id, weight, delivery_type_id
            });

            if(merchant_id && category_id && weight) {
                $.ajax({
                    type: 'POST',
                    url: deliverChargeUrl,
                    data: {
                        'merchant_id': merchant_id,
                        'category_id': category_id,
                        'weight': weight,
                        'delivery_type_id': delivery_type_id
                    },
                    dataType: "json",
                    success: function (data) {
                        console.log('Delivery charge response:', data);
                        $('#deliveryChargeAmount').text(parseFloat(data || 0).toFixed(2));
                        totalSum();
                    },
                    error: function(xhr, status, error) {
                        console.error('Delivery charge calculation failed:', error);
                        $('#deliveryChargeAmount').text('0.00');
                        totalSum();
                    }
                });
            } else {
                console.log('Missing required fields for delivery charge calculation');
                $('#deliveryChargeAmount').text('0.00');
                totalSum();
            }
        }
        
        // Enhanced totalSum function
        function totalSum() {
            console.log('totalSum called');
            
            var totalCashCollection = parseFloat($('#totalCashCollection').text()) || 0;
            var deliveryChargeAmount = parseFloat($('#deliveryChargeAmount').text()) || 0;
            var codChargeAmount = parseFloat($('#codChargeAmount').text()) || 0;
            var liquidFragileAmount = parseFloat($('#liquidFragileAmount').text()) || 0;
            var packagingAmount = parseFloat($('#packagingAmount').text()) || 0;
            var vatTex = parseFloat($('#merchantVat').val()) || 0;
            
            console.log('Values:', {
                totalCashCollection,
                deliveryChargeAmount,
                codChargeAmount,
                liquidFragileAmount,
                packagingAmount,
                vatTex
            });
            
            // Calculate total delivery charges (excluding cash collection)
            var totalDeliveryCharges = deliveryChargeAmount + codChargeAmount + liquidFragileAmount + packagingAmount;
            var vatAmount = (totalDeliveryCharges * vatTex) / 100;
            var totalWithVat = totalDeliveryCharges + vatAmount;
            var currentPayable = totalCashCollection - totalWithVat;
            
            // Update display
            $('#VatAmount').text(vatAmount.toFixed(2));
            $('#totalDeliveryChargeAmount').text(totalDeliveryCharges.toFixed(2));
            $('#netPayable').text(totalWithVat.toFixed(2));
            $('#currentPayable').text(currentPayable.toFixed(2));
            
            // Create charge details object for backend
            var chargeDetails = {
                vatTex: vatTex,
                merchantCodCharge: 0,
                totalCashCollection: totalCashCollection,
                deliveryChargeAmount: deliveryChargeAmount,
                codChargeAmount: codChargeAmount,
                VatAmount: vatAmount,
                liquidFragileAmount: liquidFragileAmount,
                packagingAmount: packagingAmount,
                totalDeliveryChargeAmount: totalDeliveryCharges,
                currentPayable: currentPayable
            };
            
            $('#chargeDetails').val(JSON.stringify(chargeDetails));
            console.log('Charge details:', chargeDetails);
        }
        
        // Enhanced processCheck function for fragile/liquid
        function processCheck(element) {
            console.log('processCheck called', element);
            var liquidFragileAmount = 0;
            if($('#fragileLiquid').is(':checked')) {
                console.log('Checkbox is checked');
                $('.hideShowLiquidFragile').show();
                liquidFragileAmount = parseFloat($('#fragileLiquid').data('amount')) || 0;
                console.log('Liquid fragile amount:', liquidFragileAmount);
                $('#liquidFragileAmount').text(liquidFragileAmount.toFixed(2));
            } else {
                console.log('Checkbox is not checked');
                $('.hideShowLiquidFragile').hide();
                liquidFragileAmount = 0;
                $('#liquidFragileAmount').text('0.00');
            }
            console.log('Calling totalSum');
            totalSum();
        }
        
        // Wait for document ready and Select2 initialization
        $(document).ready(function() {
            console.log('Document ready - initializing payment method logic'); // Debug log
            
            // Initialize Select2 first if not already done
            $('#parcel_payment_method').select2();
            
            // Add event listeners for both regular and Select2 events
            $('#parcel_payment_method').on('change', toggleCashCollection);
            $('#parcel_payment_method').on('select2:select', toggleCashCollection);
            
            // Also add regular DOM event listener as backup
            document.getElementById('parcel_payment_method').addEventListener('change', toggleCashCollection);
            
            // Add category and weight change handlers
            $('#category_id').on('change', function() {
                deliveryCharge();
            });
            
            $('#weight').on('change keyup', function() {
                deliveryCharge();
            });
            
            // Add cash collection change handler for COD calculation
            $('#cash_collection').on('change keyup', function() {
                var cash_collection = parseFloat($(this).val()) || 0;
                $('#totalCashCollection').text(cash_collection.toFixed(2));
                totalSum();
            });
            
            // Add packaging change handler
            $('#packaging_id').on('change', function() {
                var amount = parseFloat($("select#packaging_id option:selected").data('packagingamount')) || 0;
                console.log('Packaging amount:', amount);
                
                if (amount > 0) {
                    $('#packagingShow').show();
                    $('#packagingAmount').text(amount.toFixed(2));
                } else {
                    $('#packagingShow').hide();
                    $('#packagingAmount').text('0.00');
                }
                totalSum();
            });
            
            // Add fragile/liquid checkbox handler
            $('#fragileLiquid').on('change', function() {
                processCheck(this);
            });
            
            // Initial call on page load to handle old values
            setTimeout(function() {
                console.log('Running initial toggle check'); // Debug log
                toggleCashCollection();
                // Trigger initial calculation if fields have values
                if ($('#cash_collection').val()) {
                    $('#totalCashCollection').text(parseFloat($('#cash_collection').val()).toFixed(2));
                }
                totalSum();
            }, 500); // Delay to ensure Select2 is fully loaded
            
            // Add event handlers for calculation triggers
            $('#merchant_id, #category_id, #weight').on('change input', function() {
                console.log('Field changed:', this.id, 'value:', $(this).val());
                deliveryCharge();
            });
            
            // Event handlers for checkbox fields
            $('#fragileLiquid').on('change', function() {
                console.log('Liquid/Fragile checkbox changed:', this.checked);
                processCheck(this);
            });
        });
    </script>
@endpush
