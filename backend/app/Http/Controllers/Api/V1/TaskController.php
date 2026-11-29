<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Actions\Tasks\ChangeTaskStatusAction;
use App\Enums\TaskStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Task\ChangeTaskStatusRequest;
use App\Http\Requests\Task\IndexTaskRequest;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\QueryFilters\TaskFilter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function index(IndexTaskRequest $request, TaskFilter $filter): AnonymousResourceCollection
    {
        $tasks = $filter
            ->apply(Task::query()->visibleTo($request->user()), $request->validated())
            ->with(['project', 'assignee'])
            ->withCount('comments')
            ->orderByRaw('due_date IS NULL')
            ->orderBy('due_date')
            ->paginate($request->integer('per_page', 15))
            ->withQueryString();

        return TaskResource::collection($tasks);
    }

    public function show(Task $task): TaskResource
    {
        Gate::authorize('view', $task);

        return new TaskResource($task->load(['project', 'assignee'])->loadCount('comments'));
    }

    public function store(StoreTaskRequest $request): JsonResponse
    {
        $task = Task::create($request->validated());

        return (new TaskResource($task->load(['project', 'assignee'])))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function update(UpdateTaskRequest $request, Task $task): TaskResource
    {
        $task->update($request->validated());

        return new TaskResource($task->load(['project', 'assignee'])->loadCount('comments'));
    }

    public function changeStatus(
        ChangeTaskStatusRequest $request,
        Task $task,
        ChangeTaskStatusAction $action,
    ): TaskResource {
        $task = $action->execute(
            $task,
            TaskStatus::from($request->validated('status')),
            $request->user(),
        );

        return new TaskResource($task->load(['project', 'assignee']));
    }

    public function destroy(Task $task): Response
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return response()->noContent();
    }
}