<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Comment> */
class CommentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'task_id' => Task::factory(),
            'user_id' => User::factory(),
            'body' => fake()->randomElement([
                'Ya empecé con esto, mañana subo avances.',
                'Tengo una duda sobre el alcance, ¿lo revisamos?',
                'Listo para revisión.',
                'Encontré un bloqueo con el entorno de pruebas.',
                'Buen trabajo, solo faltan unos ajustes menores.',
            ]),
        ];
    }
}