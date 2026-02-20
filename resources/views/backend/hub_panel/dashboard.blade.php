@extends('backend.partials.master')
@section('title')
    Hub Panel Dashboard
@endsection
@section('maincontent')
@include('backend.hub_panel.partials.navber')
{{-- @include('backend.hub_panel.partials.sidebar') --}}
<div class="container-fluid dashboard-content ">
    <!-- pageheader  -->
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="page-header">
                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="breadcrumb-link">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Hub Panel Dashboard</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- end pageheader  -->
    <div class="ecommerce-widget merchant-dashboard-filter">
        <div class="row p-0 mb-3">
            <div class="col-12 col-md-6">
                <p class="h3 d-inline">Hub Panel Dashboard</p>
            </div>
            <div class="col-12 col-md-6 text-right pt-2 pt-sm-0">
                <form action="#" method="GET" class="d-flex justify-content-end">
                    <input type="text" autocomplete="off" id="date" name="date" class="input py-1 w200 date_range_picker w-50 form-control group-input " placeholder="Enter date">
                    <button type="submit" class="btn btn-sm btn-primary group-btn" style="margin-left: -5px!important"><i class="fa fa-search"></i> Filter</button>
                </form>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row merchant-panel header-summery">
            <div class="col-sm-6 col-lg-6 col-xl-4">
                <div class="card border-3 border-top border-top-primary">
                    <div class="card-body">
                        <div class="d-flex ">
                            <label class="icon p-10px"><i class="fa fa-box-open text-primary"></i></label>
                            <div class="pl-2 w-100">
                                <h5 class="m-0 text-primary">Total Parcel</h5>
                                <h1 class="mb-1 m-0 text-primary">{{ $totalParcel }}</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-6 col-xl-4">
                <div class="card border-3 border-top border-top-primary">
                    <div class="card-body">
                        <div class="d-flex">
                            <label class="icon p-10px"><i class="fa fa-users text-primary"></i></label>
                            <div class="pl-2 w-100">
                                <h5 class="m-0 text-primary">Total DeliveryMan</h5>
                                <h1 class="mb-1 m-0 text-primary">{{ $totalDeliveryMan }}</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-6 col-xl-4">
                <div class="card border-3 border-top border-top-primary">
                    <div class="card-body">
                        <div class="d-flex">
                            <label class="icon p-10px"><i class="fa fa-shipping-fast text-primary"></i></label>
                            <div class="pl-2 w-100">
                                <h5 class="m-0 text-primary">Total Delivered</h5>
                                <h1 class="mb-1 m-0 text-primary">{{ $totalDelivered }}</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- New Card: Total Pickup -->
            <div class="col-sm-6 col-lg-6 col-xl-4">
                <div class="card border-3 border-top border-top-primary">
                    <div class="card-body">
                        <div class="d-flex">
                            <label class="icon p-10px"><i class="fa fa-truck-loading text-primary"></i></label>
                            <div class="pl-2 w-100">
                                <h5 class="m-0 text-primary">Total Pickup</h5>
                                <h1 class="mb-1 m-0 text-primary">{{ $totalPickup }}</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- New Card: Total Received -->
            <div class="col-sm-6 col-lg-6 col-xl-4">
                <div class="card border-3 border-top border-top-primary">
                    <div class="card-body">
                        <div class="d-flex">
                            <label class="icon p-10px"><i class="fa fa-inbox text-primary"></i></label>
                            <div class="pl-2 w-100">
                                <h5 class="m-0 text-primary">Total Received</h5>
                                <h1 class="mb-1 m-0 text-primary">{{ $totalReceived }}</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-6 col-xl-4">
                <div class="card border-3 border-top border-top-primary">
                    <div class="card-body">
                        <div class="d-flex">
                            <label class="icon p-10px"><i class="fa fa-dna text-primary"></i></label>
                            <div class="pl-2 w-100">
                                <h5 class="m-0 text-primary">Total Return</h5>
                                <h1 class="mb-1 m-0 text-primary">{{ $totalReturn }}</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
