<x-site>
    <x-slot:seo><x-seo :title="$author->name" :description="$author->bio" type="profile" /></x-slot:seo>
    <div class="fundo-escuro bg-coentro text-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-12 sm:flex-row sm:items-center sm:px-6 lg:px-8">
            <x-avatar :user="$author" class="h-40 w-40 ring-8 ring-white" />
            <div>
                <h1 class="font-cartaz text-5xl text-milho sm:text-6xl">{{ $author->name }}</h1>
                <p class="mt-2 text-lg font-semibold">{{ collect([$author->headline, $author->city])->filter()->implode('. ') }}</p>
                <p class="mt-3 max-w-xl text-lg">{{ $author->bio }}</p>
            </div>
        </div>
    </div>
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <h2 class="font-cartaz text-3xl text-coentro">Matérias de {{ $author->firstName() }}</h2>
        <div class="mt-8 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts as $post)<x-cartao :post="$post" show-type />@endforeach
        </div>
        <div class="mt-12">{{ $posts->links('components.paginacao') }}</div>
    </div>
</x-site>
