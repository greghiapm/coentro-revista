@use('App\Enums\PostStatus')
@use('App\Enums\PostType')
@use('App\Models\Recipe')
@use('App\Models\Venue')
@php
    $user = auth()->user();
    $type = old('type', $post->type->value);
    $dish = old('dish', $post->dish);
    $cloth = old('cloth', $post->cloth);
@endphp
<x-painel :title="$post->exists ? 'Editar matéria' : 'Nova matéria'">
    <x-slot:actions>
        @if ($post->exists)
            <div class="flex flex-wrap items-center gap-3"><x-selo :post="$post" />
                @if ($post->isLive())<a class="btn-linha" href="{{ $post->url() }}">Ver no site</a>@else<a class="btn-linha" href="{{ route('painel.posts.preview', $post) }}">Ver prévia</a>@endif
            </div>
        @endif
    </x-slot:actions>

    <div class="grid gap-10 xl:grid-cols-[1fr_19rem]" x-data="{ type: @js($type), dish: @js($dish), cloth: @js($cloth) }">
        <form id="materia" action="{{ $post->exists ? route('painel.posts.update', $post) : route('painel.posts.store') }}" method="post" enctype="multipart/form-data" class="min-w-0 space-y-7">
            @csrf
            @if ($post->exists)@method('put')@endif

            <fieldset>
                <legend class="rotulo">O que você vai escrever?</legend>
                <div class="flex flex-wrap gap-2">
                    @foreach (PostType::cases() as $case)
                        <label class="btn cursor-pointer border-2 border-coentro text-coentro focus-within:ring-4 focus-within:ring-milho has-[:checked]:bg-coentro has-[:checked]:text-white"><input type="radio" name="type" value="{{ $case->value }}" x-model="type" @checked($type === $case->value) class="sr-only">{{ $case->label() }}</label>
                    @endforeach
                </div>
            </fieldset>

            <x-campo name="title" label="Título" :value="$post->title" required maxlength="120" class="!text-xl font-semibold" />
            <x-campo name="excerpt" label="Resumo" :value="$post->excerpt" rows="2" required maxlength="300" help="Uma ou duas frases. Aparece nas listas, nas redes sociais e nos buscadores." />

            <div class="grid gap-7 sm:grid-cols-2">
                <div>
                    <label for="categoria" class="rotulo">Categoria</label>
                    <select id="categoria" name="category_id" required class="campo">
                        <option value="">Escolha</option>
                        @foreach ($categories as $category)<option value="{{ $category->id }}" @selected((int) old('category_id', $post->category_id) === $category->id)>{{ $category->name }}</option>@endforeach
                    </select>
                    @error('category_id')<p class="mt-1.5 font-semibold text-beterraba">{{ $message }}</p>@enderror
                </div>
                <x-campo name="tags" label="Assuntos" :value="$post->exists ? $post->tags->pluck('name')->implode(', ') : ''" help="Separe com vírgulas: milho, São João" maxlength="300" />
            </div>

            <fieldset x-show="type === 'receita'" @if ($type !== 'receita') x-cloak @endif :disabled="type !== 'receita'" class="space-y-6 bg-louca p-5 sm:p-6">
                <legend class="float-left mb-4 w-full font-cartaz text-2xl text-coentro">Ficha da receita</legend>
                @php($recipe = $post->exists ? $post->recipe : null)
                <div class="clear-both grid grid-cols-2 gap-5 md:grid-cols-4">
                    <x-campo name="recipe[prep_minutes]" type="number" min="0" label="Preparo (min)" :value="$recipe?->prep_minutes" required />
                    <x-campo name="recipe[cook_minutes]" type="number" min="0" label="No fogo (min)" :value="$recipe?->cook_minutes" required />
                    <x-campo name="recipe[servings]" type="number" min="1" max="100" label="Porções" :value="$recipe?->servings" required />
                    <div>
                        <label for="dificuldade" class="rotulo">Dificuldade</label>
                        <select id="dificuldade" name="recipe[difficulty]" class="campo">@foreach (Recipe::DIFFICULTIES as $level)<option @selected(old('recipe.difficulty', $recipe?->difficulty) === $level)>{{ $level }}</option>@endforeach</select>
                    </div>
                </div>
                <x-campo name="recipe[ingredients]" label="Ingredientes" rows="8" :value="$recipe?->ingredients" required help="Um por linha, com a quantidade na frente: 2 xícaras de arroz. O site recalcula quando o leitor muda as porções." />
                <x-campo name="recipe[steps]" label="Modo de preparo" rows="8" :value="$recipe?->steps" required help="Um passo por linha. Os números entram sozinhos." />
            </fieldset>

            <fieldset x-show="type === 'restaurante'" @if ($type !== 'restaurante') x-cloak @endif :disabled="type !== 'restaurante'" class="space-y-6 bg-louca p-5 sm:p-6">
                <legend class="float-left mb-4 w-full font-cartaz text-2xl text-coentro">Ficha do restaurante</legend>
                @php($venue = $post->exists ? $post->venue : null)
                <div class="clear-both grid gap-5 sm:grid-cols-2">
                    <x-campo name="venue[name]" label="Nome do restaurante" :value="$venue?->name" required maxlength="120" />
                    <x-campo name="venue[cuisine]" label="Cozinha" :value="$venue?->cuisine" required maxlength="80" />
                    <x-campo name="venue[neighborhood]" label="Bairro" :value="$venue?->neighborhood" required maxlength="80" />
                    <x-campo name="venue[city]" label="Cidade" :value="$venue?->city" required maxlength="80" />
                    <div>
                        <label for="preco" class="rotulo">Faixa de preço</label>
                        <select id="preco" name="venue[price_level]" class="campo">@foreach (Venue::PRICES as $level => $label)<option value="{{ $level }}" @selected((int) old('venue.price_level', $venue?->price_level) === $level)>{{ ucfirst($label) }}</option>@endforeach</select>
                    </div>
                    <x-campo name="venue[hours]" label="Horário" :value="$venue?->hours" required maxlength="160" />
                </div>
                <x-campo name="venue[must_order]" label="O que pedir" rows="3" :value="$venue?->must_order" required help="Um item por linha." />
            </fieldset>

            <div x-data="markdown">
                <label for="texto" class="rotulo">Texto</label>
                <div class="flex flex-wrap gap-1 rounded-t-md border-2 border-b-0 border-louca-escuro bg-louca p-1.5" role="group" aria-label="Formatação">
                    @foreach ([['Negrito', "wrap('**', '**', 'texto')"], ['Itálico', "wrap('*', '*', 'texto')"], ['Subtítulo', "prefix('## ')"], ['Lista', "prefix('- ')"], ['Destaque', "prefix('> ')"], ['Link', "wrap('[', '](https://)', 'texto do link')"]] as [$label, $action])
                        <button type="button" class="min-h-10 rounded px-3 font-semibold hover:bg-white" @click="{{ $action }}">{{ $label }}</button>
                    @endforeach
                </div>
                <textarea id="texto" name="body" x-ref="text" rows="16" required class="campo rounded-t-none leading-relaxed">{{ old('body', $post->body) }}</textarea>
                @error('body')<p class="mt-1.5 font-semibold text-beterraba">{{ $message }}</p>@enderror
            </div>

            <fieldset>
                <legend class="font-cartaz text-2xl text-coentro">Capa</legend>
                <div class="mt-4 grid gap-6 sm:grid-cols-[11rem_1fr]">
                    <div class="toalha flex aspect-square items-center justify-center overflow-hidden" :class="'toalha-' + cloth"><img src="/img/pratos/{{ $dish }}.svg" :src="'/img/pratos/' + dish + '.svg'" alt="" class="w-[86%]"></div>
                    <div class="space-y-4">
                        <div role="radiogroup" aria-label="Toalha" class="flex flex-wrap gap-2">
                            @foreach (config('coentro.cloths') as $key => $label)
                                <label class="cursor-pointer rounded border-4 border-transparent focus-within:ring-4 focus-within:ring-anil has-[:checked]:border-tinta"><input type="radio" class="sr-only" name="cloth" value="{{ $key }}" x-model="cloth" @checked($cloth === $key)><span class="sr-only">{{ $label }}</span><span class="toalha toalha-{{ $key }} block h-11 w-16" style="--p: 22px" title="{{ $label }}"></span></label>
                            @endforeach
                        </div>
                        <div role="radiogroup" aria-label="Prato" class="flex flex-wrap gap-2">
                            @foreach (config('coentro.dishes') as $key => $label)
                                <label class="cursor-pointer rounded-full border-4 border-transparent focus-within:ring-4 focus-within:ring-anil has-[:checked]:border-beterraba" title="{{ $label }}"><input type="radio" class="sr-only" name="dish" value="{{ $key }}" x-model="dish" @checked($dish === $key)><span class="sr-only">{{ $label }}</span><img src="/img/pratos/{{ $key }}.svg" alt="" class="h-14 w-14"></label>
                            @endforeach
                        </div>
                    </div>
                </div>
                @if (config('coentro.demo'))
                    <p class="ajuda">O envio de fotos próprias fica desligado na demonstração.</p>
                @else
                    <div class="mt-6 grid gap-5 sm:grid-cols-2">
                        <x-campo name="photo" type="file" accept="image/jpeg,image/png,image/webp" label="Ou envie uma foto" help="JPG, PNG ou WebP, até 4 MB. Ela substitui a ilustração." />
                        <x-campo name="photo_alt" label="Descrição da foto" :value="$post->photo_alt" maxlength="200" help="Para quem usa leitor de tela." />
                    </div>
                    @if ($post->photo)<label class="mt-4 flex items-center gap-2"><input type="checkbox" name="remove_photo" value="1" class="rounded text-coentro"> Tirar a foto atual e voltar à ilustração</label>@endif
                @endif
            </fieldset>

            <details class="border-t-2 border-louca pt-5" @if ($errors->hasAny(['meta_title', 'meta_description'])) open @endif>
                <summary class="cursor-pointer font-semibold">Ajustar como aparece no Google (opcional)</summary>
                <div class="mt-5 space-y-5">
                    <x-campo name="meta_title" label="Título para buscadores" :value="$post->meta_title" maxlength="70" help="Se ficar vazio, usamos o título da matéria." />
                    <x-campo name="meta_description" label="Descrição para buscadores" rows="2" :value="$post->meta_description" maxlength="160" help="Se ficar vazio, usamos o resumo." />
                </div>
            </details>

            <div class="sticky bottom-0 flex flex-wrap gap-3 border-t-2 border-louca bg-white py-4">
                <button class="btn-verde">{{ $post->exists ? 'Salvar alterações' : 'Salvar rascunho' }}</button>
                <button class="btn-linha" name="next" value="preview">Salvar e ver prévia</button>
            </div>
        </form>

        <aside class="space-y-8">
            @if (! $post->exists)
                <div class="bg-louca p-5"><h2 class="font-cartaz text-xl text-coentro">Como funciona</h2><p class="mt-2">Salve o rascunho quantas vezes quiser. Quando estiver pronto, envie para revisão. A matéria só vai ao ar depois que a edição publica.</p></div>
            @else
                <div class="space-y-5 bg-louca p-5">
                    <h2 class="font-cartaz text-xl text-coentro">Próximo passo</h2>
                    @can('submit', $post)
                        <form action="{{ route('painel.posts.submit', $post) }}" method="post">@csrf
                            <p class="mb-3">Salve as alterações antes de enviar.</p>
                            <button class="btn-rosa w-full">Enviar para revisão</button>
                        </form>
                    @endcan
                    @can('review', $post)
                        @if ($post->status === PostStatus::Published)
                            <p>{{ $post->isScheduled() ? 'Entra no ar em' : 'No ar desde' }} {{ $post->published_at->timezone('America/Sao_Paulo')->isoFormat('D [de] MMMM, HH:mm') }}.</p>
                            <form action="{{ route('painel.posts.unpublish', $post) }}" method="post">@csrf<button class="btn-linha w-full">Tirar do ar</button></form>
                        @else
                            <form action="{{ route('painel.posts.publish', $post) }}" method="post" class="space-y-3">@csrf
                                <x-campo name="published_at" type="datetime-local" label="Data e hora" help="Deixe vazio para publicar agora." />
                                <button class="btn-rosa w-full">Publicar</button>
                            </form>
                            @if ($post->status === PostStatus::InReview)
                                <form action="{{ route('painel.posts.changes', $post) }}" method="post" class="space-y-3 border-t-2 border-louca-escuro pt-5">@csrf
                                    <x-campo name="note" label="Recado para quem escreveu" rows="4" required maxlength="2000" />
                                    <button class="btn-linha w-full">Pedir ajustes</button>
                                </form>
                            @endif
                        @endif
                    @endcan
                </div>
                @if ($notes->isNotEmpty())
                    <div>
                        <h2 class="font-cartaz text-xl text-coentro">Histórico</h2>
                        <ul class="mt-3 space-y-4">
                            @foreach ($notes as $note)
                                <li><p class="font-semibold">{{ $note->status->label() }}</p><p class="text-sm text-tinta/75">{{ $note->user->name }}, {{ $note->created_at->diffForHumans() }}</p>@if ($note->body)<p class="mt-1 whitespace-pre-line bg-milho p-3">{{ $note->body }}</p>@endif</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @can('delete', $post)
                    <details><summary class="cursor-pointer font-semibold text-beterraba">Excluir matéria</summary>
                        <form action="{{ route('painel.posts.destroy', $post) }}" method="post" class="mt-3">@csrf @method('delete')<p class="mb-3">Os comentários também são apagados. Não dá para desfazer.</p><button class="btn-rosa">Excluir de vez</button></form>
                    </details>
                @endcan
            @endif
        </aside>
    </div>
</x-painel>
