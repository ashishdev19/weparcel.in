@extends('backend.partials.master')
@section('title')
    {{ __('deliveryman.title') }} - {{ __('levels.pending_approval') }}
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
                            <li class="breadcrumb-item active" aria-current="page">{{ __('deliveryman.title') }} - {{ __('levels.pending_approval') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h3>{{ __('deliveryman.pending_approval_list') }}</h3>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('levels.name') }}</th>
                                    <th>{{ __('levels.email') }}</th>
                                    <th>{{ __('levels.hub') }}</th>
                                    <th>{{ __('levels.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingDeliveryMans as $i => $deliveryman)
                                    <tr>
                                        <td>{{ $i+1 }}</td>
                                        <td>{{ $deliveryman->user->name ?? '' }}</td>
                                        <td>{{ $deliveryman->user->email ?? '' }}</td>
                                        <td>{{ $deliveryman->user->hub->company_name ?? $deliveryman->hub->company_name ?? 'N/A' }}</td>
                                        <td>
                                            <form action="{{ route('admin.deliveryman.approve', $deliveryman->id) }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-success btn-sm">{{ __('levels.approve') }}</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">{{ __('deliveryman.no_pending') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 