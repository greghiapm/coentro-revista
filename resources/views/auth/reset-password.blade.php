<x-entrada title="Nova senha">
    <form method="post" action="{{ route('password.store') }}" class="space-y-5">@csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-campo name="email" type="email" label="E-mail" :value="$request->email" required autocomplete="username" />
        <x-campo name="password" type="password" label="Nova senha" required autofocus autocomplete="new-password" />
        <x-campo name="password_confirmation" type="password" label="Repita a nova senha" required autocomplete="new-password" />
        <button class="btn-verde">Salvar nova senha</button>
    </form>
</x-entrada>
