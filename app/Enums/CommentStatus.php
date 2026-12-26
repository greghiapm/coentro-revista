<?php

namespace App\Enums;

enum CommentStatus: string
{
    case Pending = 'pendente';
    case Approved = 'aprovado';
    case Rejected = 'recusado';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pendentes',
            self::Approved => 'Aprovados',
            self::Rejected => 'Recusados',
        };
    }
}
