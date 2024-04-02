<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SanitizeInput
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        // Remove slashes from all input data
        $input = $request->all();
        array_walk_recursive($input, function (&$value) {
            $value = stripslashes($value);
        });
        $request->merge($input);

        // Add slashes to protect against SQL injection
        $input = $request->all();
        array_walk_recursive($input, function (&$value) {
            $value = addslashes($value);
        });
        $request->merge($input);

        return $next($request);
    }
}