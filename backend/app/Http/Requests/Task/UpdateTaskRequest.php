<?php

declare(strict_types=1);

namespace App\Http\Requests\Task;

use App\Enums\ProjectStatus;
use App\Enums\TaskPriority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('task')) ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $isAdmin = $this->user()?->isAdmin() ?? false;

        return [
            'title' => ['sometimes', 'required', 'string', 'max:150'],
            'description' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'priority' => ['sometimes', Rule::enum(TaskPriority::class)],
            'due_date' => ['sometimes', 'nullable', 'date'],
            'project_id' => [
                Rule::prohibitedIf(! $isAdmin),
                'sometimes',
                'integer',
                Rule::exists('projects', 'id')->where('status', ProjectStatus::Active->value),
            ],
            'assigned_to' => [
                Rule::prohibitedIf(! $isAdmin),
                'sometimes',
                'nullable',
                'integer',
                'exists:users,id',
            ],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'title.required' => 'El título no puede quedar vacío.',
            'title.max' => 'El título no puede superar los 150 caracteres.',
            'priority.enum' => 'La prioridad seleccionada no es válida.',
            'project_id.prohibited' => 'Solo un administrador puede mover la tarea de proyecto.',
            'project_id.exists' => 'El proyecto no existe o está archivado.',
            'assigned_to.prohibited' => 'Solo un administrador puede reasignar la tarea.',
            'assigned_to.exists' => 'El usuario asignado no existe.',
        ];
    }
}