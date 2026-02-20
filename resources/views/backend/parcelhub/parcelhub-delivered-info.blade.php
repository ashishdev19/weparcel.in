@extends('backend.partials.master')
@section('title')
    {{ __('parcelhub.title') }}    {{ __('parcel.view_proof_of_delivery') }}
@endsection
@section('maincontent')
<!-- wrapper  -->
<div class="container-fluid  dashboard-content">
    <!-- pageheader -->
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="page-header">
                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('dashboard.index')}}" class="breadcrumb-link">{{ __('levels.dashboard') }}</a></li>
                            <li class="breadcrumb-item"><a href="{{route('parcelhub.index')}}" class="breadcrumb-link">{{ __('parcelhub.title') }}</a></li>
                            <li class="breadcrumb-item"><a href="" class="breadcrumb-link active">{{__('View Proof of Delivery')}}</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <section class="mt-5 pt-5">
        <div class="row">
            <div class="col-xl-8 ">
                <section class="cd-timeline js-cd-timeline">
                    <div class="cd-timeline__container">
                        @foreach ($parcelevents as $log)
                            @switch($log->parcel_status)
                                @case(\App\Enums\ParcelStatus::DELIVERED)
                                    <div class="cd-timeline__block js-cd-block">
                                        <!-- cd-timeline__img -->
                                        <div class="active cd-timeline__content js-cd-content">
                                            <strong>{{__('parcelLogs.'.@$log->parcel_status)}}</strong><br>
                                            <span>{{__('levels.note')}}: {{@$log->note}}</span><br/>
                                            <div >
                                                <strong>{!! @dateFormat($log->created_at) !!}</strong><br>
                                                <small>{!! @date('h:i a', strtotime($log->created_at)) !!}</small>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-md-6">
                                                    <strong class="mb-2">Delivered Photo</strong>
                                                    @if(@$log->delivered_image)
                                                        <img src="{{ static_asset(@$log->delivered_image) }}" style="width: 100%;height: 300px;" alt="delivered_image" class="img-responsive mt-2" >
                                                    @else
                                                        <div class="text-center p-4 bg-light">
                                                            <i class="fa fa-image fa-2x text-muted"></i>
                                                            <p class="text-muted mt-2">No delivery photo available</p>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="col-md-6">
                                                    <strong class="mb-2">Signature</strong>
                                                    @if(@$log->signature_image)
                                                        <img src="{{static_asset(@$log->signature_image)}}" style="width: 100%;height: 150px;"  alt="signature_image" class="img-responsive mt-2" >
                                                    @else
                                                        <div class="text-center p-4 bg-light">
                                                            <i class="fa fa-signature fa-2x text-muted"></i>
                                                            <p class="text-muted mt-2">No signature available</p>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            
                                            @if(@$log->delivered_by)
                                                <div class="mt-3">
                                                    <strong>Delivered By:</strong> {{ @$log->delivered_by }}
                                                </div>
                                            @endif
                                        </div>
                                        <!-- cd-timeline__content -->
                                    </div>
                                @break
                                @case(\App\Enums\ParcelStatus::PARTIAL_DELIVERED)
                                    <div class="active cd-timeline__block js-cd-block">
                                        <!-- cd-timeline__img -->
                                        <div class="cd-timeline__content js-cd-content">
                                            <strong>{{__('parcelLogs.'.@$log->parcel_status)}}</strong><br>
                                            <span>{{__('levels.note')}}: {{@$log->note}}</span><br/>
                                            <div >
                                                <strong>{!! @dateFormat($log->created_at) !!}</strong><br>
                                                <small>{!! @date('h:i a', strtotime($log->created_at)) !!}</small>
                                            </div>
                                            
                                            @if(@$log->collected_amount)
                                                <div class="mt-2">
                                                    <strong>Collected Amount:</strong> {{settings()->currency}}{{ @$log->collected_amount }}
                                                </div>
                                            @endif
                                        </div>
                                        <!-- cd-timeline__content -->
                                    </div>
                                @break
                                @default
                                    <div class="cd-timeline__block js-cd-block"></div>
                            @endswitch
                        @endforeach

                    </div>
                </section>
            </div>
            <div class="col-xl-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('parcelhub.parcel_info') }}</h5>
                    </div>
                    <div class="card-body">
                        @if(isset($parcelhub))
                            <div class="mb-3">
                                <strong>{{ __('levels.track_id') }}:</strong>
                                <span class="badge badge-primary">{{ $parcelhub->tracking_id }}</span>
                            </div>
                            
                            <div class="mb-3">
                                <strong>{{ __('parcelhub.sender_info') }}:</strong><br>
                                <i class="fa fa-user"></i> {{ $parcelhub->sender_name }}<br>
                                <i class="fa fa-phone"></i> {{ $parcelhub->sender_phone }}<br>
                                <i class="fa fa-map-marker-alt"></i> {{ $parcelhub->sender_address }}
                            </div>
                            
                            <div class="mb-3">
                                <strong>{{ __('parcelhub.receiver_info') }}:</strong><br>
                                <i class="fa fa-user"></i> {{ $parcelhub->receiver_name }}<br>
                                <i class="fa fa-phone"></i> {{ $parcelhub->receiver_phone }}<br>
                                <i class="fa fa-map-marker-alt"></i> {{ $parcelhub->receiver_address }}
                            </div>
                            
                            <div class="mb-3">
                                <strong>{{ __('parcelhub.status') }}:</strong>
                                <span class="badge badge-success">{{ $parcelhub->status_name }}</span>
                            </div>
                            
                            <div class="mb-3">
                                <strong>{{ __('parcelhub.payment_method') }}:</strong>
                                <span class="badge badge-{{ $parcelhub->parcel_payment_method == 'cod' ? 'warning' : 'success' }}">
                                    {{ $parcelhub->payment_method_name }}
                                </span>
                            </div>
                            
                            @if($parcelhub->parcel_payment_method == 'cod')
                                <div class="mb-3">
                                    <strong>{{ __('levels.cash_collection') }}:</strong>
                                    {{settings()->currency}}{{ $parcelhub->cash_collection }}
                                </div>
                            @endif
                            
                            <div class="mb-3">
                                <strong>{{ __('levels.delivery_charge') }}:</strong>
                                {{settings()->currency}}{{ $parcelhub->delivery_charge }}
                            </div>
                            
                            <div class="mb-3">
                                <strong>{{ __('levels.weight') }}:</strong>
                                {{ $parcelhub->weight }} kg
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end timeline  -->
</div>
<!-- end wrapper  -->
@endsection()
<!-- css  -->
@push('styles')
    <link rel="stylesheet" href="{{static_asset('backend')}}/css/logs.css">
@endpush
