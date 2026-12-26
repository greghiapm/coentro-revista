<x-painel title="Categorias">
    <form action="{{ route('painel.categories.store') }}" method="post" class="mb-10 grid items-start gap-4 bg-louca p-5 sm:grid-cols-[14rem_1fr_auto]">@csrf
        <x-campo name="name" label="Nova categoria" required maxlength="60" />
        <x-campo name="description" label="Descrição" maxlength="200" />
        <button class="btn-verde sm:mt-8">Criar categoria</button>
    </form>
    <ul>
        @foreach ($categories as $category)
            <li class="border-b-2 border-louca py-4" x-data="{ open: false }">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="mr-auto"><p class="text-lg font-semibold">{{ $category->name }}</p><p class="text-tinta/75">{{ $category->description }} {{ $category->posts_count }} {{ $category->posts_count === 1 ? 'matéria' : 'matérias' }}.</p></div>
                    <button type="button" class="btn-linha" @click="open = ! open" :aria-expanded="open" aria-label="Editar {{ $category->name }}">Editar</button>
                    @if (! $category->posts_count)<form action="{{ route('painel.categories.destroy', $category) }}" method="post">@csrf @method('delete')<button class="btn-rosa" aria-label="Excluir {{ $category->name }}">Excluir</button></form>@endif
                </div>
                <form x-show="open" x-cloak action="{{ route('painel.categories.update', $category) }}" method="post" class="mt-4 grid gap-3 sm:grid-cols-[14rem_1fr_auto]">@csrf @method('put')
                    <input class="campo" name="name" aria-label="Nome" value="{{ $category->name }}" required maxlength="60"><input class="campo" name="description" aria-label="Descrição" value="{{ $category->description }}" maxlength="200"><button class="btn-verde">Salvar</button>
                </form>
            </li>
        @endforeach
    </ul>
</x-painel>
