@props(['lines'])
@php
    $charIndex = 0;
@endphp
{{-- As letras já vêm separadas do servidor: a entrada é só CSS e arranca no primeiro paint, sem esperar pelo JS.
    Em mobile há uma palavra por linha, para a altura não mudar quando a fonte Syne chega. --}}
<h1 {{ $attributes->class('page-title') }}>
    <span class="sr-only">{{ implode(' ', $lines) }}</span>
    @foreach($lines as $line)
    <span class="block" aria-hidden="true">
        @foreach(preg_split('/\s+/u', trim($line), -1, PREG_SPLIT_NO_EMPTY) as $word)
        <span class="block sm:inline-block whitespace-nowrap">@foreach(mb_str_split($word) as $char)<span class="char hero-char" style="--char-index:{{ $charIndex++ }}">{{ $char }}</span>@endforeach</span>
        @endforeach
    </span>
    @endforeach
</h1>
