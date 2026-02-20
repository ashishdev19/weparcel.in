@extends('backend.partials.master')
@section('title')
    {{ __('deliveryman.title') }} {{ __('levels.list') }}
@endsection
@section('maincontent')
<div class="container-fluid dashboard-content">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('dashboard.index')}}" class="breadcrumb-link">{{ __('levels.dashboard') }}</a></li>
                            <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">{{ __('deliveryman.title') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('levels.list') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="row pl-4 pr-4 pt-4">
                    <div class="col-6">
                        <p class="h3">{{ __('deliveryman.title') }}</p>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('hub-panel.deliveryman.create') }}" class="btn btn-primary btn-sm float-right" data-toggle="tooltip" data-placement="top" title="{{ __('levels.add') }}"><i class="fa fa-plus"></i> {{ __('levels.add') }}</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table" style="width:100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('levels.name') }}</th>
                                    <th>{{ __('levels.mobile') }}</th>
                                    <th>{{ __('parcel.hub') }}</th>
                                    <th>{{ __('levels.status') }}</th>
                                    <th>{{ __('levels.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($deliverymen as $i => $deliveryman)
                                    <tr>
                                        <td>{{ $i+1 }}</td>
                                        <td>
                                            @if(isset($deliveryman->user) && isset($deliveryman->user->name))
                                                {{ $deliveryman->user->name }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>
                                            @if(isset($deliveryman->user) && isset($deliveryman->user->mobile))
                                                {{ $deliveryman->user->mobile }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>
                                            {{ $deliveryman->hub->company_name ?? 'N/A' }}
                                        </td>
                                        <td>
                                            @if($deliveryman->status == \App\Enums\Status::ACTIVE)
                                                <span class="badge badge-success">{{ __('levels.active') }}</span>
                                            @else
                                                <span class="badge badge-danger">{{ __('levels.inactive') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if(hasPermission('deliveryman_update'))
                                                @if($deliveryman->status == \App\Enums\Status::ACTIVE)
                                                    <form action="{{ route('hub-panel.deliveryman.deactivate', $deliveryman->id) }}" method="POST" style="display:inline-block;">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit" class="btn btn-warning btn-sm">{{ __('levels.inactive') }}</button>
                                                    </form>
                                                @else
                                                    <form action="{{ route('hub-panel.deliveryman.activate', $deliveryman->id) }}" method="POST" style="display:inline-block;">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit" class="btn btn-success btn-sm">{{ __('levels.active') }}</button>
                                                    </form>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 