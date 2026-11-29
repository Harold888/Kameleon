<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\TaskActivityResource;
use App\Models\Task;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class TaskActivityController extends Controller
{
    public function __invoke(Task $task): AnonymousResourceCollection
    {
        Gate::authorize('view', $task);

        return TaskActivityResource::collection(
            $task->activities()->with('user')->get()
        );
    }
}