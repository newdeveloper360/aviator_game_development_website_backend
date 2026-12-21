@extends('errors::minimal')

@section('title', __('Page expired'))
@section('code', '419')
@section('message', __('This page has expired'))
@section('description', __('Your session timed out for security. Refresh the page and try submitting the form again.'))
