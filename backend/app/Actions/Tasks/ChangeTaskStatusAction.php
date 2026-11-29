<?php

declare(strict_types=1);

namespace App\Actions\Tasks;

use App\Enums\TaskStatus;
use App\Events\TaskStatusChanged;
use App\Exceptions\InvalidStatusTransitionException;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class ChangeTaskStatusAction
{
    public function execute(Task $task, TaskStatus $to, User $actor): Task
    {
        $from = $task->status;

        if (! $from->canTransitionTo($to)) {
            throw InvalidStatusTransitionException::between($from, $to);
        }

        return DB::transaction(function () use ($task, $from, $to, $actor): Task {
            $task->status = $to;
            $task->completed_at = $to === TaskStatus::Completed ? now() : null;
            $task->save();

            TaskStatusChanged::dispatch($task, $from, $to, $actor);

            return $task;
        });
    }
}