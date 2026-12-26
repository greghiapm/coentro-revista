<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['prep_minutes', 'cook_minutes', 'servings', 'difficulty', 'ingredients', 'steps'])]
class Recipe extends Model
{
    public const DIFFICULTIES = ['Fácil', 'Média', 'Trabalhosa'];

    public $timestamps = false;

    public function totalMinutes(): int
    {
        return $this->prep_minutes + $this->cook_minutes;
    }

    /** "1 h 20 min" */
    public static function duration(int $minutes): string
    {
        [$h, $m] = [intdiv($minutes, 60), $minutes % 60];

        return trim(($h ? "{$h} h " : '').($m || ! $h ? "{$m} min" : ''));
    }

    /**
     * Um ingrediente por linha. A quantidade inicial ("1 1/2", "0,5", "200")
     * é separada do resto para a página recalcular as porções.
     *
     * @return list<array{amount: float|null, text: string}>
     */
    public function ingredientList(): array
    {
        return array_map(function (string $line) {
            if (! preg_match('/^(?:(\d+)\s+)?(\d+)\/([1-9]\d*)\s+(.+)$/u', $line, $f)) {
                return preg_match('/^(\d+(?:[.,]\d+)?)\s+(.+)$/u', $line, $n)
                    ? ['amount' => (float) str_replace(',', '.', $n[1]), 'text' => $n[2]]
                    : ['amount' => null, 'text' => $line];
            }

            return ['amount' => (int) $f[1] + $f[2] / $f[3], 'text' => $f[4]];
        }, $this->lines($this->ingredients));
    }

    /** @return list<string> */
    public function stepList(): array
    {
        return $this->lines($this->steps);
    }

    /** @return list<string> */
    private function lines(string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/u', $text))));
    }
}
