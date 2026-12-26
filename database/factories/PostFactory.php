<?php

namespace Database\Factories;

use App\Enums\PostStatus;
use App\Enums\PostType;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Post> */
class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => fn () => Category::create(['name' => fake()->unique()->word()])->id,
            'type' => PostType::Story,
            'title' => rtrim(fake()->sentence(4), '.'),
            'excerpt' => fake()->sentence(),
            'body' => fake()->paragraph(),
            'dish' => 'moqueca',
            'cloth' => 'verde',
        ];
    }

    public function status(PostStatus $status): static
    {
        return $this->state(['status' => $status]);
    }

    public function published(): static
    {
        return $this->state(['status' => PostStatus::Published, 'published_at' => now()->subDay()]);
    }
}
