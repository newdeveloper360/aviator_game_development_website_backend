@extends('errors::minimal')

@section('title', __('Service unavailable'))
@section('code', '503')
@section('message', __('We are temporarily unavailable'))
@section('description', __('The site is undergoing maintenance or is overloaded. Please try again shortly.'))
