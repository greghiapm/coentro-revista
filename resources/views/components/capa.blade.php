{{-- Capa: foto enviada ou prato ilustrado sobre a toalha --}}
@props(['post', 'plate' => 'w-[86%]', 'decorative' => true])
<div {{ $attributes->class(['relative flex items-center justify-center overflow-hidden', "toalha toalha-{$post->cloth}" => ! $post->photo]) }}>
    @if ($post->photo)
        <img src="{{ $post->photoUrl() }}" alt="{{ $decorative ? '' : $post->coverAlt() }}" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
    @else
        <x-prato :dish="$post->dish" :alt="$decorative ? '' : $post->coverAlt()" class="gira {{ $plate }}" />
    @endif
</div>
