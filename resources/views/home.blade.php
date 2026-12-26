<x-site>
    {{-- A mesa posta: cada prato leva a uma receita --}}
    <section class="fundo-escuro toalha toalha-verde relative overflow-hidden text-white" style="--p: 96px">
        <div class="mx-auto grid max-w-7xl px-4 sm:px-6 lg:min-h-[41rem] lg:grid-cols-12 lg:px-8">
            <div class="relative z-10 pt-10 sm:pt-14 lg:col-span-5 lg:self-center lg:py-16">
                <h1 class="font-cartaz text-[clamp(3.25rem,13vw,5.75rem)] leading-[.92] text-milho">O que tem pra comer hoje?</h1>
                <p class="mt-5 max-w-sm text-xl leading-snug">A mesa está posta. Escolha um prato e leve a receita para a cozinha.</p>
            </div>
            @php($spots = [
                'left-[17%] top-[17%] w-[62%] lg:left-[22%] lg:top-[14%] lg:w-[58%] z-[3]',
                '-left-[9%] top-[60%] w-[47%] lg:-left-[4%] lg:top-[62%] lg:w-[36%] z-[2]',
                'left-[63%] top-[58%] w-[48%] lg:left-[71%] lg:top-[58%] lg:w-[42%] z-[4]',
                '-right-[14%] -top-[3%] w-[43%] lg:-right-[12%] lg:-top-[7%] lg:w-[38%] z-[2]',
                '-left-[12%] -top-[1%] w-[40%] lg:left-[2%] lg:-top-[12%] lg:w-[31%] z-[1]',
            ])
            <ul class="relative -mx-4 mt-4 aspect-[1/1.08] sm:mx-0 sm:aspect-square lg:col-span-7 lg:mt-0 lg:aspect-auto">
                @foreach ($table as $i => $post)
                    <li class="servir absolute {{ $spots[$i] }}" style="--i: {{ $i }}">
                        <a href="{{ $post->url() }}" class="group relative block rounded-full">
                            <x-prato :dish="$post->dish" eager class="gira w-full" />
                            <span class="placa absolute left-1/2 max-w-[11.5rem] -translate-x-1/2 text-center text-sm sm:text-base {{ $i === 0 ? 'top-[78%] -rotate-2 sm:text-xl' : ($i > 2 ? 'top-[66%] rotate-2' : 'top-[60%] rotate-1') }} {{ [1 => 'max-lg:left-[58%]', 2 => 'max-lg:left-[44%]', 3 => 'max-lg:left-[38%] lg:left-[42%]', 4 => 'max-lg:left-[62%]'][$i] ?? '' }}">{{ Str::of($post->title)->before(' com ')->before(' que ')->before(' de lata')->before(',')->before(' condensado') }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    @if ($lead = $story->first())
        <section class="fundo-escuro bg-beterraba text-white" aria-labelledby="titulo-destaque">
            <div class="mx-auto grid max-w-7xl gap-x-14 gap-y-10 px-4 py-14 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-20">
                <a href="{{ $lead->url() }}" class="group grid items-center gap-8 sm:grid-cols-[2fr_3fr] lg:col-span-8">
                    <x-prato :dish="$lead->dish" class="gira mx-auto w-56 sm:w-full" />
                    <div>
                        <h2 id="titulo-destaque" class="font-cartaz text-4xl leading-[1.02] decoration-4 underline-offset-8 group-hover:underline sm:text-5xl">{{ $lead->title }}</h2>
                        <p class="mt-4 text-lg leading-relaxed">{{ $lead->excerpt }}</p>
                        <p class="mt-4 font-semibold text-milho">Por {{ $lead->author->name }}, {{ $lead->readingMinutes() }} min de leitura</p>
                    </div>
                </a>
                <div class="space-y-8 lg:col-span-4 lg:self-center">
                    @foreach ($story->skip(1) as $post)
                        <a href="{{ $post->url() }}" class="group flex items-center gap-4">
                            <x-prato :dish="$post->dish" class="gira w-24 shrink-0" />
                            <div>
                                <h3 class="font-cartaz text-xl leading-tight decoration-2 underline-offset-4 group-hover:underline">{{ $post->title }}</h3>
                                <p class="mt-1 text-white/90">Por {{ $post->author->name }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20" aria-labelledby="titulo-receitas">
        <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-3">
            <h2 id="titulo-receitas" class="font-cartaz text-4xl text-coentro sm:text-5xl">Para fazer em casa</h2>
            <p><a class="link" href="{{ route('posts.index', ['receitas', 'tempo' => 60]) }}">Só as que ficam prontas em até 1 hora</a></p>
        </div>
        <div class="mt-8 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($recipes as $post)<x-cartao :post="$post" />@endforeach
        </div>
        <a class="btn-linha mt-12" href="{{ route('posts.index', 'receitas') }}">Ver todas as receitas</a>
    </section>

    {{-- Restaurantes em formato de cardápio --}}
    <section class="bg-louca" aria-labelledby="titulo-restaurantes">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-16 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-20">
            <div class="lg:col-span-4">
                <h2 id="titulo-restaurantes" class="font-cartaz text-4xl text-coentro sm:text-5xl">Para comer fora</h2>
                <p class="mt-3 max-w-xs text-lg">A gente senta, pede, paga a conta e só depois escreve.</p>
                <a class="btn-verde mt-6" href="{{ route('posts.index', 'restaurantes') }}">Ver restaurantes</a>
            </div>
            <ul class="divide-y-2 divide-louca-escuro lg:col-span-8">
                @foreach ($venues as $post)
                    <li>
                        <a href="{{ $post->url() }}" class="group grid grid-cols-[1fr_auto] items-center gap-5 py-6 first:pt-0">
                            <div class="min-w-0">
                                <h3 class="flex flex-wrap items-end font-cartaz text-2xl leading-tight text-coentro sm:flex-nowrap sm:text-3xl">
                                    <span class="group-hover:underline">{{ $post->venue->name }}</span>
                                    <span class="pontilhado max-sm:hidden" aria-hidden="true"></span>
                                </h3>
                                <p class="mt-1 text-lg">{{ $post->excerpt }}</p>
                                <p class="mt-2 text-tinta/80">{{ $post->venue->neighborhood }}, {{ $post->venue->city }}. {{ ucfirst($post->venue->priceLabel()) }}.</p>
                            </div>
                            <x-prato :dish="$post->dish" class="gira w-24 sm:w-32" />
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8" aria-labelledby="titulo-autores">
        <h2 id="titulo-autores" class="font-cartaz text-4xl text-coentro sm:text-5xl">Quem cozinha e escreve</h2>
        <ul class="mt-8 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($authors as $author)
                <li>
                    <a href="{{ route('authors.show', $author) }}" class="group flex items-center gap-4">
                        <x-avatar :user="$author" class="h-20 w-20" />
                        <span><span class="block font-cartaz text-xl leading-tight text-coentro group-hover:underline">{{ $author->name }}</span><span class="mt-1 block text-tinta/80">{{ $author->headline }}</span></span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
</x-site>
