<?php

namespace Database\Factories;

use App\Enums\CommentStatus;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    /**
     * @var array<int, string>
     */
    private array $bodies = [
        'Спасибо за статью, многое взял для себя.',
        'Особенно полезен раздел про планирование публикаций.',
        'А как вы поступаете, если материал устарел ещё до публикации?',
        'Хорошая структура, текст читается легко.',
        'Согласен с выводами: регулярность важнее идеального текста.',
        'Добавьте, пожалуйста, пример недельного плана.',
        'Спасибо, теперь понятнее, как выстроить процесс.',
        'Интересный подход, попробую применить у себя.',
        'Не хватает конкретных примеров, но направление верное.',
        'Отличная заметка, жду продолжения.',
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'post_id' => Post::factory()->published(),
            'author_name' => fake()->name(),
            'author_email' => fake()->safeEmail(),
            'body' => fake()->randomElement($this->bodies),
            'status' => CommentStatus::Pending,
            'moderated_at' => null,
            'moderated_by' => null,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => CommentStatus::Approved,
            'moderated_at' => now(),
            'moderated_by' => User::factory()->admin(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => CommentStatus::Rejected,
            'moderated_at' => now(),
            'moderated_by' => User::factory()->admin(),
        ]);
    }
}
