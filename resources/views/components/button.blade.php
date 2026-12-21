@props([
    'href' => null,
    'variant' => 'brand',
])

@php
    $class = $variant === 'outline' ? 'btn btn-brand-outline' : 'btn btn-brand';
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $class]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['class' => $class]) }}>{{ $slot }}</button>
@endif
