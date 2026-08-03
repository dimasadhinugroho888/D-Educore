<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Setting;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (Setting::isLockdownEnabled() && ! $user->isSuperAdmin() && ! $user->isAdminOrClerk()) {
            auth()->logout();

            return redirect()->route('login')->withErrors([
                'email' => 'The system is currently under maintenance or lockdown. Please try again later.',
            ]);
        }

        if (! $user->isActive()) {
            auth()->logout();

            return redirect()->route('login')->withErrors([
                'email' => 'Your account is '.$user->status.'. Please contact the administrator.',
            ]);
        }

        if (! in_array($user->role, $roles, true)) {
            abort(403, 'You do not have permission to access this page.');
        }

        return $next($request);
    }
}
