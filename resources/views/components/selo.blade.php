@props(['post'])
<span {{ $attributes->class(['inline-block whitespace-nowrap rounded-full px-3 py-1 text-sm font-semibold', $post->isScheduled() ? 'bg-anil text-white' : $post->status->badge()]) }}>{{ $post->statusLabel() }}</span>
