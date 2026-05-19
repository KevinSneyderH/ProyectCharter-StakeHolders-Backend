<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfessor
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isProfessor()) {
            return response()->json([
                'message' => 'Acceso restringido a profesores.',
            ], 403);
        }

        return $next($request);
    }
}
