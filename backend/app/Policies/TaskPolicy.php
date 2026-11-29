<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function before(User $user): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Task $task): bool
    {
        return $this->isAssignee($user, $task);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Task $task): bool
    {
        return $this->isAssignee($user, $task);
    }

    public function delete(User $user, Task $task): bool
    {
        return false;
    }

    public function changeStatus(User $user, Task $task): bool
    {
        return $this->isAssignee($user, $task);
    }

    public function comment(User $user, Task $task): bool
    {
        return $this->isAssignee($user, $task);
    }

    private function isAssignee(User $user, Task $task): bool
    {
        return $task->assigned_to === $user->id;
    }
}