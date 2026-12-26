@use('App\Enums\CommentStatus')
<x-painel title="Comentários">
    <nav aria-label="Situação" class="flex flex-wrap gap-2">
        @foreach (CommentStatus::cases() as $case)<a class="btn bg-louca aria-[current=true]:bg-coentro aria-[current=true]:text-white" @if ($status === $case) aria-current="true" @endif href="{{ route('painel.comments.index', ['status' => $case->value]) }}">{{ $case->label() }}</a>@endforeach
    </nav>
    <ul class="mt-6">
        @forelse ($comments as $comment)
            <li class="border-b-2 border-louca py-6">
                <p><span class="font-semibold">{{ $comment->name }}</span> <span class="text-tinta/75">({{ $comment->email }}) em</span> <a class="link" href="{{ route('painel.posts.preview', $comment->post) }}">{{ $comment->post->title }}</a></p>
                <p class="mt-2 max-w-2xl whitespace-pre-line text-lg">{{ $comment->body }}</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach (['aprovado' => ['Aprovar', 'btn-verde'], 'recusado' => ['Recusar', 'btn-linha']] as $value => [$label, $class])
                        @if ($comment->status->value !== $value)
                            <form action="{{ route('painel.comments.update', $comment) }}" method="post">@csrf @method('put')<button class="{{ $class }}" name="status" value="{{ $value }}">{{ $label }}</button></form>
                        @endif
                    @endforeach
                    @if ($comment->status === CommentStatus::Rejected)<form action="{{ route('painel.comments.destroy', $comment) }}" method="post">@csrf @method('delete')<button class="btn-rosa">Excluir</button></form>@endif
                </div>
            </li>
        @empty
            <li class="py-8 text-lg">{{ $status === CommentStatus::Pending ? 'Nenhum comentário à espera. Os novos chegam aqui antes de aparecer no site.' : 'Nada por aqui ainda.' }}</li>
        @endforelse
    </ul>
    <div class="mt-8">{{ $comments->links('components.paginacao') }}</div>
</x-painel>
