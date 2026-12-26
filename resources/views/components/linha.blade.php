{{-- Matéria em uma lista do painel --}}
@props(['post', 'meta' => null])
<li class="flex items-center gap-4 border-b-2 border-louca py-4">
    <x-capa :post="$post" class="h-16 w-16 shrink-0" plate="w-14" />
    <div class="min-w-0 flex-1">
        <a href="{{ route('painel.posts.edit', $post) }}" class="text-lg font-semibold leading-snug underline-offset-4 hover:underline">{{ $post->title }}</a>
        <p class="text-tinta/75">{{ $meta ?? $post->type->label().' de '.$post->author->name }}</p>
        {{ $slot }}
    </div>
    <x-selo :post="$post" class="max-sm:hidden" />
</li>
