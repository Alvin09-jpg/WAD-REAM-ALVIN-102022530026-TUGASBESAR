<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Pemakaian di route: ->middleware('role:admin')  atau  'role:admin,user'
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, $roles, true)) {
            return redirect()->route('profil.index')
                ->with('error', 'Anda tidak punya hak akses untuk fitur tersebut.');
        }

        return $next($request);
    }
}
