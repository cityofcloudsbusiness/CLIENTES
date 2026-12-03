<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->is_active) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Sua conta está desativada. Entre em contato com a secretaria.',
            ]);
        }

        if (! empty($roles) && ! in_array($user->role, $roles, true)) {
            return redirect($user->dashboardRoute())
                ->with('error', 'Você não tem permissão para acessar aquela área.');
        }

        return $next($request);
    }
}
