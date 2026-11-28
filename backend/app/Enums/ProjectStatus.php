<?php

declare(strict_types=1);

namespace App\Enums;
enum ProjectStatus: string
    {
        case Active = 'activo';
        case Archived = 'archivado';

        public function label(): string
        {
            return match ($this){
                self::Active => 'Activo',
                self::Archived => 'Archivado',
            };  
        }
    }