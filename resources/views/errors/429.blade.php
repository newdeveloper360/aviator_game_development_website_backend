@extends('errors::minimal')

@section('title', __('Too many requests'))
@section('code', '429')
@section('message', __('Slow down for a moment'))
@section('description', __('Too many requests were sent from this browser. Please wait a short time and try again.'))
