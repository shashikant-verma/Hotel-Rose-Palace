<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request and add security headers.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Get security headers from config
        $headers = config('security.headers', []);

        // Add each security header to the response
        foreach ($headers as $key => $value) {
            $response->headers->set($key, $value);
        }

        // Content Security Policy (CSP)
        $csp = $this->getContentSecurityPolicy();
        $response->headers->set('Content-Security-Policy', $csp);

        return $response;
    }

    /**
     * Get Content Security Policy directives
     */
    protected function getContentSecurityPolicy(): string
    {
        // In development, disable CSP to allow Vite dev server
        if (config('app.env') === 'development') {
            $directives = [
                "default-src 'self' http: https: ws: wss: 'unsafe-inline' 'unsafe-eval'",
                "script-src 'self' 'unsafe-inline' 'unsafe-eval' http: https:",
                "style-src 'self' 'unsafe-inline' http: https:",
                "img-src 'self' data: https: http:",
                "font-src 'self' data: https: http:",
                "connect-src 'self' https: http: ws: wss:",
                "frame-src 'self' https: http:",
                "frame-ancestors 'self'",
                "base-uri 'self'",
                "form-action 'self'",
            ];
        } else {
            // Production: Strict CSP
            $directives = [
                "default-src 'self'",
                "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com",
                "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.googleapis.com",
                "img-src 'self' data: https:",
                "font-src 'self' data: https://fonts.gstatic.com https://cdnjs.cloudflare.com",
                "connect-src 'self' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://www.google.com",
                "frame-src 'self' https://www.google.com https://maps.google.com https://www.google.com/maps",
                "frame-ancestors 'self'",
                "base-uri 'self'",
                "form-action 'self'",
            ];
        }

        return implode('; ', $directives);
    }
}
