@extends('backend.partials.master')
@section('title')
    {{ __('parcel.title') }} {{ __('levels.duplicate') }}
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
                                        class="breadcrumb-link active">{{ __('levels.duplicate') }}</a></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 col-lg-12 col-xl-12">
                <h2 class="pageheader-title mb-4">{{ __('parcel.duplicate_parcel') }}</h2>
                <form action="{{ route('parcel.clone-store') }}" method="POST" enctype="multipart/form-data" id="basicform">
                    @csrf
                    <input type="hidden" name="parcel_id" value="{{ $parcel->id }}">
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
                                    <option value="{{ $parcel->merchant->id }}" selected>
                                        {{ $parcel->merchant->business_name }}
                                    </option>
                                </select>
                                @error('merchant_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group mb-2">
                                <label for="shopID" class="mb-1">{{ __('parcel.shop') }}</label>
                                <select style="width: 100%" id="shopID" name="shop_id" class="form-control" data-url="{{ route('parcel.merchant.shops') }}">
                                    @if($parcel->shop)
                                        <option value="{{ $parcel->shop->id }}" selected>
                                            {{ $parcel->shop->name }}
                                        </option>
                                    @endif
                                </select>
                                @error('shop_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group mb-2">
                                <label for="pickup_phone" class="mb-1">{{ __('parcel.pickup_phone') }}</label>
                                <input id="pickup_phone" type="text" name="pickup_phone" class="form-control" placeholder="{{ __('levels.pickup') }} {{ __('levels.phone') }}" value="{{ old('pickup_phone', $parcel->pickup_phone) }}" required data-parsley-type="number" minlength="10" maxlength="10" pattern="^\d{10}$">
                                @error('pickup_phone')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group mb-2">
                                <label for="pickup_address" class="mb-1">{{ __('parcel.pickup_address') }}</label>
                                <input id="pickup_address" type="text" name="pickup_address" class="form-control" placeholder="{{ __('levels.pickup') }} {{ __('levels.address') }}" value="{{ old('pickup_address', $parcel->pickup_address) }}" required>
                                <input type="hidden" id="pickup_lat" name="pickup_lat" value="{{ $parcel->pickup_lat }}">
                                <input type="hidden" id="pickup_long" name="pickup_long" value="{{ $parcel->pickup_long }}">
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
                                <input id="customer_name" type="text" name="customer_name" class="form-control" placeholder="{{ __('levels.customer_name') }}" value="{{ old('customer_name', $parcel->customer_name) }}" required>
                                @error('customer_name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group mb-2">
                                <label for="phone" class="mb-1">{{ __('parcel.customer_phone') }} <span class="text-danger">*</span></label>
                                <input id="phone" type="text" name="customer_phone" class="form-control" placeholder="{{ __('levels.customer_phone') }}" value="{{ old('customer_phone', $parcel->customer_phone) }}" required data-parsley-type="number" minlength="10" maxlength="10" pattern="^\d{10}$">
                                @error('customer_phone')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group mb-2">
                                <label for="customer_address" class="mb-1">{{ __('parcel.customer_address') }} <span class="text-danger">*</span></label>
                                <div class="main-search-input-item location location-search">
                                    <div id="autocomplete-container" class="form-group random-search">
                                        <input id="autocomplete-input" type="text" name="customer_address" class="recipe-search2 form-control" placeholder="Location Here!" value="{{ old('customer_address', $parcel->customer_address) }}" required>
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
                                <label for="product_name" class="mb-1">{{ __('parcel.product_name') }} <span class="text-danger">*</span></label>
                                <input id="product_name" type="text" name="product_name" class="form-control" placeholder="Enter product name" value="{{ old('product_name', $parcel->product_name) }}" required>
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
                                    @if(isset($deliveryCategories))
                                        @foreach ($deliveryCategories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id', $parcel->category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->title }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('category_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group mb-2">
                                <label for="weight" class="mb-1">{{ __('parcel.weight') }} <span class="text-danger">*</span></label>
                                <input id="weight" type="number" step="0.01" name="weight" class="form-control" placeholder="{{ __('parcel.weight_kg') }}" value="{{ old('weight', $parcel->weight) }}" required>
                                @error('weight')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group mb-2">
                                <label for="quantity" class="mb-1">{{ __('parcel.quantity') }} <span class="text-danger">*</span></label>
                                <input id="quantity" type="number" name="quantity" class="form-control" placeholder="Enter quantity" value="{{ old('quantity', $parcel->quantity ?? '1') }}" min="1" required>
                                @error('quantity')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <!-- Right Column: Additional Details -->
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3"><i class="fas fa-cogs"></i> Additional Details</h5>
                            
                            <div class="form-group mb-2">
                                <label for="priority_id" class="mb-1">{{ __('parcel.priority') }}</label>
                                <select id="priority_id" class="form-control" name="priority_id">
                                    <option value="2" {{ old('priority_id', $parcel->priority_type_id) == 2 ? 'selected' : '' }}>{{ __('parcel.normal') }}</option>
                                    <option value="1" {{ old('priority_id', $parcel->priority_type_id) == 1 ? 'selected' : '' }}>{{ __('parcel.high') }}</option>
                                </select>
                                @error('priority_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Hidden field for delivery type - always set to NEXTDAY (2) -->
                            <input type="hidden" id="delivery_type_id" name="delivery_type_id" value="2">

                            <div class="form-group mb-2">
                                <label for="packaging_id" class="mb-1">{{ __('parcel.packaging') }}</label>
                                <select id="packaging_id" class="form-control" name="packaging_id">
                                    <option value="">{{ __('menus.select') }} {{ __('menus.packaging') }}</option>
                                    @if(isset($packagings))
                                        @foreach ($packagings as $packaging)
                                            <option data-packagingamount="{{ $packaging->price }}" value="{{ $packaging->id }}" {{ old('packaging_id', $parcel->packaging_id) == $packaging->id ? 'selected' : '' }}>
                                                {{ $packaging->name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('packaging_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            @if (SettingHelper('fragile_liquid_status') == \App\Enums\Status::ACTIVE)
                                <div class="form-group mb-1">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="fragileLiquid" data-amount="{{ SettingHelper('fragile_liquid_charge') }}" name="fragileLiquid" {{ old('fragileLiquid', $parcel->liquid_fragile_amount) ? 'checked' : '' }} onchange="processCheck(this);">
                                        <label class="custom-control-label" for="fragileLiquid">{{ __('parcel.liquid_fragile') }} (+{{ SettingHelper('fragile_liquid_charge') }})</label>
                                    </div>
                                </div>
                            @endif

                            <div class="form-group mb-2">
                                <label for="parcel_payment_method" class="mb-1">{{ __('parcel.payment_method') }} <span class="text-danger">*</span></label>
                                <select style="width: 100%" class="form-control select2" id="parcel_payment_method" name="parcel_payment_method" required>
                                    <option value="">{{ __('menus.select') }} Payment Method</option>
                                    <option value="{{ App\Enums\ParcelPaymentMethod::COD }}" {{ old('parcel_payment_method', $parcel->parcel_payment_method) == App\Enums\ParcelPaymentMethod::COD ? 'selected' : '' }}>COD (Cash on Delivery)</option>
                                    <option value="{{ App\Enums\ParcelPaymentMethod::PREPAID }}" {{ old('parcel_payment_method', $parcel->parcel_payment_method) == App\Enums\ParcelPaymentMethod::PREPAID ? 'selected' : '' }}>Prepaid</option>
                                </select>
                                @error('parcel_payment_method')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            
                            <div class="form-group mb-2" id="cash-collection-group" style="display: {{ old('parcel_payment_method', $parcel->parcel_payment_method) == App\Enums\ParcelPaymentMethod::COD ? 'block' : 'none' }};">
                                <label for="cash_collection" class="mb-1">{{ __('parcel.cash_collection') }} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control cash-collection" id="cash_collection" name="cash_collection" placeholder="{{ __('parcel.Cash_amount_including_delivery_charge') }}" value="{{ old('cash_collection', $parcel->cash_collection) }}">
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
                                        <label for="length" class="mb-1">Length (cm)</label>
                                        <input id="length" type="number" step="0.01" name="length" class="form-control" placeholder="0.00" value="{{ old('length', $parcel->length) }}">
                                        @error('length')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group mb-2">
                                        <label for="breadth" class="mb-1">Breadth (cm)</label>
                                        <input id="breadth" type="number" step="0.01" name="breadth" class="form-control" placeholder="0.00" value="{{ old('breadth', $parcel->breadth) }}">
                                        @error('breadth')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group mb-2">
                                        <label for="height" class="mb-1">Height (cm)</label>
                                        <input id="height" type="number" step="0.01" name="height" class="form-control" placeholder="0.00" value="{{ old('height', $parcel->height) }}">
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
                                <textarea id="note" name="note" class="form-control" rows="6" style="resize: none; min-height: 140px;" placeholder="Add special instructions, handling notes, or delivery preferences...">{{ old('note', $parcel->note) }}</textarea>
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
                                    <i class="fas fa-times"></i> {{ __('levels.cancel') }}
                                </a>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-copy"></i> {{ __('levels.duplicate') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- JavaScript for payment method toggle -->
                    <script>
                        function toggleCashCollection() {
                            var paymentMethod = document.getElementById('parcel_payment_method').value;
                            var cashGroup = document.getElementById('cash-collection-group');
                            var cashInput = document.getElementById('cash_collection');
                            
                            if (paymentMethod === '{{ App\Enums\ParcelPaymentMethod::COD }}') {
                                cashGroup.style.display = 'block';
                                cashInput.disabled = false;
                                cashInput.required = true;
                                
                                // Add +40 COD charge if not already present
                                var currentValue = parseFloat(cashInput.value) || 0;
                                if (currentValue === 0) {
                                    cashInput.value = '40.00';
                                }
                            } else {
                                cashGroup.style.display = 'none';
                                cashInput.disabled = false;
                                cashInput.required = false;
                                cashInput.value = '';
                            }
                        }

                        // Set up event listeners after DOM loads
                        document.addEventListener('DOMContentLoaded', function() {
                            var paymentSelect = document.getElementById('parcel_payment_method');
                            if (paymentSelect) {
                                paymentSelect.addEventListener('change', toggleCashCollection);
                                
                                // Also handle Select2 events
                                $(paymentSelect).on('change', toggleCashCollection);
                                $(paymentSelect).on('select2:select', toggleCashCollection);
                                
                                // Initial call
                                toggleCashCollection();
                            }
                        });
                    </script>
                </form>
            </div>
        </div>
    </div>
@endsection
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
@endpush
