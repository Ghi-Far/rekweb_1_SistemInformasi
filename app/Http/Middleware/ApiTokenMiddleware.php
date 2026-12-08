<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $validToken = env('API_TOKEN');

        $incoming = $request->bearerToken();

        if (!$incoming || $incoming !== $validToken) {
            return response()->json([
            'success' => false,
            'message' => 'Unauthorized: Invalid or missing API token'
            ], 401);
        }

        return $next($request);
    }
}
