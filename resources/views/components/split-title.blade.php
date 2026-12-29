@props(['lines', 'wordPerLine' => false])
@php
    $charIndex = 0;
@endphp
{{-- As letras já vêm separadas do servidor: a entrada é só CSS e arranca no primeiro paint, sem esperar pelo JS.
    Com wordPerLine há uma palavra por linha em mobile, para a altura não mudar quando a fonte Syne chega. --}}
<h1 {{ $attributes }}>
    <span class="sr-only">{{ implode(' ', $lines) }}</span>
    @foreach($lines as $line)
    <span class="block" aria-hidden="true">
        @foreach(preg_split('/\s+/u', trim($line), -1, PREG_SPLIT_NO_EMPTY) as $word)
        <span class="{{ $wordPerLine ? 'block sm:inline-block' : 'inline-block' }} whitespace-nowrap">@foreach(mb_str_split($word) as $char)<span class="char split-char" style="--char-index:{{ $charIndex++ }}">{{ $char }}</span>@endforeach</span>
        @endforeach
    </span>
    @endforeach
</h1>
