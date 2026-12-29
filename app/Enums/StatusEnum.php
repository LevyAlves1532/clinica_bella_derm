<?php

namespace App\Enums;

enum StatusEnum: int
{
    case PUBLISHED = 0;
    case SKETCH = 1;
    case ARCHIVED = 2;

    public function label(): string
    {
        return match ($this) {
            self::PUBLISHED => 'Publicado',
            self::SKETCH => 'Rascunho',
            self::ARCHIVED => 'Arquivado',
        };
    }
}
