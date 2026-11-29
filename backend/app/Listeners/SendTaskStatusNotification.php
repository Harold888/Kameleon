<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\TaskStatusChanged;
use App\Models\User;
use App\Notifications\TaskStatusChangedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Throwable;

class SendTaskStatusNotification implements ShouldQueue
{
    public int $tries = 3;

    public int $backoff = 10;

    public function handle(TaskStatusChanged $event): void
    {
        $task = $event->task->loadMissing(['assignee', 'project.owner']);

        $recipients = collect([$task->assignee, $task->project->owner])
            ->filter()
            ->reject(fn (User $user): bool => $user->is($event->changedBy))
            ->unique('id');

        if ($recipients->isEmpty()) {
            return;
        }

        Notification::send(
            $recipients,
            new TaskStatusChangedNotification($task, $event->from, $event->to),
        );
    }

    public function failed(TaskStatusChanged $event, Throwable $exception): void
    {
        Log::error('No se pudo notificar el cambio de estado de la tarea.', [
            'task_id' => $event->task->id,
            'error' => $exception->getMessage(),
        ]);
    }
}