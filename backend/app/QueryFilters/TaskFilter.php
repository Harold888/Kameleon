<?php

declare(strict_types=1);

namespace App\QueryFilters;

use App\Models\Task;
use Illuminate\Database\Eloquent\Builder;

final class TaskFilter
{
    /**
     * @param Builder<Task> $query
     * @param array<string, mixed> $filters
     * @return Builder<Task>
     */
    public function apply(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['status'] ?? null, fn (Builder $q, string $status) => $q->where('status', $status))
            ->when($filters['priority'] ?? null, fn (Builder $q, string $priority) => $q->where('priority', $priority))
            ->when($filters['project_id'] ?? null, fn (Builder $q, int|string $id) => $q->where('project_id', $id))
            ->when($filters['assigned_to'] ?? null, fn (Builder $q, int|string $id) => $q->where('assigned_to', $id))
            ->when($filters['search'] ?? null, fn (Builder $q, string $search) => $q->where('title', 'like', "%{$search}%"));
    }
}