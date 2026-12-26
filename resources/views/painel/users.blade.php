@use('App\Enums\Role')
<x-painel title="Equipe">
    <p class="mb-6 max-w-2xl text-lg">Quem escreve envia para revisão. Quem edita revisa, publica e modera comentários. A administração cuida também da equipe e dos inscritos.</p>
    <ul>
        @foreach ($users as $member)
            <li class="flex flex-wrap items-center gap-4 border-b-2 border-louca py-4">
                <x-avatar :user="$member" class="h-14 w-14" />
                <div class="mr-auto"><p class="text-lg font-semibold">{{ $member->name }}</p><p class="text-tinta/75">{{ $member->email }}, {{ $member->posts_count }} {{ $member->posts_count === 1 ? 'matéria' : 'matérias' }}</p></div>
                @if ($member->is(auth()->user()))
                    <p class="font-semibold">{{ $member->role->label() }} (você)</p>
                @else
                    <form action="{{ route('painel.users.update', $member) }}" method="post" class="flex gap-2">@csrf @method('put')
                        <select name="role" aria-label="Função de {{ $member->name }}" class="campo w-auto pr-9">@foreach (Role::cases() as $role)<option value="{{ $role->value }}" @selected($member->role === $role)>{{ $role->label() }}</option>@endforeach</select>
                        <button class="btn-linha">Salvar</button>
                    </form>
                    @if (! $member->posts_count)<form action="{{ route('painel.users.destroy', $member) }}" method="post">@csrf @method('delete')<button class="btn-rosa">Remover</button></form>@endif
                @endif
            </li>
        @endforeach
    </ul>
    <form action="{{ route('painel.users.store') }}" method="post" class="mt-12 grid gap-5 bg-louca p-6 sm:grid-cols-2">@csrf
        <h2 class="font-cartaz text-2xl text-coentro sm:col-span-2">Adicionar pessoa</h2>
        <x-campo name="name" label="Nome" required maxlength="80" />
        <x-campo name="email" type="email" label="E-mail" required />
        <x-campo name="password" type="password" label="Senha provisória" required autocomplete="new-password" help="Pelo menos 8 caracteres." />
        <div><label for="funcao" class="rotulo">Função</label><select id="funcao" name="role" class="campo">@foreach (array_reverse(Role::cases()) as $role)<option value="{{ $role->value }}">{{ $role->label() }}</option>@endforeach</select></div>
        <button class="btn-verde justify-self-start">Adicionar à equipe</button>
    </form>
</x-painel>
