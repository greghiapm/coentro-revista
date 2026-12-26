<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('painel.categories', ['categories' => Category::withCount('posts')->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Category::create($this->data($request));

        return back()->with('success', 'Categoria criada.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        // O endereço (slug) não muda, para não quebrar links já publicados.
        $category->update($this->data($request, $category));

        return back()->with('success', 'Categoria salva.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->posts()->exists()) {
            return back()->with('warning', "“{$category->name}” ainda tem matérias. Mova as matérias antes de excluir.");
        }
        $category->delete();

        return back()->with('success', 'Categoria excluída.');
    }

    /** @return array<string, string|null> */
    private function data(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:60', Rule::unique('categories')->ignore($category)],
            'description' => ['nullable', 'string', 'max:200'],
        ], [], ['name' => 'nome', 'description' => 'descrição']);
    }
}
