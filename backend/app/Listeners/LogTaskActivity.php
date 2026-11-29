<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\TaskStatusChanged;
use Illuminate\Contracts\Queue\ShouldQueue;

class LogTaskActivity implements ShouldQueue
{
    public int $tries = 3;

    public int $backoff = 10;

    public function handle(TaskStatusChanged $event): void
    {
        $event->task->activities()->create([
            'user_id' => $event->changedBy?->id,
            'from_status' => $event->from,
            'to_status' => $event->to,
        ]);
    }
}