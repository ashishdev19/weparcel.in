@extends('backend.partials.master')
@section('title')
    {{ __('parcelhub.title') }} {{ __('levels.list') }}
@endsection
@section('maincontent')
    <!-- wrapper  -->
    <div class="container-fluid  dashboard-content">
        <!-- page header -->
        <div class="row">
            <div class="col-12">
                <div class="page-header">
                    <div class="page-breadcrumb">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route('dashboard.index')}}" class="breadcrumb-link">{{ __('menus.dashboard') }}</a></li>
                                <li class="breadcrumb-item"><a href="{{route('parcelhub.index') }}" class="breadcrumb-link">{{ __('parcelhub.title') }}</a></li>
                                <li class="breadcrumb-item"><a href="#" class="breadcrumb-link active">{{ __('levels.list') }}</a></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <!-- end page header -->
        <div class="row">
            <!-- data table  -->
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{route('parcelhub.filter')}}"  method="GET">
                            @csrf
                            <div class="row">
                                <div class="form-group col-12 col-sm-6 col-md-4 col-lg-4 col-xl-2">
                                    <label for="parcel_date">{{ __('parcel.date') }}</label>
                                    <input type="text" autocomplete="off" id="date" name="parcel_date" placeholder="Enter Date" class="form-control date_range_picker" value="{{ old('parcel_date',$request->parcel_date) }}">
                                    @error('parcel_date')
                                    <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-4 col-lg-4 col-xl-2">
                                    <label for="parcelStatus">{{ __('parcel.status') }}</label>
                                    <select style="width: 100%" id="parcelStatus"  name="parcel_status" class="form-control @error('parcel_status') is-invalid @enderror" >
                                        <option value="" selected> {{ __('menus.select') }} {{ __('levels.status') }}</option>
                                        @foreach (trans('parcelStatusFilter') as $key => $status)
                                            <option value="{{ $key}}" {{ (old('parcel_status',$request->parcel_status) == $key) ? 'selected' : '' }}>{{ $status }}</option>
                                        @endforeach
                                    </select>
                                    @error('parcel_status')
                                    <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-4 col-lg-4 col-xl-2">
                                    <label for="parcelMerchantid">{{ __('parcel.merchant') }}</label>
                                    <select style="width: 100%" id="parcelMerchantid"  name="parcel_merchant_id" class="form-control @error('parcel_merchant_id') is-invalid @enderror" data-url="{{ route('parcel.merchant.shops') }}">
                                        <option value=""> {{ __('menus.select') }} {{ __('merchant.title') }}</option>
                                    </select>
                                    @error('parcel_merchant_id')
                                    <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-4 col-lg-4 col-xl-2">
                                    <label for="parcelDeliveryManID">{{ __('parcel.deliveryman') }}</label>
                                    <select style="width: 100%" id="parcelDeliveryManID"  name="parcel_deliveryman_id" data-url="{{ route('parcel.deliveryman.search') }}" class="form-control @error('parcel_deliveryman_id') is-invalid @enderror">
                                        <option value="">{{ __('menus.select') }} {{ __('deliveryman.title') }}</option>
                                    </select>
                                    @error('parcel_deliveryman_id')
                                    <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-4 col-lg-4 col-xl-2">
                                    <label for="parcelPickupmanId">{{ __('parcel.pickupman') }}</label>
                                    <select style="width: 100%" id="parcelPickupmanId"  name="parcel_pickupman_id" data-url="{{ route('parcel.deliveryman.search') }}" class="form-control @error('parcel_pickupman_id') is-invalid @enderror" >
                                        <option value=""> {{ __('menus.select') }} {{ __('parcel.pickup_man') }}</option>
                                    </select>
                                    @error('parcel_pickupman_id')
                                    <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-4 col-lg-4 col-xl-2">
                                    <label for="invoice_id">{{ __('parcel.invoice_id') }}</label>
                                    <input id="invoice_id" type="text" name="invoice_id"  placeholder="{{ __('parcel.invoice_id') }}" autocomplete="off" class="form-control" value="{{old('invoice_id',$request->invoice_id)}}">
                                    @error('parcel_customer_phone')
                                    <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-4 col-lg-4 col-xl-2 pt-1 pl-0">
                                    <div class="col-12 pt-3 d-flex justify-content text-right">
                                        <button type="submit" class="btn btn-sm btn-space btn-primary"><i class="fa fa-filter"></i> {{ __('levels.filter') }}</button>
                                        <a href="{{ route('parcelhub.index') }}" class="btn btn-sm btn-space btn-secondary"><i class="fa fa-eraser"></i> {{ __('levels.clear') }}</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="card">
                    <div class="row pl-4 pr-4 pt-4">
                        <div class="col-12 col-xl-6">
                            <form action="{{route('parcelhub.search') }}" method="get">
                                @csrf
                                <div class="d-flex parcelsearchFlex">
                                    <p class="h3">Hub Parcels</p>
                                    <input id="Psearch" class="form-control parcelSearch group-input d-lg-block " name="search" type="text" placeholder="{{ __('levels.search') }}..." value="{{ $request->search }}">
                                    <button type="submit" class="btn btn-sm btn-space btn-primary group-btn  d-lg-block" style="margin-bottom: 0px;margin-left:0px!important"><i class="fa fa-filter"></i> {{ __('levels.search') }}</button>
                                </div>
                            </form>
                        </div>
                        <div class="col-12 d-lg-none">
                            <form action="{{route('parcelhub.search') }}" method="get">
                                @csrf
                                <div class="d-flex parcelsearchFlex ml-0">
                                    <input id="Psearch" class="parcelml-0 form-control  group-input w-100 " name="search" type="text" placeholder="{{ __('levels.search') }}..." value="{{ $request->search }}">
                                    <button type="submit" class="btn btn-sm btn-space btn-primary group-btn" style="margin-bottom: 0px;margin-left:0px!important"><i class="fa fa-filter"></i> {{ __('levels.search') }}</button>
                                </div>
                            </form>
                        </div>
                        @if(hasPermission('parcel_create'))
                            <div class="col-12 col-xl-6 mt-2 mt-lg-2 mt-xl-0">
                                <div class="text-right d-flex justify-content-end parcel-index-bulk">
                                    {{-- multiple parcel label print --}}
                                    <form action="{{ route('parcelhub.multiple.print-label') }}" method="get" target="_blank" id="print_label_form">
                                        @csrf
                                        <div id="print_label_content"></div>
                                        <button type="submit" class="btn btn-sm btn-primary mr-2 multiplelabelprint" data-parcels='' style="display: none">{{ __('levels.print_label') }}</button>
                                    </form>
                                    {{-- end multiple parcel label print --}

                                    {{-- Export buttons --}}
                                    <a href="{{ route('parcelhub.export', ['format' => 'xlsx']) }}" class="btn btn-sm btn-success mr-2" data-toggle="tooltip" data-placement="top" title="Export Excel"><i class="fa fa-download"></i> {{ __('parcel.export_xlsx') }}</a>
                                    <a href="{{ route('parcelhub.export', ['format' => 'csv']) }}" class="btn btn-sm btn-success mr-2" data-toggle="tooltip" data-placement="top" title="Export CSV"><i class="fa fa-download"></i> {{ __('parcel.export_csv') }}</a>

                                    {{-- Add button --}}
                                    @if(hasPermission('parcel_create'))
                                        <a href="{{ route('parcelhub.create') }}" class="btn btn-sm btn-primary mr-2" data-toggle="tooltip" data-placement="top" title="Add"><i class="fa fa-plus"></i> {{ __('levels.add') }}</a>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="table" class="table    parcelTable" style="width:100%">
                                <thead>
                                <tr>
                                    <th class="parcel-index permission-check-box">
                                        <input type="checkbox" id="tick-all" class="form-check-input"/>
                                    </th>
                                    <th>{{ __('###') }}</th>
                                    <th>{{ __('parcelhub.tracking_id') }}</th>
                                    <th>{{ __('parcelhub.sender_info') }}</th>
                                    <th>{{ __('parcelhub.receiver_info') }}</th>
                                    <th>{{ __('parcelhub.amount')}}</th>
                                    <th>{{ __('parcelhub.priority') }}</th>
                                    <th>{{ __('parcelhub.status') }}</th>
                                    @if(hasPermission('parcel_status_update') == true)
                                        <th>{{ __('parcel.status_update') }}</th>
                                    @endif
                                    <th>{{ __('parcelhub.payment_method')}}</th>
                                    <th>View Proof of Delivery</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php
                                    $i=1;
                                @endphp
                                @foreach($parcelhubs as $parcelhub)
                                    <tr>
                                        <td class="parcel-index permission-check-box">
                                            <input type="checkbox" name="parcels[][{{ $parcelhub->id }}]" value="{{ $parcelhub->id }}" class="common-key form-check-input" />
                                        </td>
                                        <td>
                                            <div class="row">
                                                <button tabindex="-1" data-toggle="dropdown" type="button" class="btn btn-sm ml-2 bnone">...</button>
                                                <div class="dropdown-menu">
                                                    <a href="{{ route('parcelhub.details',$parcelhub->id) }}" class="dropdown-item"><i class="fa fa-eye" aria-hidden="true"></i> {{__('levels.view')}}</a>
                                                    <a href="{{ route('parcelhub.edit',$parcelhub->id) }}" class="dropdown-item"><i class="fas fa-edit" aria-hidden="true"></i> {{__('levels.edit')}}</a>
                                                    <a href="{{ route('parcelhub.logs',$parcelhub->id) }}" class="dropdown-item"><i class="fas fa-history" aria-hidden="true"></i> {{__('levels.parcel_logs')}}</a>
                                                    <a href="{{ route('parcelhub.clone',$parcelhub->id) }}" class="dropdown-item"><i class="fas fa-clone" aria-hidden="true"></i> {{__('levels.clone')}}</a>
                                                    <a href="{{ route('parcelhub.print',$parcelhub->id) }}" class="dropdown-item"><i class="fas fa-print" aria-hidden="true"></i> {{__('levels.print')}}</a>
                                                    <a href="{{ route('parcelhub.print-label',$parcelhub->id) }}" target="_blank" class="dropdown-item"><i class="fas fa-print" aria-hidden="true"></i> {{__('levels.print_label')}}</a>
                                                    @if(hasPermission('parcel_delete'))
                                                        <div class="dropdown-divider"></div>
                                                        <a href="#" class="dropdown-item text-danger delete-parcelhub" data-id="{{ $parcelhub->id }}" data-url="{{ route('parcelhub.destroy', $parcelhub->id) }}"><i class="fas fa-trash" aria-hidden="true"></i> {{__('levels.delete')}}</a>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td> {{__('levels.track_id')}}: <span class="active">{{ $parcelhub->tracking_id }}</td>
                                        <td class="merchantpayment">
                                            <div class="w150">
                                                <div class="d-flex">
                                                    <i class="fa fa-user"></i>&nbsp;<p>{{$parcelhub->sender_name}}</p>
                                                </div>
                                                <div class="d-flex">
                                                    <i class="fas fa-phone"></i>&nbsp;<p>{{$parcelhub->sender_phone}}</p>
                                                </div>
                                                <div class="d-flex">
                                                    <i class="fas fa-map-marker-alt"></i>&nbsp;<p>{{$parcelhub->sender_address}}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="merchantpayment">
                                            <div class="w150">
                                                <div class="d-flex">
                                                    <i class="fa fa-user"></i>&nbsp;<p>{{$parcelhub->receiver_name}}</p>
                                                </div>
                                                <div class="d-flex">
                                                    <i class="fas fa-phone"></i>&nbsp;<p>{{$parcelhub->receiver_phone}}</p>
                                                </div>
                                                <div class="d-flex">
                                                    <i class="fas fa-map-marker-alt"></i>&nbsp;<p>{{$parcelhub->receiver_address}}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="w250">
                                                {{__('levels.delivery_charge')}}: <span class="text-dark">{{settings()->currency}}{{$parcelhub->delivery_charge}}</span>
                                                <br>
                                                @if($parcelhub->parcel_payment_method == 'cod')
                                                    {{__('levels.cash_collection')}}: <span class="text-dark">{{settings()->currency}}{{$parcelhub->cash_collection}}</span>
                                                    <br>
                                            @endif
                                                {{__('levels.weight')}}: <span class="text-dark">{{$parcelhub->weight}} kg</span>
                                                <br>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $parcelhub->priority_id == 1 ? 'info' : 'danger' }}">
                                                {{ $parcelhub->priority_name }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $parcelhub->status == 1 ? 'success' : 'secondary' }}">
                                                {{ $parcelhub->status_name }}
                                            </span>
                                            <br>
                                            <small class="text-muted">{{ $parcelhub->created_at->format('d M Y') }}</small>
                                        </td>
                                        @if(hasPermission('parcel_status_update') == true)
                                            <td>
                                                @if(\App\Enums\ParcelStatus::DELIVERED !== $parcelhub->status && \App\Enums\ParcelStatus::PARTIAL_DELIVERED !== $parcelhub->status && \App\Enums\ParcelStatus::RETURN_RECEIVED_BY_MERCHANT !== $parcelhub->status)
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend be-addon">
                                                            <button tabindex="-1" data-toggle="dropdown" type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split"><span class="sr-only">Toggle Dropdown</span></button>
                                                <div class="dropdown-menu">
                                                                {!! parcelhubStatus($parcelhub)  !!}
                                                            </div>
                                                </div>
                                            </div>
                                                @else
                                                    ...
                                                @endif
                                            </td>
                                        @endif
                                        <td> 
                                            <span class="badge badge-{{ $parcelhub->parcel_payment_method == 'cod' ? 'warning' : 'success' }}">
                                                {{ $parcelhub->payment_method_name }}
                                            </span>
                                        </td>
                                        <td>
                                            @if( $parcelhub->status == \App\Enums\ParcelStatus::DELIVERED)
                                                <a href="{{route('parcelhub.deliveredInfo',$parcelhub->id)}}" class="btn btn-sm btn-warning ml-1" data-toggle="tooltip" data-placement="top" title="View Proof of Delivery">{{ __('levels.view') }}</a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            
                            @if($parcelhubs->count() == 0)
                                <div class="text-center py-4">
                                    <i class="fa fa-box fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No parcelhub records found</h5>
                                    <p class="text-muted">There are no parcels in the parcelhub table.</p>
                                    {{-- Create link removed - admin panel only views parcelhub data --}}
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
            <!-- end data table  -->
        </div>
    </div>
    <!-- end wrapper  -->
    
    <!-- Modal Includes -->
    @include('backend.parcelhub.pickup_assign_modal')
    @include('backend.parcelhub.pickup_re_schedule_modal')
    @include('backend.parcelhub.received_by_pickup_modal')
    @include('backend.parcelhub.transfer_to_hub_modal')
    @include('backend.parcelhub.received_by_hub_modal')
    @include('backend.parcelhub.received_warehouse_modal')
    @include('backend.parcelhub.delivery_man_assign_modal')
    @include('backend.parcelhub.delivered_modal')
    @include('backend.parcelhub.partial_delivered_modal')

