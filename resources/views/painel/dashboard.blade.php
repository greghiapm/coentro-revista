<x-painel :title="'Olá, '.auth()->user()->firstName()">
    <x-slot:actions><a class="btn-rosa" href="{{ route('painel.posts.create') }}">Escrever matéria</a></x-slot:actions>
    <dl class="mb-12 flex flex-wrap gap-x-12 gap-y-5 bg-louca p-6">
        @foreach ($counts as $label => $value)<div><dt>{{ $label }}</dt><dd class="font-cartaz text-4xl text-coentro">{{ $value }}</dd></div>@endforeach
    </dl>
    <section class="mb-12">
        @if (auth()->user()->canReview())
            <h2 class="font-cartaz text-2xl text-coentro">Esperando a sua revisão</h2>
            <ul class="mt-3">
                @forelse ($queue as $post)<x-linha :post="$post" :meta="'De '.$post->author->name.', enviada '.$post->updated_at->diffForHumans()" />@empty<li class="py-4 text-lg">Nenhuma matéria na fila.</li>@endforelse
            </ul>
        @else
            <h2 class="font-cartaz text-2xl text-coentro">Ajustes pedidos pela edição</h2>
            <ul class="mt-3">
                @forelse ($queue as $post)
                    <x-linha :post="$post">@if ($note = $post->reviewNotes->first(fn ($n) => $n->body))<p class="mt-2 bg-milho p-3">{{ $note->user->firstName() }}: {{ $note->body }}</p>@endif</x-linha>
                @empty<li class="py-4 text-lg">Tudo em dia por aqui.</li>@endforelse
            </ul>
        @endif
    </section>
    <div class="grid gap-12 lg:grid-cols-2">
        <section>
            <h2 class="font-cartaz text-2xl text-coentro">Seus rascunhos</h2>
            <ul class="mt-3">@forelse ($drafts as $post)<x-linha :post="$post" :meta="'Editado '.$post->updated_at->diffForHumans()" />@empty<li class="py-4 text-lg">Nenhum rascunho. <a class="link" href="{{ route('painel.posts.create') }}">Começar um</a></li>@endforelse</ul>
        </section>
        <section>
            <h2 class="font-cartaz text-2xl text-coentro">Mais lidas</h2>
            <ol class="mt-3">
                @forelse ($mostRead as $post)
                    <li class="flex items-end py-3 text-lg"><a class="font-semibold underline-offset-4 hover:underline" href="{{ $post->url() }}">{{ $post->title }}</a><span class="pontilhado"></span><span class="font-cartaz text-xl text-beterraba">{{ $post->views }}</span></li>
                @empty<li class="py-4 text-lg">As leituras aparecem aqui conforme o site recebe visitas.</li>@endforelse
            </ol>
        </section>
    </div>
</x-painel>
