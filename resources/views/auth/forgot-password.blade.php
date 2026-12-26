<x-entrada title="Criar uma nova senha">
    <p class="mb-5 text-lg">Informe seu e-mail e enviaremos um link para criar outra senha.</p>
    <form method="post" action="{{ route('password.email') }}" class="space-y-5">@csrf
        <x-campo name="email" type="email" label="E-mail" required autofocus autocomplete="username" />
        <button class="btn-verde">Enviar link</button>
    </form>
</x-entrada>
