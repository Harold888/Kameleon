<?php

declare(strict_types=1);

namespace App\Http\Requests\Task;

use App\Enums\ProjectStatus;
use App\Enums\TaskPriority;
use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Task::class) ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
            'priority' => ['required', Rule::enum(TaskPriority::class)],
            'project_id' => [
                'required',
                'integer',
                Rule::exists('projects', 'id')->where('status', ProjectStatus::Active->value),
            ],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
            'due_date' => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'title.required' => 'El título de la tarea es obligatorio.',
            'title.max' => 'El título no puede superar los 150 caracteres.',
            'priority.required' => 'Selecciona una prioridad.',
            'priority.enum' => 'La prioridad seleccionada no es válida.',
            'project_id.required' => 'Selecciona un proyecto.',
            'project_id.exists' => 'El proyecto no existe o está archivado.',
            'assigned_to.exists' => 'El usuario asignado no existe.',
            'due_date.date' => 'La fecha límite no es válida.',
            'due_date.after_or_equal' => 'La fecha límite no puede estar en el pasado.',
        ];
    }
}