<?php

namespace App\Models;

use App\Enums\CommentStatus;
use App\Enums\PostStatus;
use App\Enums\PostType;
use App\Support\Slug;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

#[Fillable(['category_id', 'type', 'title', 'excerpt', 'body', 'dish', 'cloth', 'photo_alt', 'meta_title', 'meta_description'])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    protected $attributes = ['status' => 'rascunho', 'views' => 0];

    protected static function booted(): void
    {
        static::creating(fn (Post $post) => $post->slug ??= Slug::unique($post, $post->title));
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'type' => PostType::class,
            'status' => PostStatus::class,
            'published_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function recipe(): HasOne
    {
        return $this->hasOne(Recipe::class);
    }

    public function venue(): HasOne
    {
        return $this->hasOne(Venue::class);
    }

    public function reviewNotes(): HasMany
    {
        return $this->hasMany(ReviewNote::class)->latest('id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function approvedComments(): HasMany
    {
        return $this->comments()->where('status', CommentStatus::Approved)->oldest();
    }

    /** O que o leitor pode ver: publicado e com data que já chegou. */
    public function scopeLive(Builder $query): void
    {
        $query->where('status', PostStatus::Published)->where('published_at', '<=', now());
    }

    public function scopeSearch(Builder $query, string $terms): void
    {
        foreach (array_slice(preg_split('/\s+/', self::plain($terms)), 0, 6) as $word) {
            $query->where('search_index', 'like', '%'.str_replace(['%', '_', '\\'], '', $word).'%');
        }
    }

    /**
     * Texto sem acentos e em minúsculas, para "pao" achar "pão" em qualquer banco.
     * Deve ser chamado depois de salvar a matéria com tags e ficha.
     */
    public function refreshSearchIndex(): void
    {
        $this->load(['tags', 'recipe', 'venue', 'category', 'author']);

        $this->search_index = self::plain(implode(' ', [
            $this->title, $this->excerpt, $this->body, $this->category->name, $this->author->name,
            $this->tags->pluck('name')->implode(' '),
            $this->recipe?->ingredients,
            $this->venue ? "{$this->venue->name} {$this->venue->cuisine} {$this->venue->neighborhood} {$this->venue->city}" : '',
        ]));
        $this->saveQuietly();
    }

    private static function plain(string $text): string
    {
        return trim(Str::lower(Str::ascii($text)));
    }

    public function isLive(): bool
    {
        return $this->status === PostStatus::Published && $this->published_at?->lte(now());
    }

    public function isScheduled(): bool
    {
        return $this->status === PostStatus::Published && $this->published_at?->isFuture();
    }

    public function statusLabel(): string
    {
        return $this->isScheduled() ? 'Agendada' : $this->status->label();
    }

    public function url(): string
    {
        return route('posts.show', [$this->type->path(), $this->slug]);
    }

    public function photoUrl(): ?string
    {
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }

    public function coverAlt(): string
    {
        return $this->photo ? (string) $this->photo_alt : config("coentro.dishes.{$this->dish}", '');
    }

    /** Imagem absoluta para redes sociais (as ilustrações têm versão em PNG). */
    public function socialImage(): string
    {
        return url($this->photoUrl() ?? "/img/social/{$this->dish}.png");
    }

    /** Markdown sem HTML bruto nem links perigosos: o texto vem de vários autores. */
    public function bodyHtml(): HtmlString
    {
        return new HtmlString(Str::markdown($this->body, ['html_input' => 'strip', 'allow_unsafe_links' => false]));
    }

    public function readingMinutes(): int
    {
        return max(1, (int) round(count(preg_split('/\s+/u', $this->body)) / 200));
    }
}
