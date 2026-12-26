<x-site>
    <x-slot:seo><x-seo title="Autores" description="Conheça quem cozinha, testa e escreve na revista." /></x-slot:seo>
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <h1 class="font-cartaz text-5xl text-coentro sm:text-7xl">Quem cozinha e escreve</h1>
        <ul class="mt-12 grid gap-12 md:grid-cols-2">
            @foreach ($authors as $author)
                <li>
                    <a href="{{ route('authors.show', $author) }}" class="group flex flex-col gap-5 sm:flex-row">
                        <x-avatar :user="$author" class="h-32 w-32" />
                        <div>
                            <h2 class="font-cartaz text-3xl text-coentro group-hover:underline">{{ $author->name }}</h2>
                            <p class="font-semibold text-beterraba">{{ $author->city }}, {{ $author->posts_count }} {{ $author->posts_count === 1 ? 'matéria' : 'matérias' }}</p>
                            <p class="mt-2 max-w-md text-lg">{{ $author->bio }}</p>
                        </div>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</x-site>
