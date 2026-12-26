@props(['seo' => null, 'newsletter' => true])
@php($links = [['Receitas', route('posts.index', 'receitas'), 'receitas*'], ['Restaurantes', route('posts.index', 'restaurantes'), 'restaurantes*'], ['Reportagens', route('posts.index', 'reportagens'), 'reportagens*'], ['Autores', route('authors.index'), 'autores*']])
<x-base>
    <x-slot:seo>{{ $seo ?? '' }}@if (! $seo)<x-seo />@endif</x-slot:seo>

    <header class="fundo-escuro nao-imprimir relative z-20 bg-coentro text-white" x-data="{ open: false }" @keydown.escape="open = false">
        <div class="mx-auto flex max-w-7xl items-center gap-6 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" aria-label="Coentro, página inicial" class="text-3xl sm:text-4xl"><x-marca /></a>
            <nav aria-label="Principal" class="ml-auto hidden items-center gap-1 lg:flex">
                @foreach ($links as [$label, $url, $match])
                    <a href="{{ $url }}" @if (request()->is($match)) aria-current="page" @endif
                       class="rounded-full px-4 py-2 font-semibold hover:bg-coentro-escuro aria-[current=page]:bg-white aria-[current=page]:text-coentro">{{ $label }}</a>
                @endforeach
            </nav>
            <form action="{{ route('search') }}" role="search" class="hidden w-60 lg:block">
                <label for="busca-topo" class="sr-only">Buscar na revista</label>
                <input id="busca-topo" type="search" name="q" value="{{ request()->routeIs('search') ? request('q') : '' }}" placeholder="Buscar: milho, pudim…" class="w-full rounded-full border-0 bg-white px-4 py-2 text-tinta placeholder:text-tinta/60 focus:ring-4 focus:ring-milho">
            </form>
            <button type="button" @click="open = ! open" :aria-expanded="open" aria-expanded="false" aria-controls="menu" class="ml-auto min-h-11 rounded-full bg-white px-5 font-semibold text-coentro lg:hidden" x-text="open ? 'Fechar' : 'Menu'">Menu</button>
        </div>
        <div id="menu" x-show="open" x-cloak class="absolute inset-x-0 border-t border-white/20 bg-coentro px-4 pb-6 pt-2 shadow-xl lg:hidden">
            @foreach ($links as [$label, $url])
                <a href="{{ $url }}" class="block py-2.5 font-cartaz text-2xl">{{ $label }}</a>
            @endforeach
            <form action="{{ route('search') }}" role="search" class="mt-3 flex gap-2">
                <label for="busca-menu" class="sr-only">Buscar na revista</label>
                <input id="busca-menu" type="search" name="q" placeholder="Buscar: milho, pudim…" class="min-w-0 flex-1 rounded-full border-0 px-4 text-tinta focus:ring-4 focus:ring-milho">
                <button class="btn-milho">Buscar</button>
            </form>
        </div>
    </header>

    <main id="conteudo">{{ $slot }}</main>

    @if ($newsletter)
        <section id="newsletter" class="nao-imprimir bg-milho" aria-labelledby="titulo-newsletter">
            <div class="mx-auto grid max-w-7xl items-center gap-6 px-4 py-12 sm:px-6 lg:grid-cols-2 lg:px-8">
                <div>
                    <h2 id="titulo-newsletter" class="font-cartaz text-3xl text-coentro sm:text-4xl">O cardápio da semana no seu e-mail</h2>
                    <p class="mt-2 max-w-md text-lg">Uma mensagem por semana, com as receitas novas. Para sair, basta um clique.</p>
                </div>
                @if (session('newsletter'))
                    <div role="status" class="bg-white p-5 text-lg">
                        <p>{{ session('newsletter') }}</p>
                        @if (session('newsletter_url'))<p class="mt-2"><a class="link" href="{{ session('newsletter_url') }}">Confirmar minha inscrição</a></p>@endif
                    </div>
                @else
                    <form action="{{ route('newsletter.store') }}" method="post">
                        @csrf
                        <label for="nl-email" class="rotulo">Seu e-mail</label>
                        <div class="flex flex-col gap-3 sm:flex-row">
                            <input id="nl-email" type="email" name="email" required autocomplete="email" value="{{ $errors->newsletter->any() ? old('email') : '' }}" class="campo border-white sm:flex-1" @error('email', 'newsletter') aria-invalid="true" aria-describedby="nl-erro" @enderror>
                            <button class="btn-verde">Receber o cardápio</button>
                        </div>
                        <x-armadilha />
                        @error('email', 'newsletter')<p id="nl-erro" class="mt-2 font-semibold text-beterraba-escuro">{{ $message }}</p>@enderror
                    </form>
                @endif
            </div>
        </section>
    @endif

    <footer class="fundo-escuro nao-imprimir bg-coentro text-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-12 sm:px-6 md:flex-row md:items-start md:justify-between lg:px-8">
            <div class="max-w-md">
                <x-marca class="text-4xl" />
                <p class="mt-4 text-white/90">Projeto de demonstração em Laravel. A equipe e os restaurantes são fictícios, e as ilustrações foram feitas para este site.</p>
            </div>
            <nav aria-label="Rodapé" class="grid grid-cols-2 gap-x-12 gap-y-1">
                @foreach ($links as [$label, $url])<a class="py-1.5 hover:underline" href="{{ $url }}">{{ $label }}</a>@endforeach
                <a class="py-1.5 hover:underline" href="{{ route('feed') }}">Feed RSS</a>
                <a class="py-1.5 hover:underline" href="{{ route('painel') }}">{{ config('coentro.demo') ? 'Conhecer o painel' : 'Painel da equipe' }}</a>
            </nav>
        </div>
    </footer>
</x-base>
