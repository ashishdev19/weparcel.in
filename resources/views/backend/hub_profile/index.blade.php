@extends('backend.partials.master')
@section('title')
    {{ __('hub.profile') }}
@endsection
@section('maincontent')
@include('backend.hub_profile.profile')
@endsection 