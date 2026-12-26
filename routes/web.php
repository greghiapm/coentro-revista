<?php

use App\Enums\PostType;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DemoLoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Painel;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SubscriberController;
use App\Http\Middleware\BlockInDemo;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/busca', [PostController::class, 'search'])->name('search');
Route::get('/categorias/{category:slug}', [PostController::class, 'category'])->name('categories.show');
Route::get('/assuntos/{tag:slug}', [PostController::class, 'tag'])->name('tags.show');
Route::get('/autores', [AuthorController::class, 'index'])->name('authors.index');
Route::get('/autores/{author:slug}', [AuthorController::class, 'show'])->name('authors.show');

Route::post('/materias/{post}/comentarios', [CommentController::class, 'store'])->middleware('throttle:5,1')->name('comments.store');
Route::post('/newsletter', [SubscriberController::class, 'store'])->middleware('throttle:5,1')->name('newsletter.store');
Route::get('/newsletter/confirmar/{token}', [SubscriberController::class, 'confirm'])->name('newsletter.confirm');
Route::get('/newsletter/cancelar/{token}', [SubscriberController::class, 'unsubscribe'])->name('newsletter.unsubscribe');
Route::post('/newsletter/cancelar/{token}', [SubscriberController::class, 'destroy'])->name('newsletter.destroy');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/feed.xml', [SeoController::class, 'feed'])->name('feed');
Route::get('/robots.txt', [SeoController::class, 'robots']);

Route::post('/demo/entrar/{role}', DemoLoginController::class)->middleware('throttle:20,1')->name('demo.login');

require __DIR__.'/auth.php';

Route::middleware('auth')->prefix('painel')->group(function () {
    Route::get('/', Painel\DashboardController::class)->name('painel');

    Route::name('painel.')->group(function () {
        Route::resource('materias', Painel\PostController::class)
            ->parameters(['materias' => 'post'])->names('posts')->except('show');
        Route::get('materias/{post}/previa', [Painel\PostController::class, 'preview'])->name('posts.preview');
        Route::post('materias/{post}/enviar', [Painel\ReviewController::class, 'submit'])->name('posts.submit');
        Route::post('materias/{post}/ajustes', [Painel\ReviewController::class, 'requestChanges'])->name('posts.changes');
        Route::post('materias/{post}/publicar', [Painel\ReviewController::class, 'publish'])->name('posts.publish');
        Route::post('materias/{post}/retirar', [Painel\ReviewController::class, 'unpublish'])->name('posts.unpublish');

        Route::get('perfil', [Painel\ProfileController::class, 'edit'])->name('profile.edit');
        Route::middleware(BlockInDemo::class)->group(function () {
            Route::put('perfil', [Painel\ProfileController::class, 'update'])->name('profile.update');
            Route::put('perfil/senha', [Painel\ProfileController::class, 'password'])->name('profile.password');
        });

        Route::middleware('can:review')->group(function () {
            Route::resource('comentarios', Painel\CommentController::class)
                ->parameters(['comentarios' => 'comment'])->names('comments')->only(['index', 'update', 'destroy']);
            Route::resource('categorias', Painel\CategoryController::class)
                ->parameters(['categorias' => 'category'])->names('categories')->only(['index', 'store', 'update', 'destroy']);
        });

        Route::middleware('can:admin')->group(function () {
            Route::get('inscritos', [Painel\SubscriberController::class, 'index'])->name('subscribers.index');
            Route::get('inscritos/exportar', [Painel\SubscriberController::class, 'export'])->name('subscribers.export');
            Route::get('equipe', [Painel\UserController::class, 'index'])->name('users.index');
            Route::middleware(BlockInDemo::class)->group(function () {
                Route::post('equipe', [Painel\UserController::class, 'store'])->name('users.store');
                Route::put('equipe/{user}', [Painel\UserController::class, 'update'])->name('users.update');
                Route::delete('equipe/{user}', [Painel\UserController::class, 'destroy'])->name('users.destroy');
            });
        });
    });
});

// Por último, porque a primeira parte do endereço é variável.
$sections = implode('|', array_map(fn (PostType $type) => $type->path(), PostType::cases()));
Route::get('/{section}', [PostController::class, 'index'])->where('section', $sections)->name('posts.index');
Route::get('/{section}/{slug}', [PostController::class, 'show'])->where('section', $sections)->name('posts.show');
