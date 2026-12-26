<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'cuisine', 'neighborhood', 'city', 'price_level', 'hours', 'must_order'])]
class Venue extends Model
{
    public const PRICES = [1 => 'até R$ 40 por pessoa', 2 => 'de R$ 40 a R$ 90 por pessoa', 3 => 'de R$ 90 a R$ 180 por pessoa', 4 => 'acima de R$ 180 por pessoa'];

    public $timestamps = false;

    public function priceLabel(): string
    {
        return self::PRICES[$this->price_level];
    }

    /** @return list<string> */
    public function mustOrderList(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/u', $this->must_order))));
    }
}
