<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Terapkan HTTP security headers & atribut Secure cookie pada traffic HTTPS
     * (termasuk di balik Cloudflare Tunnel).
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Alihkan traffic HTTP publik di balik proxy/Cloudflare secara permanen (301) ke HTTPS
        if ($this->shouldRedirectHttpToHttps($request)) {
            $target = 'https://' . $request->getHttpHost() . $request->getRequestUri();
            return redirect()->away($target, 301);
        }

        $isHttps = $this->isHttpsContext($request);

        if ($isHttps) {
            config(['session.secure' => true]);
        }

        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN', false);
        $response->headers->set('X-Content-Type-Options', 'nosniff', false);
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin', false);
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin', false);
        $response->headers->set('Permissions-Policy', 'camera=(self), geolocation=(self), microphone=()', false);
        $response->headers->set('Content-Security-Policy', $this->buildCsp(), false);

        if ($isHttps) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains', false);

            // Pastikan seluruh cookie aplikasi (logiscan-pro-session & XSRF-TOKEN) berbendera Secure di HTTPS
            foreach ($response->headers->getCookies() as $cookie) {
                if (!$cookie->isSecure()) {
                    $response->headers->removeCookie($cookie->getName(), $cookie->getPath(), $cookie->getDomain());
                    $response->headers->setCookie(new Cookie(
                        $cookie->getName(),
                        $cookie->getValue(),
                        $cookie->getExpiresTime(),
                        $cookie->getPath(),
                        $cookie->getDomain(),
                        true,
                        $cookie->isHttpOnly(),
                        $cookie->isRaw(),
                        $cookie->getSameSite()
                    ));
                }
            }
        }

        return $response;
    }

    private function shouldRedirectHttpToHttps(Request $request): bool
    {
        if (!str_starts_with((string) config('app.url'), 'https://')) {
            return false;
        }

        $forwardedProto = strtolower((string) $request->header('X-Forwarded-Proto'));
        $cfVisitor = (string) $request->header('CF-Visitor');

        return $forwardedProto === 'http' || ($cfVisitor !== '' && str_contains($cfVisitor, '"http"'));
    }

    private function isHttpsContext(Request $request): bool
    {
        if ($request->isSecure()) {
            return true;
        }

        if (strtolower((string) $request->header('X-Forwarded-Proto')) === 'https') {
            return true;
        }

        $cfVisitor = (string) $request->header('CF-Visitor');
        if ($cfVisitor !== '' && str_contains($cfVisitor, '"https"')) {
            return true;
        }

        return str_starts_with((string) config('app.url'), 'https://');
    }

    private function buildCsp(): string
    {
        return implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.tailwindcss.com https://cdn.jsdelivr.net https://unpkg.com",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
            "font-src 'self' data: https://fonts.gstatic.com",
            "img-src 'self' data: blob: https:",
            "media-src 'self' blob:",
            "connect-src 'self' https:",
            "frame-ancestors 'self'",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
        ]);
    }
}
