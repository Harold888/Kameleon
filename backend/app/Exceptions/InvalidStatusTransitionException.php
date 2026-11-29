<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Enums\TaskStatus;
use Exception;
use Illuminate\Http\JsonResponse;

class InvalidStatusTransitionException extends Exception
{
    public static function between(TaskStatus $from, TaskStatus $to): self
    {
        return new self(sprintf(
            'No se puede cambiar el estado de "%s" a "%s".',
            $from->label(),
            $to->label(),
        ));
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
            'errors' => ['status' => [$this->getMessage()]],
        ], 422);
    }
}