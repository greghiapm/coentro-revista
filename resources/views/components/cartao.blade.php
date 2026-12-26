@props(['post', 'level' => 'h3', 'showType' => false])
<article {{ $attributes }}>
    <a href="{{ $post->url() }}" class="group block">
        <x-capa :post="$post" class="aspect-[4/3]" plate="w-[72%]" />
        <{{ $level }} class="mt-4 font-cartaz text-2xl leading-[1.12] text-coentro decoration-[3px] underline-offset-4 group-hover:underline">{{ $post->title }}</{{ $level }}>
    </a>
    <p class="mt-2 text-tinta/80">@if ($showType){{ $post->type->label() }}. @endif<x-resumo :post="$post" /></p>
</article>
