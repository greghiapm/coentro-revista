@props(['dish', 'alt' => '', 'eager' => false])
<img src="/img/pratos/{{ $dish }}.svg" alt="{{ $alt }}" width="600" height="600" @if (! $eager) loading="lazy" @endif {{ $attributes->class('aspect-square') }}>
