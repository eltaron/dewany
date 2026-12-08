@props(['light' => false, 'compact' => false])

@php
    $title = config('app.name', 'ديواني');
    $sub = 'محافظة كفر الشيخ · المنظومة الإدارية الموحدة';
@endphp

<a href="{{ url('/') }}" {{ $attributes->merge(['class' => 'kfs-brand' . ($light ? ' kfs-brand--light' : '')]) }} aria-label="{{ $title }}">
    <img src="{{ asset('brand/kfs-governorate.png') }}" alt="شعار محافظة كفر الشيخ" width="52" height="52" class="kfs-brand__logo">
    @unless ($compact)
        <span class="kfs-brand__text">
            <span class="kfs-brand__title" style="font-size:21px;font-weight:900;">{{ $title }}</span>
            <span class="kfs-brand__sub">{{ $sub }}</span>
        </span>
    @endunless
</a>
