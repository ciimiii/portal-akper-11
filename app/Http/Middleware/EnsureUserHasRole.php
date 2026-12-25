<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Batasi akses pada satu atau beberapa peran yang dipisahkan tanda "|".
     *
     * @param  string  $roles
     */
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        $user = $request->user();

        if ($user === null) {
            abort(Response::HTTP_UNAUTHORIZED);
        }

        if (! in_array($user->role, explode('|', $roles), true)) {
            abort(Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
