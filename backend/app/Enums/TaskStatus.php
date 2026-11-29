<?php

declare(strict_types= 1);
namespace App\Enums;

enum TaskStatus: string
{
    case Pending = 'pendiente';
    case InProgress = 'en_progreso';
    case InReview = 'en_revision';
    case Completed = 'completada';

    public function label(): string {
        return match ($this) {
            self::Pending => 'Pendiente',
            self::InProgress => 'En progreso',
            self::InReview => 'En revisión',
            self::Completed => 'Completada',
        };
    }
    /** @return list<self> */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Pending => [self::InProgress],
            self::InProgress => [self::InReview, self::Pending],
            self::InReview => [self::Completed, self::InProgress],
            self::Completed => [self::InProgress],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }
}
    