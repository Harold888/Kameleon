<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Project> */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Portal de clientes',
                'App móvil de nómina',
                'Migración a la nube',
                'Rediseño del sitio web',
                'Sistema de inventarios',
            ]),
            'description' => fake()->sentence(12),
            'status' => ProjectStatus::Active,
            'owner_id' => User::factory()->admin(),
        ];
    }

    public function archived(): static
    {
        return $this->state(fn (): array => ['status' => ProjectStatus::Archived]);
    }
}