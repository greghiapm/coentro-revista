@if ($paginator->hasPages())
    <nav aria-label="Páginas" class="flex flex-wrap items-center gap-4">
        @if ($paginator->previousPageUrl())<a class="btn-linha" rel="prev" href="{{ $paginator->previousPageUrl() }}">Anterior</a>@endif
        <span>Página {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }}</span>
        @if ($paginator->nextPageUrl())<a class="btn-linha" rel="next" href="{{ $paginator->nextPageUrl() }}">Próxima</a>@endif
    </nav>
@endif
