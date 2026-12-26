@props(['title'])
<x-base>
    <x-slot:seo><x-seo :title="$title" noindex /></x-slot:seo>
    <main id="conteudo" class="toalha toalha-verde flex min-h-screen items-center justify-center px-4 py-12" style="--p: 96px">
        <div class="w-full max-w-lg bg-white p-6 sm:p-10">
            <a href="{{ route('home') }}" aria-label="Coentro, página inicial" class="text-4xl text-coentro"><x-marca /></a>
            <h1 class="mt-6 font-cartaz text-3xl text-coentro">{{ $title }}</h1>
            <div class="mt-5"><x-avisos />@if (session('status'))<p role="status" class="mb-6 bg-coentro p-4 text-white">{{ session('status') }}</p>@endif{{ $slot }}</div>
        </div>
    </main>
</x-base>
