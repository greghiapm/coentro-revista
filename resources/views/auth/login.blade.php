@use('App\Enums\Role')
<x-entrada title="Entrar no painel">
    @if (config('coentro.demo'))
        <p class="text-lg">Esta é uma demonstração. Escolha uma função e entre sem senha:</p>
        <div class="mt-5 space-y-3">
            @foreach ([[Role::Author, 'Quem escreve', 'Rascunhos, prévia e envio para revisão'], [Role::Editor, 'Quem edita', 'Fila de revisão, publicação e comentários'], [Role::Admin, 'Administração', 'Tudo isso, mais equipe e inscritos']] as [$role, $label, $text])
                <form action="{{ route('demo.login', $role) }}" method="post">@csrf
                    <button class="w-full border-2 border-coentro p-4 text-left hover:bg-louca"><span class="block font-cartaz text-xl text-coentro">{{ $label }}</span><span>{{ $text }}</span></button>
                </form>
            @endforeach
        </div>
    @else
        <form method="post" action="{{ route('login') }}" class="space-y-5">@csrf
            <x-campo name="email" type="email" label="E-mail" required autofocus autocomplete="username" />
            <x-campo name="password" type="password" label="Senha" required autocomplete="current-password" />
            <label class="flex items-center gap-2"><input type="checkbox" name="remember" class="h-5 w-5 rounded text-coentro"> Continuar conectado</label>
            <div class="flex flex-wrap items-center gap-5"><button class="btn-verde">Entrar</button><a class="link" href="{{ route('password.request') }}">Esqueci a senha</a></div>
        </form>
    @endif
</x-entrada>
