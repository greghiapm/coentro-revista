{{-- Campo de formulário com rótulo, ajuda e erro. Com "rows", vira área de texto. --}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'help' => null, 'rows' => null, 'bag' => 'default'])
@php
    $key = str_replace(['[', ']'], ['.', ''], $name);
    $id = 'c-'.$bag.'-'.str_replace('.', '-', $key);
    $error = $errors->getBag($bag)->first($key);
    $current = $type === 'password' ? '' : ($errors->getBag($bag)->any() ? old($key, $value) : $value);
    $described = trim(($help ? "{$id}-ajuda " : '').($error ? "{$id}-erro" : ''));
@endphp
<div>
    <label for="{{ $id }}" class="rotulo">{{ $label }}</label>
    @if ($rows)
        <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" @if ($error) aria-invalid="true" @endif @if ($described) aria-describedby="{{ $described }}" @endif {{ $attributes->class(['campo', '!border-beterraba' => $error]) }}>{{ $current }}</textarea>
    @else
        <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ $current }}" @if ($error) aria-invalid="true" @endif @if ($described) aria-describedby="{{ $described }}" @endif {{ $attributes->class(['campo', '!border-beterraba' => $error]) }}>
    @endif
    @if ($help)<p id="{{ $id }}-ajuda" class="ajuda">{{ $help }}</p>@endif
    @if ($error)<p id="{{ $id }}-erro" class="mt-1.5 font-semibold text-beterraba">{{ $error }}</p>@endif
</div>
