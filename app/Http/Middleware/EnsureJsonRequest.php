<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureJsonRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->expectsJson() && $request->header('Content-Type') !== 'application/json') {
            return response()->json([
                'error' => 'Only JSON requests are allowed'
            ], 415);
        }

        return $next($request);
    }
}
