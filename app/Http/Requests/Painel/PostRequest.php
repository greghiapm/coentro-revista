<?php

namespace App\Http\Requests\Painel;

use App\Enums\PostType;
use App\Models\Recipe;
use App\Models\Venue;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $recipe = Rule::requiredIf($this->input('type') === PostType::Recipe->value);
        $venue = Rule::requiredIf($this->input('type') === PostType::Venue->value);

        return [
            'type' => ['required', Rule::enum(PostType::class)],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:120'],
            'excerpt' => ['required', 'string', 'max:300'],
            'body' => ['required', 'string', 'max:60000'],
            'tags' => ['nullable', 'string', 'max:300'],
            'dish' => ['required', Rule::in(array_keys(config('coentro.dishes')))],
            'cloth' => ['required', Rule::in(array_keys(config('coentro.cloths')))],
            'photo' => config('coentro.demo') ? ['prohibited'] : ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096', 'dimensions:max_width=6000,max_height=6000'],
            'photo_alt' => ['nullable', 'required_with:photo', 'string', 'max:200'],
            'remove_photo' => ['boolean'],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:160'],

            'recipe' => ['exclude_unless:type,receita', 'array'],
            'recipe.prep_minutes' => [$recipe, 'nullable', 'integer', 'between:0,2880'],
            'recipe.cook_minutes' => [$recipe, 'nullable', 'integer', 'between:0,2880'],
            'recipe.servings' => [$recipe, 'nullable', 'integer', 'between:1,100'],
            'recipe.difficulty' => [$recipe, 'nullable', Rule::in(Recipe::DIFFICULTIES)],
            'recipe.ingredients' => [$recipe, 'nullable', 'string', 'max:5000'],
            'recipe.steps' => [$recipe, 'nullable', 'string', 'max:10000'],

            'venue' => ['exclude_unless:type,restaurante', 'array'],
            'venue.name' => [$venue, 'nullable', 'string', 'max:120'],
            'venue.cuisine' => [$venue, 'nullable', 'string', 'max:80'],
            'venue.neighborhood' => [$venue, 'nullable', 'string', 'max:80'],
            'venue.city' => [$venue, 'nullable', 'string', 'max:80'],
            'venue.price_level' => [$venue, 'nullable', Rule::in(array_keys(Venue::PRICES))],
            'venue.hours' => [$venue, 'nullable', 'string', 'max:160'],
            'venue.must_order' => [$venue, 'nullable', 'string', 'max:1000'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'type' => 'tipo', 'category_id' => 'categoria', 'title' => 'título', 'excerpt' => 'resumo', 'body' => 'texto', 'photo' => 'foto', 'photo_alt' => 'descrição da foto',
            'meta_title' => 'título para buscadores', 'meta_description' => 'descrição para buscadores',
            'recipe.prep_minutes' => 'preparo', 'recipe.cook_minutes' => 'cozimento', 'recipe.servings' => 'porções', 'recipe.difficulty' => 'dificuldade',
            'recipe.ingredients' => 'ingredientes', 'recipe.steps' => 'modo de preparo',
            'venue.name' => 'nome do restaurante', 'venue.cuisine' => 'cozinha', 'venue.neighborhood' => 'bairro', 'venue.city' => 'cidade',
            'venue.price_level' => 'faixa de preço', 'venue.hours' => 'horário', 'venue.must_order' => 'o que pedir',
        ];
    }
}
