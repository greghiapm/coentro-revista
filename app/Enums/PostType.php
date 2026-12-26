<?php

namespace App\Enums;

enum PostType: string
{
    case Recipe = 'receita';
    case Venue = 'restaurante';
    case Story = 'reportagem';

    public function label(): string
    {
        return match ($this) {
            self::Recipe => 'Receita',
            self::Venue => 'Restaurante',
            self::Story => 'Reportagem',
        };
    }

    public function plural(): string
    {
        return match ($this) {
            self::Recipe => 'Receitas',
            self::Venue => 'Restaurantes',
            self::Story => 'Reportagens',
        };
    }

    /** Segmento usado nas URLs públicas. */
    public function path(): string
    {
        return match ($this) {
            self::Recipe => 'receitas',
            self::Venue => 'restaurantes',
            self::Story => 'reportagens',
        };
    }

    public function intro(): string
    {
        return match ($this) {
            self::Recipe => 'Testadas em cozinha de casa, com medidas em xícaras e colheres.',
            self::Venue => 'Onde comer, o que pedir e quanto custa.',
            self::Story => 'De onde vem a comida e quem faz.',
        };
    }

    public static function fromPath(string $path): self
    {
        foreach (self::cases() as $case) {
            if ($case->path() === $path) {
                return $case;
            }
        }

        abort(404);
    }
}
