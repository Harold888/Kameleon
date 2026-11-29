<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Task> */
class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'assigned_to' => User::factory(),
            'title' => fake()->randomElement([
                'Diseñar el modelo de base de datos',
                'Configurar el pipeline de CI',
                'Implementar el login con JWT',
                'Revisar los permisos por rol',
                'Corregir el error de paginación',
                'Escribir pruebas del módulo de tareas',
                'Optimizar consultas del dashboard',
                'Actualizar la documentación de la API',
                'Maquetar la vista de proyectos',
                'Integrar las notificaciones por correo',
                'Validar formularios en el frontend',
                'Preparar la demo para el cliente',
            ]),
            'description' => fake()->optional()->sentence(15),
            'status' => fake()->randomElement(TaskStatus::cases()),
            'priority' => fake()->randomElement(TaskPriority::cases()),
            'due_date' => fake()->optional(0.8)->dateTimeBetween('-5 days', '+20 days'),
            'completed_at' => fn (array $attributes) => $attributes['status'] === TaskStatus::Completed
                ? now()->subDays(fake()->numberBetween(1, 10))
                : null,
        ];
    }

    public function dueSoon(): static
    {
        return $this->state(fn (): array => [
            'status' => TaskStatus::InProgress,
            'due_date' => now()->addDays(fake()->numberBetween(1, 3)),
        ]);
    }
}