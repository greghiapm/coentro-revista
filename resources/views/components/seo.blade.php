@props(['title' => null, 'description' => null, 'image' => null, 'type' => 'website', 'noindex' => false])
@php
    $full = $title ? $title.' | '.config('app.name') : config('app.name').', revista de comida brasileira';
    $description ??= config('coentro.description');
    $page = request()->integer('page');
    $canonical = url()->current().($page > 1 ? "?page={$page}" : '');
@endphp
<title>{{ $full }}</title>
<meta name="description" content="{{ $description }}">
@if ($noindex)<meta name="robots" content="noindex">@else<link rel="canonical" href="{{ $canonical }}">@endif
<meta property="og:site_name" content="{{ config('app.name') }}">
<meta property="og:locale" content="pt_BR">
<meta property="og:type" content="{{ $type }}">
<meta property="og:title" content="{{ $title ?? $full }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $image ?? url('/img/social/moqueca.png') }}">
<meta name="twitter:card" content="summary_large_image">
