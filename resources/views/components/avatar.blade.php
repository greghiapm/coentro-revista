@props(['user'])
@php($bg = ['pimenta' => 'bg-milho', 'limao' => 'bg-coentro', 'quiabo' => 'bg-beterraba', 'cebola' => 'bg-milho', 'ovo' => 'bg-anil', 'coentro' => 'bg-louca-escuro'][$user->avatar] ?? 'bg-louca')
<span {{ $attributes->class(['flex shrink-0 items-center justify-center overflow-hidden rounded-full', $bg]) }}>
    <img src="/img/autores/{{ $user->avatar }}.svg" alt="" width="600" height="600" loading="lazy" class="h-[88%] w-[88%]">
</span>
