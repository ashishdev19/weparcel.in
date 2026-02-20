@extends('backend.partials.master')
@section('title')
    {{ __('parcelhub.details_title') }} - {{ $parcelhub->tracking_id }}
@endsection
@section('maincontent')
    <div class="container-fluid dashboard-content">
        <!-- page header -->
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="page-header">
                    <div class="page-breadcrumb">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('hub-panel.dashboard') }}" class="breadcrumb-link">{{ __('menus.dashboard') }}</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('hub-panel.parcelhub.index') }}" class="breadcrumb-link">{{ __('parcelhub.title') }}</a></li>
                                <li class="breadcrumb-item"><a href="#" class="breadcrumb-link active">{{ __('levels.details') }}</a></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <!-- end page header -->
        
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="card-title">{{ __('parcelhub.details_title') }} - {{ $parcelhub->tracking_id }}</h4>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="{{ route('hub-panel.parcelhub.edit', $parcelhub->id) }}" class="btn btn-primary">
                                    <i class="fa fa-edit"></i> {{ __('levels.edit') }}
                                </a>
                                <a href="{{ route('hub-panel.parcelhub.print', $parcelhub->id) }}" class="btn btn-info" target="_blank">
                                    <i class="fa fa-print"></i> {{ __('levels.print') }}
                                </a>
                                <a href="{{ route('hub-panel.parcelhub.print-label', $parcelhub->id) }}" class="btn btn-secondary" target="_blank">
                                    <i class="fa fa-tag"></i> {{ __('levels.print_label') }}
                                </a>
                                <a href="{{ route('hub-panel.parcelhub.index') }}" class="btn btn-secondary">
                                    <i class="fa fa-arrow-left"></i> {{ __('levels.back') }}
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="text-primary">{{ __('parcelhub.sender_info') }}</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>{{ __('parcelhub.sender_name') }}:</strong></td>
                                        <td>{{ $parcelhub->sender_name }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('parcelhub.sender_phone') }}:</strong></td>
                                        <td>{{ $parcelhub->sender_phone }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('parcelhub.sender_pincode') }}:</strong></td>
                                        <td>{{ $parcelhub->sender_pincode }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('parcelhub.sender_city') }}:</strong></td>
                                        <td>{{ $parcelhub->sender_city }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('parcelhub.sender_address') }}:</strong></td>
                                        <td>{{ $parcelhub->sender_address }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-success">{{ __('parcelhub.receiver_info') }}</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>{{ __('parcelhub.receiver_name') }}:</strong></td>
                                        <td>{{ $parcelhub->receiver_name }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('parcelhub.receiver_phone') }}:</strong></td>
                                        <td>{{ $parcelhub->receiver_phone }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('parcelhub.receiver_pincode') }}:</strong></td>
                                        <td>{{ $parcelhub->receiver_pincode }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('parcelhub.receiver_city') }}:</strong></td>
                                        <td>{{ $parcelhub->receiver_city }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('parcelhub.receiver_address') }}:</strong></td>
                                        <td>{{ $parcelhub->receiver_address }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="text-info">{{ __('parcelhub.parcel_details') }}</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>{{ __('parcelhub.tracking_id') }}:</strong></td>
                                        <td><span class="badge badge-info">{{ $parcelhub->tracking_id }}</span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('parcelhub.invoice_no') }}:</strong></td>
                                        <td>{{ $parcelhub->invoice_no ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('parcelhub.category') }}:</strong></td>
                                        <td>{{ $parcelhub->category->title ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('parcelhub.weight') }}:</strong></td>
                                        <td>{{ $parcelhub->weight }} kg</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('parcelhub.dimensions') }}:</strong></td>
                                        <td>{{ $parcelhub->length }} × {{ $parcelhub->breadth }} × {{ $parcelhub->height }} cm</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('parcelhub.packaging') }}:</strong></td>
                                        <td>{{ $parcelhub->packaging_id ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('parcelhub.fragile_liquid') }}:</strong></td>
                                        <td>
                                            @if($parcelhub->fragile_liquid)
                                                <span class="badge badge-danger">{{ __('parcelhub.yes') }}</span>
                                            @else
                                                <span class="badge badge-secondary">{{ __('parcelhub.no') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('parcelhub.priority') }}:</strong></td>
                                        <td>
                                            <span class="badge badge-{{ $parcelhub->priority_id == 1 ? 'info' : 'danger' }}">
                                                {{ $parcelhub->priority_name }}
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-warning">{{ __('parcelhub.payment_info') }}</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>{{ __('parcelhub.payment_method') }}:</strong></td>
                                        <td>
                                            <span class="badge badge-{{ $parcelhub->parcel_payment_method == 'cod' ? 'warning' : 'success' }}">
                                                {{ $parcelhub->payment_method_name }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('parcelhub.delivery_charge') }}:</strong></td>
                                        <td>₹{{ number_format($parcelhub->delivery_charge, 2) }}</td>
                                    </tr>
                                    @if($parcelhub->parcel_payment_method == 'cod')
                                        <tr>
                                            <td><strong>{{ __('parcelhub.cash_collection') }}:</strong></td>
                                            <td>₹{{ number_format($parcelhub->cash_collection ?? 0, 2) }}</td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td><strong>{{ __('parcelhub.status') }}:</strong></td>
                                        <td>
                                            <span class="badge badge-{{ $parcelhub->status == 1 ? 'success' : 'secondary' }}">
                                                {{ $parcelhub->status_name }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('parcelhub.created_at') }}:</strong></td>
                                        <td>{{ $parcelhub->created_at->format('d M Y H:i:s') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('parcelhub.updated_at') }}:</strong></td>
                                        <td>{{ $parcelhub->updated_at->format('d M Y H:i:s') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        
                        @if($parcelhub->note)
                            <hr>
                            <div class="row">
                                <div class="col-12">
                                    <h5 class="text-muted">{{ __('parcelhub.note') }}</h5>
                                    <div class="alert alert-info">
                                        {{ $parcelhub->note }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .table-borderless td {
            border: none;
            padding: 8px 0;
        }
        .badge {
            font-size: 0.875em;
        }
    </style>
@endpush 