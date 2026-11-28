<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockLocalhostInProduction
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): \Symfony\Component\HttpFoundation\Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // if (app()->environment('production')) {
        //     $ip = $request->ip();
        //     $host = $request->getHost();

        //     if ($ip === '127.0.0.1' || $ip === '::1' || $host === 'localhost') {
        //         abort(403, 'Localhost requests are not allowed in production.');
        //     }
        // }

        return $next($request);
    }
}
