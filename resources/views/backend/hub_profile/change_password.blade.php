@extends('backend.partials.master')
@section('title')
    {{ __('hub.change_password') }}
@endsection
@section('maincontent')
<div class="container-fluid dashboard-content ">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">{{ __('hub.change_password') }}</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('hub-panel.profile.change_password.update') }}">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="current_password">{{ __('hub.current_password') }}</label>
                            <input id="current_password" type="password" class="form-control @error('current_password') is-invalid @enderror" name="current_password" required autocomplete="current-password">
                            @error('current_password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="password">{{ __('hub.new_password') }}</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="password-confirm">{{ __('hub.confirm_password') }}</label>
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                        </div>
                        <button type="submit" class="btn btn-primary">{{ __('hub.update_password') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 