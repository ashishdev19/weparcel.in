@extends('backend.layouts.app')
@section('title', __('parcel.parcel_logs'))
@section('maincontent')
<div class="container-fluid dashboard-content">
    <!-- pageheader -->
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="page-header">
                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('dashboard.index')}}" class="breadcrumb-link">{{ __('levels.dashboard') }}</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('hub-panel.parcel.index') }}" class="breadcrumb-link">{{ __('parcel.title') }}</a></li>
                            <li class="breadcrumb-item"><a href="#" class="breadcrumb-link active">{{ __('parcel.parcel_logs') }}</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- end pageheader -->
    <section class="mt-5 pt-5">
        <div class="row">
            <div class='col-xl-8'>
                <ul class="progressbar">
                    <li class="@if($parcel->status >= \App\Enums\ParcelStatus::PENDING  ) active @endif">
                        <i class="fas fa-hourglass-start"></i>
                        <i class="fa fa-check"></i>
                        <label>{{ __('parcel.pending') }}</label>
                    </li>
                    <li class="@if($parcel->status >= \App\Enums\ParcelStatus::PICKUP_ASSIGN || $parcel->status >= \App\Enums\ParcelStatus::PICKUP_RE_SCHEDULE ) active @endif" >
                        <i class="fas fa-truck-loading"></i>
                        <i class="fa fa-check"></i>
                        <label>{{ __('parcel.in_progress') }}</label>
                    </li>
                    <li class="@if($parcel->status >= \App\Enums\ParcelStatus::RECEIVED_WAREHOUSE  ) active @endif"  >
                         <i class="fas fa-warehouse"></i>
                        <i class="fa fa-check"></i>
                        <label>{{ __('parcel.warehouse') }}</label>
                    </li>
                    <li  class="@if($parcel->status >= \App\Enums\ParcelStatus::DELIVERY_MAN_ASSIGN || $parcel->status >= \App\Enums\ParcelStatus::DELIVERY_RE_SCHEDULE ) active @endif" >
                        <i class="fa fa-truck"></i>
                        <i class="fa fa-check"></i>
                        <label>{{ __('parcel.deliveryman_assigned') }}</label>
                    </li>
                    <li class="@if($parcel->status >= \App\Enums\ParcelStatus::DELIVERED || $parcel->status >= \App\Enums\ParcelStatus::PARTIAL_DELIVERED ) active @endif" >
                        @if($parcel->status >= \App\Enums\ParcelStatus::RETURN_TO_COURIER && $parcel->status != \App\Enums\ParcelStatus::PARTIAL_DELIVERED )
                        <i class="fas fa-undo-alt"></i>
                        @else
                        <i class="fas fa-handshake"></i>
                        @endif
                        <i class="fa fa-check"></i>
                        @if($parcel->status >= \App\Enums\ParcelStatus::RETURN_TO_COURIER )
                        <label>{{ __('parcel.return_courier') }}</label>
                        @else
                        <label>{{ __('parcel.delivered') }}</label>
                        @endif
                    </li>
                </ul>
            </div>
            <div class="col-xl-4 ">
                <section class="cd-timeline js-cd-timeline">
                    <div class="cd-timeline__container">
                        @foreach ($parcelevents as $event)
                            <div class="cd-timeline__block js-cd-block">
                                <div class="active cd-timeline__content js-cd-content">
                                    <strong>{{ $event->event }}</strong><br>
                                    <span>{{ __('parcel.description') }}: {{ $event->description }}</span><br>
                                    @if($event->location)
                                        <span>{{ __('parcel.location') }}: {{ $event->location }}</span><br>
                                    @endif
                                    <div>
                                        <strong>{{ $event->created_at->format('Y-m-d') }}</strong><br>
                                        <small>{{ $event->created_at->format('h:i a') }}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        @if($parcelevents->isEmpty())
                            <div class="cd-timeline__block js-cd-block">
                                <div class="cd-timeline__content js-cd-content text-center">
                                    <i class="fa fa-info-circle fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">{{ __('parcel.no_events_found') }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </section>
            </div>
        </div>
    </section>
    <!-- end timeline  -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">{{ __('parcel.detailed_events') }}</h5>
                </div>
                <div class="card-body">
                    @if($parcelevents->count() > 0)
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
    </div>
</div>
@endsection
@push('styles')
<link rel="stylesheet" href="{{static_asset('backend')}}/css/logs.css">
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Any JavaScript functionality can be added here
    });
</script>
@endpush 