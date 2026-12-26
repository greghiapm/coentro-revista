<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Entrada sem senha no painel. Só existe no modo demonstração. */
class DemoLoginController extends Controller
{
    public function __invoke(Request $request, Role $role): RedirectResponse
    {
        abort_unless(config('coentro.demo'), 404);

        Auth::login(User::where('role', $role)->oldest('id')->firstOrFail());
        $request->session()->regenerate();

        return redirect()->route('painel');
    }
}