@endsection()

<!-- css  -->
@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <style>
        #selectAssignType .select2-container .select2-selection--single {
            height: 32px !important;
        }
        
        /* Status update dropdown styling */
        .dropdown-menu {
            max-height: 400px;
            overflow-y: auto;
        }
        
        .dropdown-header {
            font-weight: bold;
            color: #495057;
            background-color: #f8f9fa;
            padding: 8px 16px;
            margin: 0;
            border-bottom: 1px solid #dee2e6;
        }
        
        .dropdown-item {
            padding: 8px 16px;
            display: flex;
            align-items: center;
        }
        
        .dropdown-item i {
            margin-right: 8px;
            width: 16px;
            text-align: center;
        }
        
        .dropdown-item:hover {
            background-color: #e9ecef;
        }
        
        .dropdown-divider {
            margin: 4px 0;
        }
        
        /* Status badge colors */
        .badge-warning {
            background-color: #ffc107 !important;
            color: #212529 !important;
        }
        
        .badge-info {
            background-color: #17a2b8 !important;
            color: #fff !important;
        }
        
        .badge-primary {
            background-color: #007bff !important;
            color: #fff !important;
        }
        
        .badge-success {
            background-color: #28a745 !important;
            color: #fff !important;
        }
        
        .badge-danger {
            background-color: #dc3545 !important;
            color: #fff !important;
        }
        
        .badge-secondary {
            background-color: #6c757d !important;
            color: #fff !important;
        }
    </style>
