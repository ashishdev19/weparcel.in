@extends('backend.partials.master')
@section('title')
    {{ __('parcelhub.title') }}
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
                            <li class="breadcrumb-item"><a href="{{route('dashboard.index')}}" class="breadcrumb-link">{{ __('levels.dashboard') }}</a></li>
                            <li class="breadcrumb-item"><a href="{{route('parcelhub.index') }}" class="breadcrumb-link">{{ __('parcelhub.title') }}</a></li>
                            <li class="breadcrumb-item"><a href="" class="breadcrumb-link active">Print</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="card" >
        <div class="card-body" >
            <div class="invoice" id="printablediv">
                <div class="row mt-3">
                    <div class="col-sm-6">
                        <h3>
                            {{ __('invoice.invoice') }} # <small>{{ $parcelhub->invoice_no }}</small>
                        </h3>
                    </div>
                    <div class="col-sm-6">
                        <h5 class="float-sm-right">Date: {{ dateFormat($parcelhub->created_at)}}</h5>
                    </div>
                </div>
                <hr>
                <div class="row invoice-info">
                    <div class="col-sm-4 invoice-col" style="float:left;">
                        From  <address class="font-weight-light">
                            <strong>{{ $parcelhub->sender_name }}</strong><br>
                            Phone: {{ $parcelhub->sender_phone }} <br>
                            Address: {{ $parcelhub->sender_address }}<br>
                            City: {{ $parcelhub->sender_city }}, {{ $parcelhub->sender_pincode }}
                        </address>
                    </div>
                    <div class="col-sm-4 invoice-col" style="float:left;">
                        To
                        <address class="font-weight-light">
                            <strong>{{ $parcelhub->receiver_name}}</strong><br>
                            Phone: {{ $parcelhub->receiver_phone }}<br>
                            Address: {{ $parcelhub->receiver_address }}<br>
                            City: {{ $parcelhub->receiver_city }}, {{ $parcelhub->receiver_pincode }}
                        </address>
                    </div>

                    <div class="col-sm-4 font-weight-light" style="float:right;">
                        <b>Track ID:</b> {{ $parcelhub->tracking_id }}<br>
                        <b>Payment Method:</b> {{ $parcelhub->payment_method_name }}<br>
                        <b>Priority:</b> {{ $parcelhub->priority_name }}<br>
                        <b>Status:</b> {{ $parcelhub->status_name }}
                    </div>
                </div>

                <div class="row" style="margin-top: 20px">
                    <div class="col-sm-12 table-responsive">
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Category</th>
                                <th>Weight</th>
                                <th>Dimensions</th>
                                <th>Total</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td data-label="#">1</td>
                                <td data-label="Category">{{ $parcelhub->category->title ?? 'N/A' }}</td>
                                <td data-label="Weight">{{ $parcelhub->weight }} kg</td>
                                <td data-label="Dimensions">{{ $parcelhub->length }} x {{ $parcelhub->breadth }} x {{ $parcelhub->height }} cm</td>
                                <td data-label="Total">{{ settings()->currency }}{{ $parcelhub->delivery_charge }}</td>
                            </tr>
                            </tbody>
                            <tfoot>
                            <tr>
                                <td colspan="4"><span class="pull-right"><b>Delivery Charge</b></span></td>
                                <td><b>{{ settings()->currency }}{{ $parcelhub->delivery_charge }}</b></td>
                            </tr>
                            @if($parcelhub->parcel_payment_method == 'cod')
                            <tr>
                                <td colspan="4"><span class="pull-right"><b>Cash Collection</b></span></td>
                                <td><b>{{ settings()->currency }}{{ $parcelhub->cash_collection }}</b></td>
                            </tr>
                            @endif
                            </tfoot>
                        </table>
                    </div>
                </div>
                <hr>
            </div>
            <div class="row no-print">
                <div class="col-sm-12">
                    <button class="btn btn-primary" onclick="window.print()">
                        <i class="fa fa-print"></i> Print
                    </button>
                    <a href="{{ route('parcelhub.index') }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    @media print {
        .no-print {
            display: none !important;
        }
        .card {
            border: none !important;
        }
        .card-body {
            padding: 0 !important;
        }
    }
</style>
@endpush 