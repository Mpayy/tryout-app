@props(['status'])

@php
    $color = match (strtolower($status)) {
        'aktif', 'selesai' => 'success',
        'berlangsung' => 'info',
        'menunggu' => 'warning',
        'nonaktif', 'timeout' => 'error',
        default => 'neutral'
    };
@endphp

<span {{ $attributes->merge(['class' => "badge badge-{$color} badge-sm font-semibold capitalize"]) }}>
    {{ $status }}
</span>
