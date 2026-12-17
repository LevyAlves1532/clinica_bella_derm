<?php

namespace App\Enums;

enum RoleEnum: int
{
    case ADMIN = 0;
    case EDITOR = 10;
    case AUTHOR = 20;
    case COLLABORATOR = 30;
    case SUBSCRIBER = 40;

    public function label(): string
    {
        return match ($this) {
            self::ADMIN => 'Administrador',
            self::EDITOR => 'Editor',
            self::AUTHOR => 'Autor',
            self::COLLABORATOR => 'Colaborador',
            self::SUBSCRIBER => 'Inscrito',
        };
    }
}
