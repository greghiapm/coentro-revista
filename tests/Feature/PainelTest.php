<?php

namespace Tests\Feature;

use App\Enums\PostStatus;
use App\Enums\Role;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PainelTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, mixed> */
    private function recipeForm(array $changes = []): array
    {
        return array_replace_recursive([
            'type' => 'receita', 'category_id' => Category::firstOrCreate(['name' => 'Doces'])->id, 'title' => 'Doce de abóbora', 'excerpt' => 'Com cravo.',
            'body' => 'Texto', 'tags' => 'abóbora, Abobora, doce', 'dish' => 'pudim', 'cloth' => 'rosa',
            'recipe' => ['prep_minutes' => 10, 'cook_minutes' => 40, 'servings' => 4, 'difficulty' => 'Fácil', 'ingredients' => "1 1/2 xícara de açúcar\n1 kg de abóbora\nCravo a gosto", 'steps' => "Misture\nCozinhe"],
        ], $changes);
    }

    public function test_the_panel_pages_open_for_each_role(): void
    {
        $this->seed(DatabaseSeeder::class);
        $all = ['/painel', '/painel/materias', '/painel/materias/nova', '/painel/perfil'];
        $review = ['/painel/comentarios', '/painel/categorias'];
        $admin = ['/painel/inscritos', '/painel/equipe', '/painel/inscritos/exportar'];

        $this->get('/painel')->assertRedirect('/entrar');

        foreach ([['autor', $all, [...$review, ...$admin]], ['editor', [...$all, ...$review], $admin], ['admin', [...$all, ...$review, ...$admin], []]] as [$role, $open, $closed]) {
            $this->actingAs(User::where('role', $role)->first());
            foreach ($open as $url) {
                $this->get($url)->assertOk();
            }
            foreach ($closed as $url) {
                $this->get($url)->assertForbidden();
            }
        }
        foreach (Post::all() as $post) {
            $this->get("/painel/materias/{$post->id}/editar")->assertOk();
            $this->get("/painel/materias/{$post->id}/previa")->assertOk();
        }
    }

    public function test_a_post_goes_from_draft_to_published_through_review(): void
    {
        $author = User::factory()->create();
        $editor = User::factory()->editor()->create();

        $this->actingAs($author)->post('/painel/materias', $this->recipeForm())->assertSessionHasNoErrors();
        $post = Post::sole();
        $this->assertSame(PostStatus::Draft, $post->status);
        $this->assertCount(2, $post->tags);
        $this->assertSame(1.5, $post->recipe->ingredientList()[0]['amount']);
        $this->assertNull($post->recipe->ingredientList()[2]['amount']);

        // Quem escreve não publica.
        $this->post("/painel/materias/{$post->id}/publicar")->assertForbidden();
        $this->post("/painel/materias/{$post->id}/enviar")->assertRedirect();

        // Na revisão, quem escreveu não altera mais.
        $this->put("/painel/materias/{$post->id}", $this->recipeForm(['title' => 'Outro']))->assertForbidden();
        $this->get("/painel/materias/{$post->id}/editar")->assertRedirect("/painel/materias/{$post->id}/previa");

        $this->actingAs($editor)->post("/painel/materias/{$post->id}/ajustes", [])->assertSessionHasErrors('note');
        $this->post("/painel/materias/{$post->id}/ajustes", ['note' => 'Falta o tempo de geladeira.'])->assertRedirect();

        $this->actingAs($author)->get('/painel')->assertSee('Falta o tempo de geladeira.');
        $this->put("/painel/materias/{$post->id}", $this->recipeForm(['title' => 'Doce de abóbora com cravo']))->assertSessionHasNoErrors();
        $this->post("/painel/materias/{$post->id}/enviar")->assertRedirect();

        $this->actingAs($editor)->post("/painel/materias/{$post->id}/publicar")->assertRedirect();
        $this->get($post->refresh()->url())->assertOk()->assertSee('Doce de abóbora com cravo');

        $this->post("/painel/materias/{$post->id}/retirar")->assertRedirect();
        $this->get($post->url())->assertNotFound();
    }

    public function test_the_schedule_uses_brasilia_time(): void
    {
        $post = Post::factory()->status(PostStatus::InReview)->create();

        $this->actingAs(User::factory()->editor()->create())->post("/painel/materias/{$post->id}/publicar", ['published_at' => '2030-01-10T09:00']);

        $this->assertSame('2030-01-10 12:00', $post->refresh()->published_at->format('Y-m-d H:i'));
        $this->assertTrue($post->isScheduled());
    }

    public function test_authors_cannot_touch_the_work_of_others(): void
    {
        $post = Post::factory()->create();

        $this->actingAs(User::factory()->create());
        $this->get("/painel/materias/{$post->id}/previa")->assertForbidden();
        $this->put("/painel/materias/{$post->id}", $this->recipeForm())->assertForbidden();
        $this->delete("/painel/materias/{$post->id}")->assertForbidden();
        $this->get('/painel/materias')->assertDontSee($post->title);
    }

    public function test_the_form_requires_the_fields_of_the_chosen_type(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/painel/materias', ['recipe' => null] + $this->recipeForm())->assertSessionHasErrors('recipe.ingredients');
        $this->post('/painel/materias', ['type' => 'restaurante'] + $this->recipeForm())->assertSessionHasErrors('venue.name');
        $this->post('/painel/materias', ['type' => 'reportagem'] + $this->recipeForm())->assertSessionHasNoErrors();
    }

    public function test_photo_upload_replaces_and_removes_the_file(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $this->post('/painel/materias', $this->recipeForm() + ['photo' => UploadedFile::fake()->create('x.php', 10)])->assertSessionHasErrors('photo');
        $this->post('/painel/materias', $this->recipeForm() + ['photo' => UploadedFile::fake()->image('a.jpg', 800, 600), 'photo_alt' => 'Doce no tacho'])->assertSessionHasNoErrors();
        $post = Post::sole();
        Storage::disk('public')->assertExists($first = $post->photo);

        $this->put("/painel/materias/{$post->id}", $this->recipeForm() + ['remove_photo' => 1]);
        Storage::disk('public')->assertMissing($first);
        $this->assertNull($post->refresh()->photo);
    }

    public function test_role_cannot_be_changed_through_the_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/painel/perfil', ['name' => 'Novo nome', 'email' => $user->email, 'avatar' => 'limao', 'role' => 'admin'])->assertSessionHasNoErrors();

        $this->assertSame('Novo nome', $user->refresh()->name);
        $this->assertSame(Role::Author, $user->role);
    }

    public function test_admin_manages_the_team(): void
    {
        $this->actingAs($admin = User::factory()->admin()->create());

        $this->post('/painel/equipe', ['name' => 'Lia', 'email' => 'lia@example.com', 'password' => 'segredo-longo', 'role' => 'editor'])->assertSessionHasNoErrors();
        $lia = User::where('email', 'lia@example.com')->sole();
        $this->assertSame(Role::Editor, $lia->role);

        $this->put("/painel/equipe/{$admin->id}", ['role' => 'autor'])->assertSessionHas('warning');
        $this->delete("/painel/equipe/{$lia->id}");
        $this->assertModelMissing($lia);
    }

    public function test_password_change_requires_the_current_one(): void
    {
        $this->actingAs(User::factory()->create());
        $new = ['password' => 'outra-senha-1', 'password_confirmation' => 'outra-senha-1'];

        $this->put('/painel/perfil/senha', $new + ['current_password' => 'errada'])->assertSessionHasErrorsIn('password', 'current_password');
        $this->put('/painel/perfil/senha', $new + ['current_password' => 'password'])->assertSessionHasNoErrors();
    }

    public function test_demo_mode_opens_the_panel_and_protects_accounts(): void
    {
        $this->post('/demo/entrar/admin')->assertNotFound();

        config(['coentro.demo' => true]);
        $admin = User::factory()->admin()->create();
        $this->post('/demo/entrar/admin')->assertRedirect('/painel');
        $this->assertAuthenticatedAs($admin);

        $this->put('/painel/perfil', ['name' => 'Invasor'])->assertSessionHas('warning');
        $this->post('/painel/equipe', [])->assertSessionHas('warning');
        $this->post('/painel/materias', $this->recipeForm() + ['photo' => UploadedFile::fake()->image('a.jpg'), 'photo_alt' => 'x'])->assertSessionHasErrors('photo');
    }
}
