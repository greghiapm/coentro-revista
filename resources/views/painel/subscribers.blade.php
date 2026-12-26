<x-painel title="Inscritos">
    <x-slot:actions><a class="btn-verde" href="{{ route('painel.subscribers.export') }}">Baixar planilha (CSV)</a></x-slot:actions>
    <p class="mb-6 text-lg">{{ $active }} {{ $active === 1 ? 'pessoa confirmou' : 'pessoas confirmaram' }} e recebem a newsletter.</p>
    <ul>
        @forelse ($subscribers as $item)
            <li class="flex flex-wrap justify-between gap-2 border-b-2 border-louca py-3 text-lg"><span class="break-all">{{ $item->email }}</span><span class="text-tinta/75">{{ $item->unsubscribed_at ? 'Cancelou' : ($item->confirmed_at ? 'Confirmada em '.$item->confirmed_at->timezone('America/Sao_Paulo')->format('d/m/Y') : 'Aguardando confirmação') }}</span></li>
        @empty<li class="py-6 text-lg">Ninguém se inscreveu ainda. O formulário fica no fim de cada página do site.</li>@endforelse
    </ul>
    <div class="mt-8">{{ $subscribers->links('components.paginacao') }}</div>
</x-painel>
