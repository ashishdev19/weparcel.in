@extends('backend.partials.master')
@section('title')
    {{ __('parcel.parcel_details') }}
@endsection
@section('maincontent')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="card-title">{{ __('parcel.parcel_details') }} - {{ $parcel->tracking_id }}</h4>
                            </div>
                            <div class="col-md-6 text-end">
                                <a href="{{ route('hub-panel.parcel.index') }}" class="btn btn-secondary">{{ __('parcel.back_to_list') }}</a>
                                <a href="{{ route('hub-panel.parcel.logs', $parcel->id) }}" class="btn btn-warning">
                                    <i class="fa fa-history"></i> {{ __('parcel.view_logs') }}
                                </a>
                                @if($parcel->status == \App\Enums\ParcelStatus::PENDING)
                                    <a href="{{ route('hub-panel.parcel.edit', $parcel->id) }}" class="btn btn-primary">
                                        <i class="fa fa-edit"></i> {{ __('parcel.edit') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Parcel Information -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title">{{ __('parcel.parcel_information') }}</h5>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td><strong>{{ __('parcel.tracking_id') }}:</strong></td>
                                                <td>{{ $parcel->tracking_id }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.status') }}:</strong></td>
                                                <td>
                                                    <span class="badge bg-{{ $parcel->status_color }}">
                                                        {{ __('parcel.status_' . $parcel->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.merchant') }}:</strong></td>
                                                <td>{{ $parcel->merchant->business_name ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.merchant_shop') }}:</strong></td>
                                                <td>{{ $parcel->merchantShop->shop_name ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.invoice_no') }}:</strong></td>
                                                <td>{{ $parcel->invoice_no ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.packaging') }}:</strong></td>
                                                <td>
                                                    @php
                                                        $packagingLabels = [
                                                            'poly' => 'Poly (10.0)',
                                                            'bubble_poly' => 'Bubble Poly (20.0)',
                                                            'box' => 'Box (30.0)',
                                                            'box_poly' => 'Box Poly (40.0)'
                                                        ];
                                                    @endphp
                                                    {{ $packagingLabels[$parcel->packaging_id] ?? 'N/A' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.category') }}:</strong></td>
                                                <td>{{ $parcel->category_id == 'kg' ? 'KG' : 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.weight') }}:</strong></td>
                                                <td>{{ $parcel->weight }} kg</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.delivery_type') }}:</strong></td>
                                                {{-- <td>{{ $parcel->deliveryType->name ?? 'N/A' }}</td> --}}
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Customer Information -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title">{{ __('parcel.customer_information') }}</h5>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td><strong>{{ __('parcel.customer_name') }}:</strong></td>
                                                <td>{{ $parcel->customer_name }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.customer_phone') }}:</strong></td>
                                                <td>{{ $parcel->customer_phone }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.customer_address') }}:</strong></td>
                                                <td>{{ $parcel->customer_address }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.pickup_address') }}:</strong></td>
                                                <td>{{ $parcel->pickup_address }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.pickup_phone') }}:</strong></td>
                                                <td>{{ $parcel->pickup_phone }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.pickup_time') }}:</strong></td>
                                                <td>{{ $parcel->pickup_date ? $parcel->pickup_date->format('Y-m-d') : 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.delivery_time') }}:</strong></td>
                                                <td>{{ $parcel->delivery_date ? $parcel->delivery_date->format('Y-m-d') : 'N/A' }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <!-- Financial Information -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title">{{ __('parcel.financial_information') }}</h5>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td><strong>{{ __('parcel.cash_collection') }}:</strong></td>
                                                <td>{{ $parcel->cash_collection ?? '0' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.selling_price') }}:</strong></td>
                                                <td>{{ $parcel->selling_price ?? '0' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.delivery_charge') }}:</strong></td>
                                                <td>{{ $parcel->delivery_charge ?? '0' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.cod_charge') }}:</strong></td>
                                                <td>{{ $parcel->cod_charge ?? '0' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.cod_amount') }}:</strong></td>
                                                <td>{{ $parcel->cod_amount ?? '0' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.liquid_fragile_amount') }}:</strong></td>
                                                <td>{{ $parcel->liquid_fragile_amount ?? '0' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.packaging_amount') }}:</strong></td>
                                                <td>{{ $parcel->packaging_amount ?? '0' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.gst') }}:</strong></td>
                                                <td>{{ $parcel->vat ?? '0' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.vat_amount') }}:</strong></td>
                                                <td>{{ $parcel->vat_amount ?? '0' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.total_delivery_amount') }}:</strong></td>
                                                <td><strong>{{ $parcel->total_delivery_amount ?? '0' }}</strong></td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.current_payable') }}:</strong></td>
                                                <td><strong>{{ $parcel->current_payable ?? '0' }}</strong></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Additional Information -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title">{{ __('parcel.additional_information') }}</h5>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td><strong>{{ __('parcel.payment_method') }}:</strong></td>
                                                <td>
                                                    @if($parcel->parcel_payment_method == 1)
                                                        <span class="badge bg-success">{{ __('parcel.prepaid') }}</span>
                                                    @elseif($parcel->parcel_payment_method == 2)
                                                        <span class="badge bg-warning">{{ __('parcel.cod') }}</span>
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.created_at') }}:</strong></td>
                                                <td>{{ $parcel->created_at->format('Y-m-d H:i:s') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.updated_at') }}:</strong></td>
                                                <td>{{ $parcel->updated_at->format('Y-m-d H:i:s') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('parcel.note') }}:</strong></td>
                                                <td>{{ $parcel->note ?? 'N/A' }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Parcel Events -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title">{{ __('parcel.parcel_events') }}</h5>
                                    </div>
                                    <div class="card-body">
                                        @if($parcelevents->count() > 0)
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>{{ __('parcel.event') }}</th>
                                                            <th>{{ __('parcel.description') }}</th>
                                                            <th>{{ __('parcel.created_at') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($parcelevents as $event)
                                                            <tr>
                                                                <td>{{ $event->event }}</td>
                                                                <td>{{ $event->description }}</td>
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
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Any JavaScript functionality can be added here
    });
</script>
@endpush 