@endpush
<!-- js  -->
@push('scripts')
    <script src="{{ static_asset('js/onscan.js/onscan.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script type="text/javascript" src="{{ static_asset('backend/js/date-range-picker/date-range-picker-custom.js') }}"></script>
    <script src="{{ static_asset('backend/js/parcelhub/deliveryman-search.js') }}"></script>
    <script>
        // Enhanced modal trigger functionality for parcelhub status updates
        $(document).ready(function() {
            console.log('🚀 Enhanced Parcelhub Modal System Initialized');
            
            // Function to detect modal target with multiple methods
            function detectModalTarget($button) {
                var detectionMethods = {
                    'data-target': $button.data('target'),
                    'attr-data-target': $button.attr('data-target'),
                    'data-toggle': $button.data('toggle'),
                    'data-modal': $button.data('modal'),
                    'href': $button.attr('href')
                };
                
                console.log('🔍 Detection methods for button:', detectionMethods);
                
                // Priority order: data-target, then data-modal, then href
                var modalTarget = detectionMethods['data-target'] || 
                                 detectionMethods['attr-data-target'] || 
                                 detectionMethods['data-modal'] || 
                                 detectionMethods['href'];
                
                // Text-based detection as fallback
                if (!modalTarget) {
                    var buttonText = $button.text().trim().toLowerCase();
                    var textMappings = {
                        'pickup assign': '#pickup_assign_modal',
                        'pickup re schedule': '#pickup_re_schedule_modal',
                        'received by pickup': '#received_by_pickup_modal',
                        'transfer to hub': '#transfer_to_hub_modal',
                        'received by hub': '#received_by_hub_modal',
                        'received warehouse': '#received_warehouse_modal',
                        'delivery man assign': '#delivery_man_assign_modal',
                        'delivered': '#delivered_modal',
                        'partial delivered': '#partial_delivered_modal'
                    };
                    
                    for (var text in textMappings) {
                        if (buttonText.includes(text)) {
                            modalTarget = textMappings[text];
                            console.log('📝 Text-based detection matched:', text, '→', modalTarget);
                            break;
                        }
                    }
                }
                
                return modalTarget;
            }
            
            // Enhanced click handler with multi-priority detection
            $(document).on('click', '.parcelhub-status-update[data-target], .parcelhub-status-update[data-toggle="modal"], .status-btn[data-target], [data-target*="modal"][data-toggle="modal"]', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                var $button = $(this);
                console.log('🎯 Modal Button clicked:', $button[0]);
                console.log('📊 Button data:', {
                    'data-target': $button.data('target'),
                    'data-toggle': $button.data('toggle'),
                    'data-url': $button.data('url'),
                    'text': $button.text().trim(),
                    'classes': $button.attr('class')
                });
                
                var modalTarget = detectModalTarget($button);
                console.log('🎯 Modal target detected:', modalTarget);
                
                if (modalTarget && modalTarget.includes('#')) {
                    var modalId = modalTarget.replace('#', '');
                    var $modal = $('#' + modalId);
                    
                    if ($modal.length > 0) {
                        console.log('✅ Modal found and opening:', modalId);
                        
                        // Extract parcel data
                        var parcelId = $button.data('parcel-id') || $button.data('id') || $button.closest('tr').find('input[name="parcel_id"]').val();
                        var parcelhubId = $button.data('parcelhub-id') || parcelId;
                        
                        console.log('📦 Parcel data for modal:', { parcelId, parcelhubId });
                        
                        // Populate modal fields
                        $modal.find('.modal_parcel_id').val(parcelId);
                        $modal.find('input[name="parcel_id"]').val(parcelId);
                        $modal.find('input[name="parcelhub_id"]').val(parcelhubId);
                        
                        // Clear previous form data
                        $modal.find('input[type="text"], textarea, select').not('.modal_parcel_id, input[name="parcel_id"], input[name="parcelhub_id"], input[name="status"]').val('');
                        
                        // Special handling for pickup modals to pre-populate deliveryman
                        if (modalId === 'pickup_re_schedule_modal' || modalId === 'pickup_assign_modal') {
                            // Fetch parcel data with pickup man info
                            $.ajax({
                                url: '{{ route("parcelhub.parcel.data") }}',
                                type: 'POST',
                                data: {
                                    parcel_id: parcelId,
                                    _token: $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function(response) {
                                    console.log('📦 Parcel data response:', response);
                                    var $select;
                                    if (modalId === 'pickup_re_schedule_modal') {
                                        $select = $('#delivery_man_search_reschedule');
                                    } else if (modalId === 'pickup_assign_modal') {
                                        $select = $('#delivery_man_search_assign');
                                    }
                                    
                                    if ($select && $select.length > 0) {
                                        // Clear existing options
                                        $select.empty();
                                        
                                        if (response.success && response.pickup_man) {
                                            // Pre-populate with existing pickup man
                                            var option = new Option(response.pickup_man.name, response.pickup_man.id, true, true);
                                            $select.append(option);
                                            $select.trigger('change');
                                            console.log('✅ Pre-populated existing pickup man:', response.pickup_man.name);
                                        } else if (modalId === 'pickup_re_schedule_modal') {
                                            // For pickup reschedule modal, try to use last selected deliveryman from localStorage
                                            var savedDeliveryman = localStorage.getItem('last_selected_pickup_deliveryman');
                                            if (savedDeliveryman) {
                                                try {
                                                    var deliverymanData = JSON.parse(savedDeliveryman);
                                                    // Check if the saved data is not too old (optional: within 7 days)
                                                    var sevenDaysAgo = new Date().getTime() - (7 * 24 * 60 * 60 * 1000);
                                                    if (deliverymanData.timestamp > sevenDaysAgo) {
                                                        var option = new Option(deliverymanData.name, deliverymanData.id, true, true);
                                                        $select.append(option);
                                                        $select.trigger('change');
                                                        console.log('🍪 Pre-populated from localStorage (' + modalId + '):', deliverymanData.name);
                                                    } else {
                                                        console.log('🕒 Saved deliveryman data is too old, skipping');
                                                        localStorage.removeItem('last_selected_pickup_deliveryman');
                                                    }
                                                } catch (e) {
                                                    console.error('❌ Error parsing saved deliveryman data:', e);
                                                    localStorage.removeItem('last_selected_pickup_deliveryman');
                                                }
                                            } else {
                                                console.log('ℹ️ No saved deliveryman found in localStorage');
                                            }
                                        } else {
                                            console.log('ℹ️ No pickup man found for this parcel');
                                        }
                                    }
                                },
                                error: function(xhr, status, error) {
                                    console.error('❌ Error fetching parcel data:', error);
                                }
                            });
                        }
                        
                        // Pre-populate hub selection for transfer to hub modal from received warehouse
                        if (modalId === 'transfer_to_hub_modal') {
                            var savedHub = localStorage.getItem('last_selected_warehouse_hub');
                            if (savedHub) {
                                try {
                                    var hubData = JSON.parse(savedHub);
                                    // Check if the saved data is not too old (optional: within 7 days)
                                    var sevenDaysAgo = new Date().getTime() - (7 * 24 * 60 * 60 * 1000);
                                    if (hubData.timestamp > sevenDaysAgo) {
                                        // Pre-populate the "from hub" field
                                        $('#from_hub').val(hubData.id);
                                        console.log('🍪 Pre-populated from hub from localStorage:', hubData.name);
                                    } else {
                                        console.log('🕒 Saved hub data is too old, skipping');
                                        localStorage.removeItem('last_selected_warehouse_hub');
                                    }
                                } catch (e) {
                                    console.error('❌ Error parsing saved hub data:', e);
                                    localStorage.removeItem('last_selected_warehouse_hub');
                                }
                            } else {
                                console.log('ℹ️ No saved hub found in localStorage');
                            }
                        }
                        
                        // Pre-populate deliveryman name for delivered modal
                        if (modalId === 'delivered_modal') {
                            // Fetch parcel data with deliveryman info
                            $.ajax({
                                url: '{{ route("parcelhub.parcel.data") }}',
                                type: 'POST',
                                data: {
                                    parcel_id: parcelId,
                                    _token: $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function(response) {
                                    console.log('📦 Delivered modal parcel data:', response);
                                    if (response.success && response.delivery_man) {
                                        // Pre-populate the delivered by field with deliveryman name
                                        $('#delivered_by').val(response.delivery_man.name);
                                        console.log('✅ Pre-populated deliveryman for delivered modal:', response.delivery_man.name);
                                        
                                        // Store deliveryman info in localStorage
                                        var deliverymanData = {
                                            id: response.delivery_man.id,
                                            name: response.delivery_man.name,
                                            timestamp: new Date().getTime()
                                        };
                                        localStorage.setItem('last_assigned_deliveryman', JSON.stringify(deliverymanData));
                                        console.log('💾 Saved assigned deliveryman to localStorage:', deliverymanData);
                                    } else {
                                        console.log('ℹ️ No deliveryman assigned for this parcel');
                                        $('#delivered_by').val('');
                                    }
                                },
                                error: function(xhr, status, error) {
                                    console.error('❌ Error fetching parcel data for delivered modal:', error);
                                }
                            });
                        }
                        
                        // Show the modal
                        $modal.modal('show');
                        
                        return false;
                    } else {
                        console.error('❌ Modal not found:', modalId);
                        console.log('Available modals:', $('[id*="modal"]').map(function() { return this.id; }).get());
                    }
                } else {
                    console.log('⚠️ No modal target detected for this button');
                }
            });
            
            // Direct status update handler for non-modal statuses (like cancel operations)
            $(document).on('click', '.parcelhub-status-update[data-url]:not([data-target]):not([data-toggle="modal"])', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                var $button = $(this);
                var url = $button.data('url');
                var parcelId = $button.data('parcel-id');
                var status = $button.data('status');
                
                console.log('🔄 Direct status update clicked:', { 
                    button: $button[0],
                    url: url, 
                    parcelId: parcelId, 
                    status: status,
                    text: $button.text().trim()
                });
                
                if (url && parcelId && status) {
                    // Confirm for cancel operations
                    var buttonText = $button.text().trim().toLowerCase();
                    var isCancel = buttonText.includes('cancel');
                    
                    if (isCancel) {
                        var confirmMessage = 'Are you sure you want to proceed with this cancellation?';
                        
                        // Specific messages for different cancel operations
                        if (buttonText.includes('pickup assign')) {
                            confirmMessage = 'Are you sure? You want to cancel the pickup assignment?';
                        } else if (buttonText.includes('received by pickup')) {
                            confirmMessage = 'Are you sure? You want to cancel the "Received by Pickup Man"';
                        } else if (buttonText.includes('delivery man assign')) {
                            confirmMessage = 'Are you sure? You want to cancel the delivery man assignment?';
                        } else if (buttonText.includes('delivery re-schedule') || buttonText.includes('delivery reschedule')) {
                            confirmMessage = 'Are you sure? You want to cancel the delivery reschedule?';
                        } else if (buttonText.includes('pickup re-schedule') || buttonText.includes('pickup reschedule')) {
                            confirmMessage = 'Are you sure? You want to cancel the pickup reschedule?';
                        } else if (buttonText.includes('transfer to hub')) {
                            confirmMessage = 'Are you sure? You want to cancel the hub transfer?';
                        } else if (buttonText.includes('received by hub')) {
                            confirmMessage = 'Are you sure? You want to cancel the "Received by Hub"';
                        } else if (buttonText.includes('delivered')) {
                            confirmMessage = 'Are you sure? You want to cancel the delivery?';
                        } else if (buttonText.includes('partial delivered')) {
                            confirmMessage = 'Are you sure? You want to cancel the partial delivery?';
                        } else if (buttonText.includes('received warehouse')) {
                            confirmMessage = 'Are you sure? You want to cancel the warehouse receipt?';
                        }
                        
                        if (!confirm(confirmMessage)) {
                            return false;
                        }
                    }
                    
                    console.log('🔄 Sending AJAX request...');
                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: {
                            parcel_id: parcelId,
                            parcel_status: status,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            console.log('✅ AJAX Success:', response);
                            if (response.success) {
                                toastr.success(response.message);
                                location.reload(); // Simple refresh
                            } else {
                                toastr.error(response.message);
                            }
                        },
                        error: function(xhr) {
                            console.error('❌ AJAX Error:', xhr);
                            toastr.error('Error updating status. Please try again.');
                        }
                    });
                } else {
                    console.error('❌ Missing required data:', { url, parcelId, status });
                }
            });
            
            // Form submission handlers for modals
            $('form[id*="_form"]').on('submit', function(e) {
                e.preventDefault();
                
                var $form = $(this);
                var formData = $form.serialize();
                var actionUrl = $form.attr('action');
                var formId = $form.attr('id');
                
                // Save selected deliveryman to localStorage for pickup reschedule form only
                if (formId === 'pickup_reschedule_form') {
                    var selectedDeliverymanId = $form.find('select[name="delivery_man_id"]').val();
                    var selectedDeliverymanText = $form.find('select[name="delivery_man_id"] option:selected').text();
                    
                    if (selectedDeliverymanId && selectedDeliverymanText) {
                        var deliverymanData = {
                            id: selectedDeliverymanId,
                            name: selectedDeliverymanText,
                            timestamp: new Date().getTime()
                        };
                        localStorage.setItem('last_selected_pickup_deliveryman', JSON.stringify(deliverymanData));
                        console.log('💾 Saved deliveryman to localStorage from ' + formId + ':', deliverymanData);
                    }
                }
                
                // Save selected hub to localStorage for received warehouse form
                if (formId === 'received_warehouse_form') {
                    var selectedHubId = $form.find('select[name="hub_id"]').val();
                    var selectedHubText = $form.find('select[name="hub_id"] option:selected').text();
                    
                    if (selectedHubId && selectedHubText) {
                        var hubData = {
                            id: selectedHubId,
                            name: selectedHubText,
                            timestamp: new Date().getTime()
                        };
                        localStorage.setItem('last_selected_warehouse_hub', JSON.stringify(hubData));
                        console.log('💾 Saved warehouse hub to localStorage from ' + formId + ':', hubData);
                    }
                }
                
                $.ajax({
                    url: actionUrl,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $form.closest('.modal').modal('hide');
                            location.reload();
                        } else {
                            toastr.error(response.message || 'Update failed');
                        }
                    },
                    error: function(xhr) {
                        toastr.error('Error updating status. Please try again.');
                    }
                });
            });
        });
        
        $(document).ready(function() {
            // Multiple print label functionality
            $('#tick-all').on('change', function() {
                if ($(this).is(':checked')) {
                    $('.common-key').prop('checked', true);
                } else {
                    $('.common-key').prop('checked', false);
                }
                updateMultiplePrintButton();
            });

            $('.common-key').on('change', function() {
                updateMultiplePrintButton();
            });

            function updateMultiplePrintButton() {
                var checkedParcels = $('.common-key:checked');
                var multiplePrintBtn = $('.multiplelabelprint');
                
                if (checkedParcels.length > 0) {
                    var parcelIds = [];
                    checkedParcels.each(function() {
                        parcelIds.push($(this).val());
                    });
                    
                    // Update the form action with parcel IDs
                    $('#print_label_form').attr('action', '{{ route("parcelhub.multiple.print-label") }}?parcels=' + parcelIds.join(','));
                    multiplePrintBtn.show();
                } else {
                    multiplePrintBtn.hide();
                }
            }

            // Delete parcelhub functionality
            $('.delete-parcelhub').on('click', function(e) {
                e.preventDefault();
                
                var parcelId = $(this).data('id');
                var url = $(this).data('url');
                
                if (confirm('Are you sure you want to delete this parcel? This action cannot be undone.')) {
                    $.ajax({
                        url: url,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                toastr.success(response.message);
                                // Remove the row from the table
                                $('tr').has('input[value="' + parcelId + '"]').fadeOut();
                            } else {
                                toastr.error(response.message);
                            }
                        },
                        error: function(xhr) {
                            toastr.error('Error deleting parcel. Please try again.');
                        }
                    });
                }
            });
        });
    </script>
 
@endpush 
