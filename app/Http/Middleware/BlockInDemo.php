<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Protege as contas compartilhadas da demonstração. */
class BlockInDemo
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('coentro.demo')) {
            return back()->with('warning', 'Esta ação fica desligada na demonstração, porque as contas são compartilhadas.');
        }

        return $next($request);
    }
}
