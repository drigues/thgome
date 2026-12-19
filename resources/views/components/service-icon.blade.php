@props(['slug' => null, 'glyph' => null])

{{-- Ícone de traço fino por serviço (24×24, currentColor). Slug desconhecido: mostra o glifo guardado. --}}
@php
    $paths = [
        'zero-to-one-product-build' => '<circle cx="6" cy="12" r="3.5"/><path d="M11.5 12h6"/><path d="m15 9.5 2.5 2.5-2.5 2.5"/><path d="M21 17V7l-2 2"/>',
        'product-design' => '<path d="M12 21 6.5 11 9 4h6l2.5 7z"/><path d="M12 21v-7.5"/><circle cx="12" cy="12" r="1.5"/>',
        'design-systems' => '<path d="m8 8-4 4 4 4"/><path d="m16 8 4 4-4 4"/><path d="m13.5 6-3 12"/>',
        'ux-research' => '<circle cx="10.5" cy="10.5" r="6"/><path d="m15 15 5 5"/><path d="M8 10.5A2.5 2.5 0 0 1 10.5 8"/>',
        'ai-augmented-design' => '<path d="M11 3c.6 4.5 2.5 6.4 7 7-4.5.6-6.4 2.5-7 7-.6-4.5-2.5-6.4-7-7 4.5-.6 6.4-2.5 7-7z"/><path d="M18.5 15c.2 1.6.9 2.3 2.5 2.5-1.6.2-2.3.9-2.5 2.5-.2-1.6-.9-2.3-2.5-2.5 1.6-.2 2.3-.9 2.5-2.5z"/>',
        'technical-product-consulting' => '<circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5z"/>',
    ];
@endphp

@if(isset($paths[$slug]))
<svg {{ $attributes->merge(['class' => 'w-9 h-9']) }} data-service-icon="{{ $slug }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $paths[$slug] !!}</svg>
@elseif($glyph)
<span {{ $attributes->merge(['class' => 'text-3xl leading-none']) }} aria-hidden="true">{{ $glyph }}</span>
@endif
