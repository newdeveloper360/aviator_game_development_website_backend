@extends('errors::minimal')

@section('title', __('Something went wrong'))
@section('code', '500')
@section('message', __('We hit a snag on our side'))
@section('description', __('Please try again in a few minutes.'))
