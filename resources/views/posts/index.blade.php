@php($type ??= null)
<x-site>
    <x-slot:seo><x-seo :title="$heading" :description="$intro" /></x-slot:seo>
    <div class="fundo-escuro bg-coentro text-white">
        <div class="mx-auto max-w-7xl px-4 pb-12 pt-10 sm:px-6 lg:px-8">
            <h1 class="font-cartaz text-5xl text-milho sm:text-7xl">{{ $heading }}</h1>
            @if ($intro)<p class="mt-3 max-w-xl text-xl">{{ $intro }}</p>@endif
        </div>
    </div>
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        @if ($type)
            <nav aria-label="Filtros" class="mb-10 flex flex-wrap items-center gap-2">
                @if ($type === App\Enums\PostType::Recipe)
                    @foreach ([0 => 'Qualquer tempo', 30 => 'Até 30 min', 60 => 'Até 1 hora'] as $minutes => $label)
                        <a href="{{ route('posts.index', array_filter(['section' => 'receitas', 'tempo' => $minutes])) }}" @if ($time === $minutes) aria-current="true" @endif
                           class="btn border-2 border-coentro text-coentro hover:bg-louca aria-[current=true]:bg-coentro aria-[current=true]:text-white">{{ $label }}</a>
                    @endforeach
                @endif
                @foreach ($categories as $category)
                    <a href="{{ route('categories.show', $category) }}" class="btn bg-louca text-tinta hover:bg-louca-escuro">{{ $category->name }}</a>
                @endforeach
            </nav>
        @endif
        @if ($posts->isEmpty())
            <p class="max-w-lg py-10 text-xl">Ainda não há nada por aqui com esse filtro. <a class="link" href="{{ $type ? route('posts.index', $type->path()) : route('home') }}">Ver tudo</a></p>
        @else
            <div class="grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)<x-cartao :post="$post" level="h2" :show-type="! $type" />@endforeach
            </div>
            <div class="mt-12">{{ $posts->links('components.paginacao') }}</div>
        @endif
    </div>
</x-site>
