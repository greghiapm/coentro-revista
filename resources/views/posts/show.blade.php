@use('App\Enums\PostType')
@use('App\Models\Recipe')
@php
    $preview ??= false;
    $light = $post->cloth === 'amarela' && ! $post->photo;
@endphp
<x-site :newsletter="! $preview">
    <x-slot:seo><x-seo :title="$post->meta_title ?: $post->title" :description="$post->meta_description ?: $post->excerpt" :image="$post->socialImage()" type="article" :noindex="$preview" /></x-slot:seo>
    @unless ($preview)
        @push('head')<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>@endpush
    @endunless
    @if ($preview)@include('painel.posts.barra')@endif

    <article>
        <header @class(['relative', 'text-tinta' => $light, 'fundo-escuro text-white' => ! $light, "toalha toalha-{$post->cloth}" => ! $post->photo, 'bg-coentro' => $post->photo]) style="--p: {{ in_array($post->cloth, ['verde', 'azul']) ? 96 : 40 }}px">
            <div class="mx-auto grid max-w-7xl items-center gap-8 px-4 pt-10 sm:px-6 lg:grid-cols-12 lg:px-8 lg:pt-14">
                <div class="lg:col-span-7 lg:pb-16">
                    <div @class(['p-6 sm:p-8', 'bg-white/90' => $light, 'bg-beterraba' => $post->cloth === 'rosa' && ! $post->photo, 'lg:p-0' => ! $light && $post->cloth !== 'rosa', 'max-lg:p-0' => ! $light && $post->cloth !== 'rosa'])>
                        <p><a class="font-semibold underline decoration-2 underline-offset-4" href="{{ route('categories.show', $post->category) }}">{{ $post->category->name }}</a></p>
                        <h1 class="mt-3 font-cartaz text-[clamp(2.4rem,6.4vw,4.4rem)] leading-[.98]">{{ $post->title }}</h1>
                        <p class="mt-4 max-w-xl text-xl leading-snug">{{ $post->excerpt }}</p>
                        <p class="mt-6 flex items-center gap-3">
                            <x-avatar :user="$post->author" class="h-12 w-12" />
                            <span>Por <a class="font-semibold underline underline-offset-4" href="{{ route('authors.show', $post->author) }}">{{ $post->author->name }}</a>@if ($post->published_at)<br><time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->timezone('America/Sao_Paulo')->isoFormat('D [de] MMMM [de] YYYY') }}</time>@endif</span>
                        </p>
                    </div>
                </div>
                <div class="lg:col-span-5">
                    @if ($post->photo)
                        <img src="{{ $post->photoUrl() }}" alt="{{ $post->coverAlt() }}" class="-mb-12 aspect-square w-full object-cover">
                    @else
                        <x-prato :dish="$post->dish" :alt="$post->coverAlt()" eager class="mx-auto -mb-14 w-[82%] max-w-[30rem] sm:w-[60%] lg:-mb-20 lg:w-full" />
                    @endif
                </div>
            </div>
        </header>

        <div class="mx-auto max-w-7xl px-4 pb-16 pt-24 sm:px-6 lg:px-8 lg:pt-28">
            @if ($post->type === PostType::Recipe && $post->recipe)
                @php($recipe = $post->recipe)
                <div x-data="recipe({{ $recipe->servings }})" class="grid gap-x-14 gap-y-12 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        <section class="bg-louca p-6 sm:p-8 lg:sticky lg:top-6" aria-labelledby="ingredientes">
                            <h2 id="ingredientes" class="font-cartaz text-3xl text-coentro">Ingredientes</h2>
                            <div class="nao-imprimir mt-4 flex items-center gap-3">
                                <button type="button" class="btn-verde w-11 !px-0 text-xl" @click="servings = Math.max(1, servings - 1)" :disabled="servings <= 1" aria-label="Diminuir porções">−</button>
                                <p class="min-w-[6.5rem] text-center text-lg font-semibold" aria-live="polite" x-text="servings + (servings === 1 ? ' porção' : ' porções')">{{ $recipe->servings }} porções</p>
                                <button type="button" class="btn-verde w-11 !px-0 text-xl" @click="servings = Math.min(40, servings + 1)" :disabled="servings >= 40" aria-label="Aumentar porções">+</button>
                            </div>
                            <ul class="mt-5">
                                @foreach ($recipe->ingredientList() as $i => $item)
                                    <li>
                                        <label class="flex cursor-pointer gap-3 py-2 text-lg leading-snug">
                                            <input type="checkbox" class="peer mt-0.5 h-6 w-6 shrink-0 rounded border-2 border-coentro bg-white text-coentro focus:ring-anil">
                                            <span class="peer-checked:text-tinta/60 peer-checked:line-through" x-text="line({{ Js::from($item['amount']) }}, {{ Js::from($item['text']) }})">{{ $item['amount'] !== null ? str_replace('.', ',', (string) round($item['amount'], 2)).' ' : '' }}{{ $item['text'] }}</span>
                                        </label>
                                    </li>
                                @endforeach
                            </ul>
                            <p class="mt-4 text-tinta/80" x-show="servings !== base" x-cloak>As quantidades mudaram. O tempo de fogo pode mudar um pouco também.</p>
                        </section>
                    </div>
                    <div class="lg:col-span-7">
                        <dl class="mb-10 flex flex-wrap gap-x-10 gap-y-4">
                            @foreach (['Preparo' => Recipe::duration($recipe->prep_minutes), 'No fogo' => Recipe::duration($recipe->cook_minutes), 'Dificuldade' => $recipe->difficulty] as $term => $value)
                                <div><dt class="text-tinta/80">{{ $term }}</dt><dd class="font-cartaz text-2xl text-beterraba">{{ $value }}</dd></div>
                            @endforeach
                        </dl>
                        <section aria-labelledby="preparo">
                            <div class="flex flex-wrap items-center justify-between gap-4">
                                <h2 id="preparo" class="font-cartaz text-4xl text-coentro">Modo de preparo</h2>
                                <button type="button" x-show="canStayAwake" x-cloak @click="toggleAwake" :aria-pressed="!! awake" class="btn-linha nao-imprimir aria-pressed:bg-coentro aria-pressed:text-white" x-text="awake ? 'Tela acesa' : 'Manter a tela acesa'"></button>
                            </div>
                            <ol class="mt-6 space-y-6">
                                @foreach ($recipe->stepList() as $i => $step)
                                    <li class="grid grid-cols-[3.25rem_1fr] items-start gap-3">
                                        <span class="font-cartaz text-5xl leading-none text-milho [-webkit-text-stroke:1.5px_#17301F]" aria-hidden="true">{{ $i + 1 }}</span>
                                        <p class="pt-1 text-xl leading-relaxed">{{ $step }}</p>
                                    </li>
                                @endforeach
                            </ol>
                        </section>
                        <div class="prose prose-lg mt-14 border-t-4 border-louca pt-10">{{ $post->bodyHtml() }}</div>
                    </div>
                </div>
            @elseif ($post->type === PostType::Venue && $post->venue)
                @php($venue = $post->venue)
                <div class="grid gap-x-14 gap-y-12 lg:grid-cols-12">
                    <div class="prose prose-xl lg:col-span-7">{{ $post->bodyHtml() }}</div>
                    <aside class="h-fit bg-louca p-6 sm:p-8 lg:col-span-5" aria-labelledby="ficha">
                        <h2 id="ficha" class="font-cartaz text-3xl text-coentro">{{ $venue->name }}</h2>
                        <dl class="mt-5 space-y-3 text-lg">
                            @foreach (['Cozinha' => $venue->cuisine, 'Onde fica' => "{$venue->neighborhood}, {$venue->city}", 'Horário' => $venue->hours, 'Preço' => ucfirst($venue->priceLabel())] as $term => $value)
                                <div><dt class="font-semibold">{{ $term }}</dt><dd>{{ $value }}</dd></div>
                            @endforeach
                        </dl>
                        <h3 class="mt-6 font-cartaz text-xl text-beterraba">O que pedir</h3>
                        <ul class="mt-2 space-y-1 text-lg">@foreach ($venue->mustOrderList() as $dish)<li>{{ $dish }}</li>@endforeach</ul>
                        @if (config('coentro.demo'))<p class="mt-6 text-tinta/80">Restaurante fictício, criado para esta demonstração.</p>@endif
                    </aside>
                </div>
            @else
                <div class="prose prose-xl mx-auto lg:ml-[8.333%]">{{ $post->bodyHtml() }}</div>
            @endif

            @if ($post->tags->isNotEmpty())
                <nav aria-label="Assuntos" class="nao-imprimir mt-12 flex flex-wrap gap-2">
                    @foreach ($post->tags as $tag)<a class="btn bg-louca hover:bg-louca-escuro" href="{{ route('tags.show', $tag) }}">{{ $tag->name }}</a>@endforeach
                </nav>
            @endif
        </div>
    </article>

    @unless ($preview)
        <section id="comentarios" class="nao-imprimir bg-louca" aria-labelledby="titulo-comentarios">
            <div class="mx-auto grid max-w-7xl gap-x-14 gap-y-10 px-4 py-14 sm:px-6 lg:grid-cols-2 lg:px-8">
                <div>
                    <h2 id="titulo-comentarios" class="font-cartaz text-4xl text-coentro">Conversa de cozinha</h2>
                    @forelse ($post->approvedComments as $comment)
                        <div class="mt-6 bg-white p-5">
                            <p class="font-semibold">{{ $comment->name }} <span class="font-normal text-tinta/75">em {{ $comment->created_at->timezone('America/Sao_Paulo')->isoFormat('D [de] MMMM') }}</span></p>
                            <p class="mt-2 whitespace-pre-line text-lg">{{ $comment->body }}</p>
                        </div>
                    @empty
                        <p class="mt-4 text-lg">Ninguém comentou ainda. Conte como ficou ou deixe sua dúvida.</p>
                    @endforelse
                </div>
                <div>
                    @if (session('comment'))
                        <p role="status" class="bg-coentro p-5 text-lg text-white">{{ session('comment') }}</p>
                    @else
                        <form action="{{ route('comments.store', $post) }}#comentarios" method="post" class="space-y-5">
                            @csrf
                            <h3 class="font-cartaz text-2xl text-coentro">Deixe um comentário</h3>
                            <x-campo name="name" label="Nome" bag="comment" required autocomplete="name" maxlength="80" />
                            <x-campo name="email" type="email" label="E-mail" bag="comment" required autocomplete="email" help="Não aparece na página." />
                            <x-campo name="body" label="Comentário" bag="comment" rows="4" required maxlength="1500" />
                            <x-armadilha />
                            <button class="btn-verde">Enviar comentário</button>
                        </form>
                    @endif
                </div>
            </div>
        </section>
        @if ($related->isNotEmpty())
            <section class="nao-imprimir mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8" aria-labelledby="titulo-mais">
                <h2 id="titulo-mais" class="font-cartaz text-4xl text-coentro">Repita o prato</h2>
                <div class="mt-8 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)<x-cartao :post="$item" show-type />@endforeach
                </div>
            </section>
        @endif
    @endunless
</x-site>
