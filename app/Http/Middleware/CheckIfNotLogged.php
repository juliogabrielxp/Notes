<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIfNotLogged
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (session('user')) {

            return redirect('/');
        }
        // Prevent caching of the login page so browser "back" will revalidate and the
        // middleware will redirect a logged-in user instead of showing a cached form.
        $response = $next($request);

        // Use the Response headers API to set cache-control headers
        if (method_exists($response, 'headers') || property_exists($response, 'headers')) {
            $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
        }

        return $response;
    }
}
