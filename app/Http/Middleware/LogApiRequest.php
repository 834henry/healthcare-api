<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogApiRequest
{
    /**
     * Handle an incoming request and log it
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $user = $request->user();

        Log::info('API Request', [
            'user_id'    => $user?->id,
            'user_role'  => $user?->role,
            'ip'         => $request->ip(),
            'method'     => $request->method(),
            'path'       => $request->path(),
            'status'     => $response->getStatusCode(),
            'timestamp'  => now()->toIso8601String(),
            'user_agent' => $request->userAgent(),
        ]);

        return $response;
    }
}