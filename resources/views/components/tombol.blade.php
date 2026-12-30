@props(['href' => '#', 'jenis' => 'primary'])

@php
$gaya = [
    'primary' => 'bg-primary text-white hover:bg-primary-hover',
    'accent' => 'bg-accent text-white hover:bg-accent-hover',
    'outline' => 'border border-slate-300 hover:bg-surface',
][$jenis];
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => "inline-block rounded-md px-5 py-2.5 text-sm font-semibold transition-colors $gaya"]) }}>
    {{ $slot }}
</a>