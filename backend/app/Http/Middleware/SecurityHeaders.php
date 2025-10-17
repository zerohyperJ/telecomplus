<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        
        // Headers de seguridad básicos (siempre)
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');
        
        // CSP más permisivo para rutas web (Blade views con Tailwind CDN)
        // CSP estricto solo para API
        if ($request->is('api/*')) {
            // CSP estricto para API
            $response->headers->set('Content-Security-Policy', 
                "default-src 'self'; " .
                "script-src 'self'; " .
                "style-src 'self'; " .
                "img-src 'self' data:; " .
                "font-src 'self' data:; " .
                "connect-src 'self' http://localhost:3000 http://localhost:8000;"
            );
        } else {
            // CSP permisivo para vistas web (permite Tailwind CDN)
            $response->headers->set('Content-Security-Policy', 
                "default-src 'self'; " .
                "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.tailwindcss.com https://cdn.jsdelivr.net; " .
                "style-src 'self' 'unsafe-inline' https://cdn.tailwindcss.com; " .
                "img-src 'self' data: https:; " .
                "font-src 'self' data:; " .
                "connect-src 'self' http://localhost:3000 http://localhost:8000;"
            );
        }
        
        return $response;
    }
}
