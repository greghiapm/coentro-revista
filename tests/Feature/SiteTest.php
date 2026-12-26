<?php

namespace Tests\Feature;

use App\Enums\CommentStatus;
use App\Enums\PostStatus;
use App\Mail\ConfirmSubscription;
use App\Models\Post;
use App\Models\Subscriber;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_public_page_opens_with_the_demo_content(): void
    {
        $this->seed(DatabaseSeeder::class);

        $urls = ['/', '/receitas', '/receitas?tempo=30', '/restaurantes', '/reportagens', '/autores', '/autores/jandira-nogueira',
            '/categorias/doces', '/assuntos/peixe', '/busca', '/busca?q=queijo', '/sitemap.xml', '/feed.xml', '/robots.txt', '/entrar'];
        foreach ([...$urls, ...Post::live()->get()->map->url()] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_drafts_and_scheduled_posts_stay_hidden(): void
    {
        $draft = Post::factory()->create();
        $scheduled = Post::factory()->create(['status' => PostStatus::Published, 'published_at' => now()->addDay()]);

        foreach ([$draft, $scheduled] as $post) {
            $this->get($post->url())->assertNotFound();
            $this->get('/reportagens')->assertDontSee($post->title);
            $this->get('/sitemap.xml')->assertDontSee($post->slug);
        }

        $this->travel(2)->days();
        $this->get($scheduled->url())->assertOk();
    }

    public function test_search_ignores_accents(): void
    {
        $post = Post::factory()->published()->create(['title' => 'Pão de queijo']);
        $post->refreshSearchIndex();

        $this->get('/busca?q=PAO')->assertSee('Pão de queijo');
        $this->get('/busca?q=pudim')->assertSee('Nada encontrado');
    }

    public function test_html_typed_in_a_post_is_not_executed(): void
    {
        $post = Post::factory()->published()->create(['title' => '</script><b>x', 'body' => '<script>alert(1)</script> [link](javascript:alert(2))']);

        $this->get($post->url())->assertOk()
            ->assertDontSee('<script>alert(1)', false)
            ->assertDontSee('javascript:alert(2)', false)
            ->assertDontSee('</script><b>x', false);
    }

    public function test_comments_wait_for_approval(): void
    {
        $post = Post::factory()->published()->create();

        $this->post("/materias/{$post->id}/comentarios", ['name' => 'Bia', 'email' => 'bia@example.com', 'body' => 'Ficou ótimo aqui em casa'])->assertRedirect();
        $this->get($post->url())->assertDontSee('Ficou ótimo');

        $post->comments()->first()->forceFill(['status' => CommentStatus::Approved])->save();
        $this->get($post->url())->assertSee('Ficou ótimo')->assertDontSee('bia@example.com');
    }

    public function test_robots_that_fill_the_hidden_field_are_ignored(): void
    {
        $post = Post::factory()->published()->create();

        $this->post("/materias/{$post->id}/comentarios", ['name' => 'Robô', 'email' => 'a@example.com', 'body' => 'compre já', 'website' => 'x'])->assertRedirect();

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_newsletter_needs_confirmation_and_can_be_cancelled(): void
    {
        Mail::fake();
        $this->post('/newsletter', ['email' => 'Lia@example.com'])->assertSessionHas('newsletter');
        Mail::assertQueued(ConfirmSubscription::class);

        $subscriber = Subscriber::sole();
        $this->assertSame('lia@example.com', $subscriber->email);
        $this->assertFalse($subscriber->isActive());

        $this->get(route('newsletter.confirm', $subscriber->token))->assertOk();
        $this->assertTrue($subscriber->refresh()->isActive());

        // Abrir o link não cancela sozinho: leitores de e-mail abrem links por conta própria.
        $this->get(route('newsletter.unsubscribe', $subscriber->token))->assertOk();
        $this->assertTrue($subscriber->refresh()->isActive());

        $this->post(route('newsletter.destroy', $subscriber->token))->assertOk();
        $this->assertFalse($subscriber->refresh()->isActive());
    }
}
