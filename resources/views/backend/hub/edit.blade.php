@extends('backend.partials.master')
@section('title')
    {{ __('hub.title') }} {{ __('levels.edit') }}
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
                                        class="breadcrumb-link">{{ __('levels.dashboard') }}</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('hubs.index') }}"
                                        class="breadcrumb-link">{{ __('hub.title') }}</a></li>
                                <li class="breadcrumb-item"><a href=""
                                        class="breadcrumb-link active">{{ __('levels.edit') }}</a></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <!-- end pageheader -->
        <div class="row">
            <!-- basic form -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="card">
                    <div class="card-body">
                        <h2 class="pageheader-title">{{ __('hub.edit_hub') }}</h2>
                        <form action="{{ route('hubs.update', ['id' => $hub->id]) }}" method="POST"
                            enctype="multipart/form-data" id="basicform">
                            @csrf
                            @if (isset($hub))
                                @method('PUT')
                            @endif
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="company_name">Company Name</label> <span class="text-danger">*</span>
                                        <input id="company_name" type="text" name="company_name" placeholder="Enter Company Name" autocomplete="off" class="form-control @error('company_name') is-invalid @enderror" value="{{ $hub->company_name ?? '' }}" required>
                                        @error('company_name')
                                            <small class="text-danger mt-2">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="owner_name">Owner Name</label> <span class="text-danger">*</span>
                                        <input id="owner_name" type="text" name="owner_name" placeholder="Enter Owner Name" autocomplete="off" class="form-control @error('owner_name') is-invalid @enderror" value="{{ $hub->owner_name ?? '' }}" required>
                                        @error('owner_name')
                                            <small class="text-danger mt-2">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone">Phone</label> <span class="text-danger">*</span>
                                        <input id="phone" type="text" name="phone" placeholder="Enter 10 digit Phone" class="form-control @error('phone') is-invalid @enderror" value="{{ $hub->phone }}" required minlength="10" maxlength="10" pattern="^\d{10}$" title="Phone number must be exactly 10 digits" oninput="validatePhone(this)">
                                        <small class="form-text text-muted">Phone number must be exactly 10 digits.</small>
                                        @error('phone')
                                            <small class="text-danger mt-2">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">Email Id</label> <span class="text-danger">*</span>
                                        <input id="email" type="email" name="email" placeholder="Enter Email Id" autocomplete="off" class="form-control @error('email') is-invalid @enderror" value="{{ $hub->email ?? '' }}" required>
                                        @error('email')
                                            <small class="text-danger mt-2">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="gst_no">GST No.</label> <span class="text-danger">*</span>
                                        <input id="gst_no" type="text" name="gst_no" placeholder="Enter GST No." autocomplete="off" class="form-control @error('gst_no') is-invalid @enderror" value="{{ $hub->gst_no ?? '' }}" required>
                                        @error('gst_no')
                                            <small class="text-danger mt-2">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="photo">Photo</label>
                                        <input id="photo" type="file" name="photo" class="form-control-file @error('photo') is-invalid @enderror">
                                        @if(isset($hub->photo) && $hub->photo)
                                            <div class="mt-2">
                                                <img src="{{ asset($hub->photo) }}" alt="Photo" width="80" height="80">
                                            </div>
                                        @endif
                                        @error('photo')
                                            <small class="text-danger mt-2">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="address" class="col-form-label text-sm-right">Address</label> <span class="text-danger">*</span>
                                        <input id="autocomplete-input" type="text" name="address" class="recipe-search2 form-control" placeholder="Location Here!" required="" value="{{ $hub->address }}">
                                        @error('address')
                                            <small class="text-danger mt-2">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="status">Status</label> <span class="text-danger">*</span>
                                        <select name="status" class="form-control @error('status') is-invalid @enderror">
                                            @foreach (trans('status') as $key => $status)
                                                <option value="{{ $key }}" {{ old('status', $hub->status) == $key ? 'selected' : '' }}>{{ $status }}</option>
                                            @endforeach
                                        </select>
                                        @error('status')
                                            <small class="text-danger mt-2">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="lat" name="lat" value="{{ $hub->hub_lat }}">
                            <input type="hidden" id="long" name="long" value="{{ $hub->hub_long }}">
                            <div class="row">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-space btn-primary">{{ __('levels.save_change') }}</button>
                                    <a href="{{ route('hubs.index') }}" class="btn btn-space btn-secondary">{{ __('levels.cancel') }}</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- end basic form -->
        </div>
    </div>
    <!-- end wrapper  -->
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
    </style>
@endpush

@push('scripts')
    <script>
        var mapLat = '{{ $hub->hub_lat }}'
        var mapLong = '{{ $hub->hub_long }}'
    </script>
    <script type="text/javascript" src="{{ static_asset('backend/js/map/map-current.js') }}"></script>
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key={{ googleMapSettingKey() }}&libraries=places&callback=initMap">
    </script>
@endpush
