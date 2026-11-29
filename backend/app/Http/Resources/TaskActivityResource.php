<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\TaskActivity */
class TaskActivityResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'from_status' => $this->from_status === null ? null : [
                'value' => $this->from_status->value,
                'label' => $this->from_status->label(),
            ],
            'to_status' => [
                'value' => $this->to_status->value,
                'label' => $this->to_status->label(),
            ],
            'user' => new UserResource($this->whenLoaded('user')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}