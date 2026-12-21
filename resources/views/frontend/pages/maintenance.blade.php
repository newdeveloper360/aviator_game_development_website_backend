@extends('errors.minimal')

@section('title', __('Maintenance'))
@section('status-label', __('Under maintenance'))
@section('message', __('We will be back soon'))
@section('description', $message)

@section('actions')
    <button type="button" class="status-button status-button-primary" onclick="location.reload()">{{ __('Try again') }}</button>
@endsection
