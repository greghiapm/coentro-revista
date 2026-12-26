<?php

namespace App\Models;

use App\Enums\Role;
use App\Support\Slug;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// "role" fica fora da atribuição em massa de propósito: só a administração muda.
#[Fillable(['name', 'email', 'password', 'headline', 'bio', 'city', 'avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $attributes = ['role' => 'autor', 'avatar' => 'coentro'];

    protected static function booted(): void
    {
        static::creating(fn (User $user) => $user->slug ??= Slug::unique($user, $user->name));
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
        ];
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === Role::Admin;
    }

    /** Edição e administração revisam e publicam. */
    public function canReview(): bool
    {
        return $this->role !== Role::Author;
    }

    public function firstName(): string
    {
        return strtok($this->name, ' ');
    }
}
