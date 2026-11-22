@props(['promo'])

@if($promo->media_path && $promo->isVideo())
    <video src="{{ asset('storage/' . ltrim($promo->media_path, '/')) }}" {{ $attributes }} autoplay loop muted playsinline preload="metadata"></video>
@elseif($promo->media_path)
    <img src="{{ asset('storage/' . ltrim($promo->media_path, '/')) }}" alt="{{ $promo->title }}" {{ $attributes }} loading="lazy">
@else
    <div {{ $attributes->class(['bg-[#9a521c]']) }}></div>
@endif