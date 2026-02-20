@extends('backend.partials.master')
@section('title')
    {{ __('parcelhub.title') }} {{ __('levels.logs') }}
@endsection
@section('maincontent')
<!-- wrapper  -->
<div class="container-fluid dashboard-content">
    <!-- pageheader -->
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="page-header">
                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('hub-panel.dashboard') }}" class="breadcrumb-link">{{ __('levels.dashboard') }}</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('hub-panel.parcelhub.index') }}" class="breadcrumb-link">{{ __('parcelhub.title') }}</a></li>
                            <li class="breadcrumb-item"><a href="#" class="breadcrumb-link active">{{ __('levels.logs') }}</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- end pageheader -->
    
    <section class="mt-5 pt-5">
        <div class="row">
            <div class='col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12'>
                <ul class="progressbar">
                    <li class="@if($parcelhub->status >= 1) active @endif">
                        <i class="fas fa-hourglass-start"></i>
                        <i class="fa fa-check"></i>
                        <label>Pickup Assigned</label>
                    </li>
                    <li class="@if($parcelhub->status >= 2) active @endif">
                        <i class="fas fa-truck-loading"></i>
                        <i class="fa fa-check"></i>
                        <label>Picked Up</label>
                    </li>
                    <li class="@if($parcelhub->status >= 3) active @endif">
                        <i class="fas fa-warehouse"></i>
                        <i class="fa fa-check"></i>
                        <label>{{ __('parcelhub.warehouse') }}</label>
                    </li>
                    <li class="@if($parcelhub->status >= 4) active @endif">
                        <i class="fa fa-truck"></i>
                        <i class="fa fa-check"></i>
                        <label>{{ __('parcelhub.deliveryman_assigned') }}</label>
                    </li>
                    <li class="@if($parcelhub->status >= 5) active @endif">
                        <i class="fas fa-handshake"></i>
                        <i class="fa fa-check"></i>
                        <label>{{ __('parcelhub.delivered') }}</label>
                    </li>
                </ul>
            </div>
            <!-- <div class="col-xl-4">
                <section class="cd-timeline js-cd-timeline">
                    <div class="cd-timeline__container">
                        @if(isset($parcelevents) && $parcelevents->count() > 0)
                            @foreach ($parcelevents as $log)
                                @switch($log->parcel_status)
                                    @case(\App\Enums\ParcelStatus::PICKUP_ASSIGN)
                                        <div class="cd-timeline__block js-cd-block">
                                            <div class="active cd-timeline__content js-cd-content">
                                                <strong>{{__('parcelLogs.'.@$log->parcel_status)}}</strong><br>
                                                <span>{{__('parcel.pickup_man')}}: {{isset($log->pickupman)? @$log->pickupman->user->name:''}}</span><br>
                                                <span>{{__('levels.mobile')}}: {{isset($log->pickupman)? @$log->pickupman->user->mobile:''}}</span><br>
                                                <span>{{__('levels.note')}}: {{@$log->note}}</span><br/>
                                                <div class="">
                                                    <strong>{!! @dateFormat($log->created_at) !!}</strong><br>
                                                    <small>{!! @date('h:i a', strtotime($log->created_at)) !!}</small>
                                                </div>
                                            </div>
                                        </div>
                                    @break
                                    @case(\App\Enums\ParcelStatus::PICKUP_RE_SCHEDULE)
                                        <div class="cd-timeline__block js-cd-block">
                                            <div class="active cd-timeline__content js-cd-content">
                                                <strong>{{__('parcelLogs.'.@$log->parcel_status)}}</strong><br>
                                                <span>{{__('parcel.pickup_man')}}: {{isset($log->pickupman)? @$log->pickupman->user->name:''}}</span><br>
                                                <span>{{__('levels.mobile')}}: {{isset($log->pickupman)? @$log->pickupman->user->mobile:''}}</span><br>
                                                <span>{{__('levels.note')}}: {{@$log->note}}</span><br/>
                                                <div>
                                                    <strong>{!! @dateFormat($log->created_at) !!}</strong><br>
                                                    <small>{!! @date('h:i a', strtotime($log->created_at)) !!}</small>
                                                </div>
                                            </div>
                                        </div>
                                    @break
                                    @case(\App\Enums\ParcelStatus::RECEIVED_BY_PICKUP_MAN)
                                        <div class="cd-timeline__block js-cd-block">
                                            <div class="active cd-timeline__content js-cd-content">
                                                <strong>{{__('parcelLogs.'.@$log->parcel_status)}}</strong><br>
                                                <span>{{__('levels.note')}}: {{@$log->note}}</span><br/>
                                                <div>
                                                    <strong>{!! @dateFormat($log->created_at) !!}</strong><br>
                                                    <small>{!! @date('h:i a', strtotime($log->created_at)) !!}</small>
                                                </div>
                                            </div>
                                        </div>
                                    @break
                                    @case(\App\Enums\ParcelStatus::RECEIVED_WAREHOUSE)
                                        <div class="cd-timeline__block js-cd-block">
                                            <div class="active cd-timeline__content js-cd-content">
                                                <strong>{{__('parcelLogs.'.@$log->parcel_status)}}</strong><br>
                                                <span>{{__('parcelLogs.hub_name')}}: {{@$log->hub->name}}</span><br>
                                                <span>{{__('levels.mobile')}}: {{@$log->hub->phone}}</span><br/>
                                                <span>{{__('levels.note')}}: {{@$log->note}}</span><br/>
                                                <div>
                                                    <strong>{!! dateFormat($log->created_at) !!}</strong><br>
                                                    <small>{!! @date('h:i a', strtotime($log->created_at)) !!}</small>
                                                </div>
                                            </div>
                                        </div>
                                    @break
                                    @case(\App\Enums\ParcelStatus::TRANSFER_TO_HUB)
                                        <div class="cd-timeline__block js-cd-block">
                                            <div class="active cd-timeline__content js-cd-content">
                                                <strong>{{__('parcelLogs.'.@$log->parcel_status)}}</strong><br>
                                                <span>{{__('parcelLogs.hub_name')}}: {{@$log->hub->name}}</span><br>
                                                <span>{{__('parcelLogs.hub_phone')}}: {{@$log->hub->phone}}</span><br/>
                                                <span>{{__('parcelLogs.delivery_man')}}: {{ isset($log->transferDeliveryman) ? @$log->transferDeliveryman->user->name:''}}</span><br/>
                                                <span>{{__('parcelLogs.delivery_man_phone')}}: {{ isset($log->transferDeliveryman) ? @$log->transferDeliveryman->user->mobile:''}}</span><br/>
                                                <span>{{__('levels.note')}}: {{@$log->note}}</span><br/>
                                                <div>
                                                    <strong>{!! @dateFormat($log->created_at) !!}</strong><br>
                                                    <small>{!! @date('h:i a', strtotime($log->created_at)) !!}</small>
                                                </div>
                                            </div>
                                        </div>
                                    @break
                                    @case(\App\Enums\ParcelStatus::DELIVERY_MAN_ASSIGN)
                                        <div class="cd-timeline__block js-cd-block">
                                            <div class="active cd-timeline__content js-cd-content">
                                                <strong>{{__('parcelLogs.'.@$log->parcel_status)}}</strong><br>
                                                <span>{{__('parcelLogs.delivery_man')}}: {{isset($log->deliveryMan)? @$log->deliveryMan->user->name:''}}</span><br>
                                                <span>{{__('levels.phone')}}: {{isset($log->deliveryMan)? @$log->deliveryMan->user->mobile:''}}</span><br/>
                                                <span>{{__('levels.note')}}: {{@$log->note}}</span><br/>
                                                <div>
                                                    <strong>{!! @dateFormat($log->created_at) !!}</strong><br>
                                                    <small>{!! @date('h:i a', strtotime($log->created_at)) !!}</small>
                                                </div>
                                            </div>
                                        </div>
                                    @break
                                    @case(\App\Enums\ParcelStatus::DELIVERY_RE_SCHEDULE)
                                        <div class="cd-timeline__block js-cd-block">
                                            <div class="active cd-timeline__content js-cd-content">
                                                <strong>{{__('parcelLogs.'.@$log->parcel_status)}}</strong><br>
                                                <span>{{__('parcelLogs.delivery_man')}}: {{isset($log->deliveryMan)? @$log->deliveryMan->user->name:''}}</span><br>
                                                <span>{{__('levels.phone')}}: {{isset($log->deliveryMan)? @$log->deliveryMan->user->mobile:''}}</span><br/>
                                                <span>{{__('levels.note')}}: {{@$log->note}}</span><br/>
                                                <div>
                                                    <strong>{!! @dateFormat($log->created_at) !!}</strong><br>
                                                    <small>{!! @date('h:i a', strtotime($log->created_at)) !!}</small>
                                                </div>
                                            </div>
                                        </div>
                                    @break
                                    @case(\App\Enums\ParcelStatus::DELIVERED)
                                        <div class="cd-timeline__block js-cd-block">
                                            <div class="active cd-timeline__content js-cd-content">
                                                <strong>{{__('parcelLogs.'.@$log->parcel_status)}}</strong><br>
                                                <span>{{__('levels.note')}}: {{@$log->note}}</span><br/>
                                                <div>
                                                    <strong>{!! @dateFormat($log->created_at) !!}</strong><br>
                                                    <small>{!! @date('h:i a', strtotime($log->created_at)) !!}</small>
                                                </div>
                                            </div>
                                        </div>
                                    @break
                                    @case(\App\Enums\ParcelStatus::PARTIAL_DELIVERED)
                                        <div class="active cd-timeline__block js-cd-block">
                                            <div class="cd-timeline__content js-cd-content">
                                                <strong>{{__('parcelLogs.'.@$log->parcel_status)}}</strong><br>
                                                <span>{{__('levels.note')}}: {{@$log->note}}</span><br/>
                                                <div>
                                                    <strong>{!! @dateFormat($log->created_at) !!}</strong><br>
                                                    <small>{!! @date('h:i a', strtotime($log->created_at)) !!}</small>
                                                </div>
                                            </div>
                                        </div>
                                    @break
                                    @case(\App\Enums\ParcelStatus::RETURN_MERCHANT_RE_SCHEDULE)
                                        <div class="active cd-timeline__block js-cd-block">
                                            <div class="cd-timeline__content js-cd-content">
                                                <strong>{{__('parcelLogs.'.@$log->parcel_status)}}</strong><br>
                                                <span>{{__('levels.note')}}: {{@$log->note}}</span><br/>
                                                <div>
                                                    <strong>{!! @dateFormat($log->created_at) !!}</strong><br>
                                                    <small>{!! @date('h:i a', strtotime($log->created_at)) !!}</small>
                                                </div>
                                            </div>
                                        </div>
                                    @break
                                    @default
                                        <div class="cd-timeline__block js-cd-block">
                                            <div class="active cd-timeline__content js-cd-content">
                                                <strong>{{__('parcelLogs.'.@$log->parcel_status)}}</strong><br>
                                                <span>{{__('levels.note')}}: {{@$log->note}}</span><br/>
                                                <div>
                                                    <strong>{!! @dateFormat($log->created_at) !!}</strong><br>
                                                    <small>{!! @date('h:i a', strtotime($log->created_at)) !!}</small>
                                                </div>
                                            </div>
                                        </div>
                                @endswitch
                            @endforeach
                        @endif

                        <div class="cd-timeline__block js-cd-block">
                            <div class="active cd-timeline__content js-cd-content">
                                <strong>{{__('parcel.parcel_create')}}</strong><br>
                                <span>{{__('levels.name')}}: {{@$parcelhub->sender_name}}</span><br>
                                <span>{{__('levels.phone')}}: {{@$parcelhub->sender_phone}}</span><br/>
                                <div>
                                    <strong>{!! @dateFormat($parcelhub->created_at) !!}</strong><br>
                                    <small>{!! @date('h:i a', strtotime($parcelhub->created_at)) !!}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </section>
    
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">{{ __('parcel.detailed_events') }}</h5>
                </div>
                <div class="card-body">
                    @if(isset($parcelevents) && $parcelevents->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>{{ __('parcel.sl_no') }}</th>
                                        <th>{{ __('parcel.event') }}</th>
                                        <th>{{ __('parcel.description') }}</th>
                                        <th>{{ __('parcel.location') }}</th>
                                        <th>{{ __('parcel.created_at') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($parcelevents as $index => $event)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <span class="badge bg-{{ $index == 0 ? 'success' : 'primary' }}">
                                                    {{ $event->event }}
                                                </span>
                                            </td>
                                            <td>{{ $event->description }}</td>
                                            <td>{{ $event->location ?? __('parcel.na') }}</td>
                                            <td>{{ $event->created_at->format('Y-m-d H:i:s') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-center">{{ __('parcel.no_events_found') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div> -->
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{static_asset('backend')}}/css/logs.css">
<style>
    .table-borderless td {
        border: none;
        padding: 8px 0;
    }
    .badge {
        font-size: 0.875em;
    }
    .bg-success {
        background-color: #28a745 !important;
    }
    .bg-primary {
        background-color: #007bff !important;
    }
    .bg-info {
        background-color: #17a2b8 !important;
    }
    
    /* Responsive fixes for progressbar labels */
    @media (max-width: 768px) {
        .progressbar li {
            width: 18% !important;
        }
        .progressbar li label {
            font-size: 8px !important;
            bottom: -60px !important;
        }
    }
    
    @media (max-width: 576px) {
        .progressbar li {
            width: 16% !important;
        }
        .progressbar li label {
            font-size: 7px !important;
            bottom: -50px !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Any JavaScript functionality can be added here
    });
</script>
@endpush