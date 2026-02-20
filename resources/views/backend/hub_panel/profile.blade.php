@extends('backend.partials.master')
@section('title')
    {{ __('hub.profile') }}
@endsection
@section('maincontent')
<div class="container-fluid dashboard-content ">
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="page-header">
                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}" class="breadcrumb-link">{{ __('dashboard.title') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('hub.profile') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <img src="{{ Auth::user()->image ?? '/default-avatar.png' }}" class="rounded-circle mb-3" width="120" height="120" alt="Hub Image">
                    <h4>{{ Auth::user()->name }}</h4>
                    <p class="text-muted mb-1">{{ Auth::user()->email }}</p>
                    <p class="text-muted">{{ Auth::user()->phone }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">{{ __('hub.profile_details') }}</h5>
                </div>
                <div class="card-body">
                    <pre>
User ID: {{ Auth::id() }}
User Name: {{ Auth::user()->name ?? 'no name' }}
User Email: {{ Auth::user()->email ?? 'no email' }}
Hub ID: {{ Auth::user()->hub_id ?? 'no hub_id' }}
Hub Name: {{ Auth::user()->hub->company_name ?? 'no hub' }}
Hub Address: {{ Auth::user()->hub->address ?? 'no address' }}
</pre>
                    <table class="table table-borderless">
                        <tr>
                            <th>{{ __('hub.company_name') }}</th>
                            <td>{{ Auth::user()->hub->company_name ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('hub.owner_name') }}</th>
                            <td>{{ Auth::user()->hub->owner_name ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('hub.phone') }}</th>
                            <td>{{ Auth::user()->hub->phone ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('hub.email') }}</th>
                            <td>{{ Auth::user()->hub->email ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('hub.address') }}</th>
                            <td>{{ Auth::user()->hub->address ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('hub.status') }}</th>
                            <td>{{ Auth::user()->hub->getMyStatusAttribute() ?? '' }}</td>
                        </tr>
                    </table>
                    <a href="{{ route('hub-panel.profile.edit') }}" class="btn btn-primary">{{ __('hub.edit_profile') }}</a>
                    <a href="{{ route('hub-panel.profile.change_password') }}" class="btn btn-secondary">{{ __('hub.change_password') }}</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 