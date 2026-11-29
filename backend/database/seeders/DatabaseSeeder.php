<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Laura Gómez',
            'email' => 'admin@kameleon.test',
        ]);

        $members = collect([
            User::factory()->create(['name' => 'Ana Martínez', 'email' => 'ana@kameleon.test']),
            User::factory()->create(['name' => 'Luis Rodríguez', 'email' => 'luis@kameleon.test']),
        ]);

        $projects = collect([
            Project::factory()->for($admin, 'owner')->create(['name' => 'Portal de clientes']),
            Project::factory()->for($admin, 'owner')->create(['name' => 'App móvil de nómina']),
        ]);

        Project::factory()->for($admin, 'owner')->archived()->create(['name' => 'Migración del ERP antiguo']);

        foreach ($projects as $project) {
            Task::factory()
                ->count(7)
                ->for($project)
                ->state(new Sequence(fn (Sequence $s): array => [
                    'assigned_to' => $members[$s->index % $members->count()]->id,
                ]))
                ->create();

            Task::factory()
                ->count(2)
                ->dueSoon()
                ->for($project)
                ->create(['assigned_to' => $members->random()->id]);
        }

        Task::all()->each(function (Task $task) use ($members): void {
            Comment::factory()
                ->count(fake()->numberBetween(0, 3))
                ->for($task)
                ->create(['user_id' => $members->random()->id]);
        });
    }
}