<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class ConfigureForwardedProxy
{
    /**
     * Ensure HTTPS URLs and built Vite assets are used when served behind a reverse proxy such as ngrok.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->header('X-Forwarded-Proto') === 'https' || $request->isSecure()) {
            URL::forceScheme('https');
        }

        if ($request->hasHeader('X-Forwarded-Host') && is_file(public_path('build/manifest.json'))) {
            Vite::useHotFile(storage_path('framework/vite.hot.disabled'));
        }

        return $next($request);
    }
}
