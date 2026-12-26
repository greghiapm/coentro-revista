<x-painel title="Matérias">
    <x-slot:actions><a class="btn-rosa" href="{{ route('painel.posts.create') }}">Escrever matéria</a></x-slot:actions>
    <form class="mb-5 flex gap-2" role="search">
        @if ($status)<input type="hidden" name="status" value="{{ $status->value }}">@endif
        <label for="q" class="sr-only">Buscar matéria</label>
        <input id="q" type="search" name="q" maxlength="80" value="{{ request('q') }}" placeholder="Buscar por título ou texto" class="campo max-w-sm">
        <button class="btn-linha">Buscar</button>
    </form>
    <nav aria-label="Situação" class="flex flex-wrap gap-2">
        <a class="btn bg-louca aria-[current=true]:bg-coentro aria-[current=true]:text-white" @if (! $status) aria-current="true" @endif href="{{ route('painel.posts.index') }}">Todas</a>
        @foreach (App\Enums\PostStatus::cases() as $case)
            <a class="btn bg-louca aria-[current=true]:bg-coentro aria-[current=true]:text-white" @if ($status === $case) aria-current="true" @endif href="{{ route('painel.posts.index', ['status' => $case->value]) }}">{{ $case->label() }}</a>
        @endforeach
    </nav>
    <ul class="mt-6">
        @forelse ($posts as $post)
            <x-linha :post="$post"><x-selo :post="$post" class="mt-1 sm:hidden" /></x-linha>
        @empty
            <li class="py-8 text-lg">Nenhuma matéria aqui. <a class="link" href="{{ route('painel.posts.create') }}">Escrever a primeira</a></li>
        @endforelse
    </ul>
    <div class="mt-8">{{ $posts->links('components.paginacao') }}</div>
</x-painel>
