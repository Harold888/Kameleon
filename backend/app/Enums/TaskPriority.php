<?php 

declare(strict_types=1);

namespace App\Enums;

enum TaskPriority: string{
    case Low = 'baja';
    case Medium = 'media';
    case High = 'alta';
    case Critical = 'critica';

    public function label(): string
    {
        return match ($this){
            self::Low => 'Baja',
            self::Medium => 'Media',
            self::High => 'Alta',
            self::Critical => 'Crítica',
        };
    }
}