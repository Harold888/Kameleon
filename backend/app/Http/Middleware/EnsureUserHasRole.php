<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        $allowed = array_map(fn (string $role): UserRole => UserRole::from($role), $roles);

        if ($user === null || ! in_array($user->role, $allowed, true)) {
            abort(Response::HTTP_FORBIDDEN, 'No tienes permisos para realizar esta acción.');
        }

        return $next($request);
    }
}