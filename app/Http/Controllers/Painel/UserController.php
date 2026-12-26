<?php

namespace App\Http\Controllers\Painel;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('painel.users', ['users' => User::withCount('posts')->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', Password::defaults()],
            'role' => ['required', Rule::enum(Role::class)],
        ], [], ['name' => 'nome', 'password' => 'senha', 'role' => 'função']);

        (new User(Arr::except($data, 'role')))->forceFill(['role' => $data['role']])->save();

        return back()->with('success', 'Pessoa adicionada à equipe.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['role' => ['required', Rule::enum(Role::class)]], [], ['role' => 'função']);

        if ($user->is($request->user())) {
            return back()->with('warning', 'Você não pode mudar a própria função.');
        }
        $user->forceFill($data)->save();

        return back()->with('success', "Função de {$user->name} atualizada.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('warning', 'Você não pode excluir a própria conta.');
        }
        if ($user->posts()->exists()) {
            return back()->with('warning', "{$user->name} tem matérias assinadas e por isso não pode ser excluída da equipe.");
        }
        $user->delete();

        return back()->with('success', 'Pessoa removida da equipe.');
    }
}
