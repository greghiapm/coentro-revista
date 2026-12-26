<x-painel title="Meu perfil">
    <form action="{{ route('painel.profile.update') }}" method="post" class="max-w-2xl space-y-6">@csrf @method('put')
        <div class="grid gap-6 sm:grid-cols-2">
            <x-campo name="name" label="Nome" :value="$user->name" bag="profile" required maxlength="80" />
            <x-campo name="email" type="email" label="E-mail" :value="$user->email" bag="profile" required />
            <x-campo name="headline" label="Apresentação curta" :value="$user->headline" bag="profile" maxlength="120" help="Ex.: Forno, café e boteco" />
            <x-campo name="city" label="Cidade" :value="$user->city" bag="profile" maxlength="80" />
        </div>
        <x-campo name="bio" label="Sobre você" :value="$user->bio" bag="profile" rows="4" maxlength="800" />
        <fieldset><legend class="rotulo">Seu ingrediente</legend>
            <div class="flex flex-wrap gap-2">
                @foreach (config('coentro.avatars') as $key => $label)
                    <label title="{{ $label }}" class="cursor-pointer rounded-full border-4 border-transparent bg-louca p-2 focus-within:ring-4 focus-within:ring-anil has-[:checked]:border-beterraba"><input class="sr-only" type="radio" name="avatar" value="{{ $key }}" @checked($user->avatar === $key)><span class="sr-only">{{ $label }}</span><img src="/img/autores/{{ $key }}.svg" alt="" class="h-14 w-14"></label>
                @endforeach
            </div>
        </fieldset>
        <button class="btn-verde">Salvar perfil</button>
    </form>
    <form action="{{ route('painel.profile.password') }}" method="post" class="mt-14 max-w-md space-y-5 border-t-2 border-louca pt-8">@csrf @method('put')
        <h2 class="font-cartaz text-2xl text-coentro">Trocar a senha</h2>
        <x-campo name="current_password" type="password" label="Senha atual" bag="password" required autocomplete="current-password" />
        <x-campo name="password" type="password" label="Nova senha" bag="password" required autocomplete="new-password" />
        <x-campo name="password_confirmation" type="password" label="Repita a nova senha" bag="password" required autocomplete="new-password" />
        <button class="btn-linha">Trocar senha</button>
    </form>
</x-painel>
