<?php

namespace App\Enums;

enum PostStatus: string
{
    case Draft = 'rascunho';
    case InReview = 'em_revisao';
    case ChangesRequested = 'ajustes';
    case Published = 'publicado';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Rascunho',
            self::InReview => 'Em revisão',
            self::ChangesRequested => 'Ajustes pedidos',
            self::Published => 'Publicada',
        };
    }

    /** Classes do selo exibido no painel. */
    public function badge(): string
    {
        return match ($this) {
            self::Draft => 'bg-louca text-tinta',
            self::InReview => 'bg-milho text-tinta',
            self::ChangesRequested => 'bg-beterraba text-white',
            self::Published => 'bg-coentro text-white',
        };
    }
}
