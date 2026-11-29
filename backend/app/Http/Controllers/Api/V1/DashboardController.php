<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Enums\TaskStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();

        $counts = Task::query()
            ->visibleTo($user)
            ->toBase()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $tasksByStatus = array_map(
            fn (TaskStatus $status): array => [
                'value' => $status->value,
                'label' => $status->label(),
                'total' => (int) ($counts[$status->value] ?? 0),
            ],
            TaskStatus::cases(),
        );

        $overdueCount = Task::query()
            ->visibleTo($user)
            ->where('status', '!=', TaskStatus::Completed->value)
            ->whereDate('due_date', '<', today())
            ->count();

        $upcomingTasks = Task::query()
            ->visibleTo($user)
            ->where('status', '!=', TaskStatus::Completed->value)
            ->whereBetween('due_date', [today(), today()->addDays(7)])
            ->with(['project', 'assignee'])
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        return response()->json([
            'data' => [
                'tasks_by_status' => $tasksByStatus,
                'overdue_count' => $overdueCount,
                'upcoming_tasks' => TaskResource::collection($upcomingTasks),
            ],
        ]);
    }
}