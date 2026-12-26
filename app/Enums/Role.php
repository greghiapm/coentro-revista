<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Editor = 'editor';
    case Author = 'autor';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administração',
            self::Editor => 'Edição',
            self::Author => 'Autoria',
        };
    }
}
