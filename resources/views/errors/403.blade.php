@extends('errors::minimal')

@section('title', __('Forbidden'))
@section('code', '403')
@section('message', __($exception->getMessage() ?: 'Access denied'))
@section('description', __('You do not have permission to view this page.'))
