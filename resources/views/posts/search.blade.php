<x-site>
    <x-slot:seo><x-seo :title="$terms ? 'Busca por '.$terms : 'Busca'" noindex /></x-slot:seo>
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <h1 class="font-cartaz text-5xl text-coentro sm:text-6xl">O que você tem na geladeira?</h1>
        <form role="search" class="mt-6 flex max-w-2xl flex-col gap-3 sm:flex-row">
            <label for="q" class="sr-only">Ingrediente, prato, cidade ou autor</label>
            <input id="q" type="search" name="q" value="{{ $terms }}" maxlength="80" placeholder="Ingrediente, prato, cidade ou autor" class="campo text-lg sm:flex-1">
            <button class="btn-verde">Buscar</button>
        </form>
        @if ($posts)
            <p class="mt-8 text-lg" role="status">
                @if ($posts->total())
                    {{ $posts->total() }} {{ $posts->total() === 1 ? 'resultado' : 'resultados' }} para <strong>{{ $terms }}</strong>.
                @else
                    Nada encontrado para <strong>{{ $terms }}</strong>. Tente uma palavra só, como “queijo”, ou escolha um assunto abaixo.
                @endif
            </p>
            <div class="mt-8 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)<x-cartao :post="$post" level="h2" show-type />@endforeach
            </div>
            <div class="mt-12">{{ $posts->links('components.paginacao') }}</div>
        @endif
        @if (! $posts || ! $posts->total())
            <h2 class="mt-12 font-cartaz text-2xl text-coentro">Assuntos</h2>
            <div class="mt-4 flex flex-wrap gap-2">
                @foreach ($tags as $tag)<a class="btn bg-louca hover:bg-louca-escuro" href="{{ route('tags.show', $tag) }}">{{ $tag->name }}</a>@endforeach
            </div>
        @endif
    </div>
</x-site>
