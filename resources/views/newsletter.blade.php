<x-site :newsletter="false">
    <x-slot:seo><x-seo title="Newsletter" noindex /></x-slot:seo>
    <div class="mx-auto max-w-3xl px-4 py-20 sm:px-6">
        @if ($active === null)
            <h1 class="font-cartaz text-5xl text-coentro">Cancelar a inscrição?</h1>
            <p class="mt-4 text-xl">{{ $subscriber->email }} vai deixar de receber o cardápio da semana.</p>
            <form method="post" action="{{ route('newsletter.destroy', $subscriber->token) }}" class="mt-8">@csrf<button class="btn-rosa">Cancelar inscrição</button></form>
        @elseif ($active)
            <h1 class="font-cartaz text-5xl text-coentro">Inscrição confirmada</h1>
            <p class="mt-4 text-xl">O próximo cardápio da semana vai para {{ $subscriber->email }}.</p>
            <a class="btn-verde mt-8" href="{{ route('posts.index', 'receitas') }}">Ver receitas</a>
            <p class="mt-6"><a class="link" href="{{ route('newsletter.unsubscribe', $subscriber->token) }}">Cancelar a inscrição</a></p>
        @else
            <h1 class="font-cartaz text-5xl text-coentro">Inscrição cancelada</h1>
            <p class="mt-4 text-xl">Não enviaremos mais mensagens para {{ $subscriber->email }}.</p>
            <a class="btn-verde mt-8" href="{{ route('home') }}">Voltar para a revista</a>
        @endif
    </div>
</x-site>
