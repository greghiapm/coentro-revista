<?php

namespace Database\Seeders;

use App\Enums\PostStatus;
use App\Enums\PostType;
use App\Models\Category;
use App\Models\Post;
use App\Models\Subscriber;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/** Conteúdo de demonstração. Pessoas e restaurantes são fictícios. */
class DatabaseSeeder extends Seeder
{
    /** @var array<string, User> */
    private array $team = [];

    public function run(): void
    {
        $this->team();
        $this->categories();

        foreach (['receitas' => PostType::Recipe, 'restaurantes' => PostType::Venue, 'reportagens' => PostType::Story] as $file => $type) {
            foreach (require __DIR__."/content/{$file}.php" as $item) {
                $this->post($type, $item);
            }
        }
        foreach (require __DIR__.'/content/em-andamento.php' as $item) {
            $this->post(isset($item['recipe']) ? PostType::Recipe : PostType::Story, $item);
        }

        $this->comments();

        foreach (['leitora@example.com', 'leitor@example.com', 'cozinha@example.com'] as $email) {
            Subscriber::create(['email' => $email])->forceFill(['confirmed_at' => now()])->save();
        }
    }

    private function team(): void
    {
        $people = [
            'rosa' => ['admin', 'Rosa Meireles', 'Cuida do site e da equipe', 'Curitiba', 'ovo', 'Organiza o calendário, a equipe e tudo o que não aparece na página.'],
            'helena' => ['editor', 'Helena Prado', 'Editora, escreve sobre ingredientes', 'Recife', 'coentro', 'Edita a revista e testa cada receita antes de ela sair. Defende o coentro em qualquer discussão de mesa.'],
            'jandira' => ['autor', 'Jandira Nogueira', 'Cozinha do litoral', 'Vitória', 'pimenta', 'Aprendeu a escolher peixe com a avó, na beira da praia. Escreve sobre moquecas, caldos e tudo o que leva dendê.'],
            'tomas' => ['autor', 'Tomás Arruda', 'Forno, café e boteco', 'Belo Horizonte', 'limao', 'Assa pão de queijo toda semana e anota o que muda. Nas horas vagas, visita bares em ladeiras.'],
            'caio' => ['autor', 'Caio Bittencourt', 'Feira, legumes e almoço', 'São Paulo', 'quiabo', 'Vai à feira aos sábados e pergunta mais do que compra. Escreve sobre legumes, farinhas e pratos feitos.'],
        ];

        // Senha das contas de exemplo fora do modo demonstração: "coentro-demo".
        // No modo demonstração ela é aleatória, e a entrada é pelos botões.
        $password = config('coentro.demo') ? Str::random(40) : 'coentro-demo';

        foreach ($people as $key => [$role, $name, $headline, $city, $avatar, $bio]) {
            $user = new User(compact('name', 'headline', 'city', 'avatar', 'bio', 'password') + ['email' => "{$key}@coentro.example"]);
            $user->forceFill(['role' => $role])->save();
            $this->team[$key] = $user;
        }
    }

    private function categories(): void
    {
        foreach ([
            'Comida de panela' => 'Arroz, feijão, ensopados e o que mais sustenta o almoço.',
            'Peixes e frutos do mar' => 'Do litoral para a panela, com e sem dendê.',
            'Café da tarde' => 'Pães, bolos e biscoitos para acompanhar o café.',
            'Legumes e saladas' => 'A parte colorida do prato.',
            'Doces' => 'Sobremesas de colher, de forno e de festa.',
            'Petiscos' => 'Para comer com a mão e conversar.',
            'Ingredientes' => 'O que é, como escolher e como guardar.',
        ] as $name => $description) {
            Category::create(compact('name', 'description'));
        }
    }

    /** @param array<string, mixed> $item */
    private function post(PostType $type, array $item): void
    {
        $status = PostStatus::from($item['status'] ?? 'publicado');
        $date = isset($item['days']) ? $this->publishedAt($item['days']) : now()->subHours(3);

        $post = (new Post)->forceFill([
            'user_id' => $this->team[$item['author']]->id,
            'category_id' => Category::where('name', $item['category'])->value('id'),
            'type' => $type,
            'status' => $status,
            'published_at' => $status === PostStatus::Published ? $date : null,
            'created_at' => $date,
            'updated_at' => $date,
        ] + collect($item)->only(['title', 'excerpt', 'body', 'dish', 'cloth'])->all());
        $post->save();

        $post->tags()->sync(Tag::idsFromText($item['tags']));
        if (isset($item['recipe'])) {
            $post->recipe()->create($item['recipe']);
        }
        if (isset($item['venue'])) {
            $post->venue()->create($item['venue']);
        }
        if (isset($item['note'])) {
            $post->reviewNotes()->create(['user_id' => $this->team['helena']->id, 'status' => $status, 'body' => $item['note']]);
        }
        $post->refreshSearchIndex();
    }

    private function publishedAt(int $days): Carbon
    {
        $date = now('America/Sao_Paulo')->subDays($days)->setTime(9, 0)->utc();

        return $date->isFuture() ? now()->subMinutes(10) : $date;
    }

    private function comments(): void
    {
        $comments = [
            ['moqueca', 'Leitora de exemplo', 'Posso trocar o leite de coco de garrafa pelo caseiro? A quantidade muda?', 'aprovado'],
            ['pao-de-queijo', 'Leitor de exemplo', 'Congelei metade da massa e assei uma semana depois. Usei os cinco minutos a mais e deu certo.', 'aprovado'],
            ['coentro-e-sabao', 'Leitor de exemplo', 'Aqui em casa somos três a favor e um contra. A tigelinha à parte já é lei.', 'aprovado'],
            ['coentro-e-sabao', 'Leitora de exemplo', 'E o talo? Também dá para usar ou só as folhas?', 'pendente'],
            ['pudim', 'Leitora de exemplo', 'Forma de 22 cm serve? O tempo de forno continua o mesmo?', 'pendente'],
        ];

        foreach ($comments as [$dish, $name, $body, $status]) {
            Post::live()->where('dish', $dish)->firstOrFail()->comments()
                ->make(['name' => $name, 'email' => 'exemplo@example.com', 'body' => $body])
                ->forceFill(['status' => $status])->save();
        }
    }
}
