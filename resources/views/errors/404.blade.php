<x-site :newsletter="false">
    <x-slot:seo><x-seo title="Página não encontrada" noindex /></x-slot:seo>
    <div class="mx-auto max-w-3xl px-4 py-24 sm:px-6">
        <h1 class="font-cartaz text-6xl text-coentro">Este prato saiu do cardápio</h1>
        <p class="mt-4 text-xl">O endereço não existe ou a matéria foi tirada do ar. Tente a busca ou volte para a mesa.</p>
        <div class="mt-8 flex flex-wrap gap-3"><a class="btn-verde" href="{{ route('home') }}">Página inicial</a><a class="btn-linha" href="{{ route('search') }}">Buscar</a></div>
    </div>
</x-site>
