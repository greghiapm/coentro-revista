@props(['title'])
@php
    $user = auth()->user();
    $links = [['Início', route('painel'), 'painel'], ['Matérias', route('painel.posts.index'), 'painel/materias*']];
    if ($user->canReview()) {
        $links[] = ['Comentários', route('painel.comments.index'), 'painel/comentarios*'];
        $links[] = ['Categorias', route('painel.categories.index'), 'painel/categorias*'];
    }
    if ($user->isAdmin()) {
        $links[] = ['Inscritos', route('painel.subscribers.index'), 'painel/inscritos*'];
        $links[] = ['Equipe', route('painel.users.index'), 'painel/equipe*'];
    }
    $links[] = ['Meu perfil', route('painel.profile.edit'), 'painel/perfil*'];
@endphp
<x-base>
    <x-slot:seo><x-seo :title="$title.' no painel'" noindex /></x-slot:seo>
    <div class="min-h-screen lg:grid lg:grid-cols-[15rem_1fr]">
        <header class="fundo-escuro bg-coentro text-white lg:sticky lg:top-0 lg:flex lg:h-screen lg:flex-col lg:py-6">
            <div class="flex items-center justify-between px-4 py-3 lg:px-6">
                <a href="{{ route('home') }}" class="text-3xl" aria-label="Coentro, ver o site"><x-marca /></a>
                <a href="{{ route('home') }}" class="font-semibold underline underline-offset-4 lg:hidden">Ver o site</a>
            </div>
            <nav aria-label="Painel" class="flex gap-1 overflow-x-auto px-3 pb-3 lg:mt-6 lg:flex-col lg:overflow-visible">
                @foreach ($links as [$label, $url, $match])
                    <a href="{{ $url }}" @if (request()->is($match)) aria-current="page" @endif class="whitespace-nowrap rounded-full px-4 py-2.5 font-semibold hover:bg-coentro-escuro aria-[current=page]:bg-white aria-[current=page]:text-coentro">{{ $label }}</a>
                @endforeach
            </nav>
            <div class="hidden px-6 lg:mt-auto lg:block">
                <a href="{{ route('home') }}" class="font-semibold underline underline-offset-4">Ver o site</a>
            </div>
        </header>
        <div class="min-w-0">
            <div class="flex items-center justify-end gap-3 border-b-2 border-louca px-4 py-3 sm:px-8">
                <x-avatar :user="$user" class="h-10 w-10" />
                <span class="mr-auto leading-tight sm:mr-0"><span class="font-semibold">{{ $user->name }}</span><br><span class="text-sm text-tinta/75">{{ $user->role->label() }}</span></span>
                <form action="{{ route('logout') }}" method="post">@csrf<button class="min-h-11 px-2 font-semibold underline underline-offset-4">Sair</button></form>
            </div>
            @if (config('coentro.demo'))
                <p class="bg-louca px-4 py-2 sm:px-8">Demonstração aberta: mexa à vontade, o conteúdo volta ao original a cada hora.</p>
            @endif
            <main id="conteudo" class="max-w-6xl px-4 py-8 sm:px-8">
                <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
                    <h1 class="font-cartaz text-4xl text-coentro">{{ $title }}</h1>
                    {{ $actions ?? '' }}
                </div>
                <x-avisos />
                {{ $slot }}
            </main>
        </div>
    </div>
</x-base>
