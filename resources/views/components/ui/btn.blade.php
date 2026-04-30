@props([
    'content',
    'href' => null
])

@php
    $classes = 'bg-green-500 hover:bg-orange-600 text-white py-2 px-4 rounded-lg text-center transition-all duration-300 active:scale-95 block font-semibold';
@endphp

@if($href && $href !== '#')
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $content }}
    </a>
@else
    <button {{ $attributes->merge(['class' => $classes]) }}>
        {{ $content }}
    </button>
@endif