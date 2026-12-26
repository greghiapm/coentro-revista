@props(['seo' => null])
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0B5D3B">
    {{ $seo }}
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="alternate" type="application/rss+xml" title="{{ config('app.name') }}" href="{{ route('feed') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>
    <a href="#conteudo" class="btn-milho sr-only z-50 focus:not-sr-only focus:absolute focus:left-4 focus:top-4">Ir para o conteúdo</a>
    {{ $slot }}
</body>
</html>
