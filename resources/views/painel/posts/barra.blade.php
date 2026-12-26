{{-- Faixa no topo da prévia, com a próxima ação possível --}}
<div class="bg-milho">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-3 px-4 py-3 sm:px-6 lg:px-8">
        <x-selo :post="$post" />
        <p class="mr-auto font-semibold">{{ session('success') ?? 'Prévia: só a equipe vê esta página.' }}</p>
        @can('update', $post)<a class="btn-verde" href="{{ route('painel.posts.edit', $post) }}">{{ auth()->user()->canReview() ? 'Revisar e editar' : 'Editar' }}</a>@endcan
        <a class="btn-linha" href="{{ route('painel.posts.index') }}">Voltar às matérias</a>
    </div>
</div>
