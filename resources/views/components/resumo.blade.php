{{-- Dado útil de cada tipo de matéria --}}
@props(['post'])
@use('App\Enums\PostType')
@use('App\Models\Recipe')
<span {{ $attributes }}>
    @if ($post->type === PostType::Recipe && $post->recipe)
        Pronta em {{ Recipe::duration($post->recipe->totalMinutes()) }}, {{ $post->recipe->servings }} porções
    @elseif ($post->type === PostType::Venue && $post->venue)
        {{ $post->venue->neighborhood }}, {{ $post->venue->city }}
    @else
        {{ $post->readingMinutes() }} min de leitura
    @endif
</span>
