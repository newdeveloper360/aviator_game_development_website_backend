@extends('errors::minimal')

@section('title', __('Unauthorized'))
@section('code', '401')
@section('message', __('You need to sign in'))
@section('description', __('Your session may have expired, or this area requires authentication.'))
