<?php

namespace App\Http\Middleware;

use App\Http\Localization\LocalizedPaths;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controllers redirect to Portuguese routes ("report.sent", "account"). A visitor reading in
 * Spanish or English lands on the same page in their language instead; pages that exist only in
 * Portuguese (checkout, panel) are left alone.
 */
class LocalizeRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $locale = SetLocale::remembered($request);

        if (! $response instanceof RedirectResponse || $locale->isDefault()) {
            return $response;
        }

        $target = $response->getTargetUrl();
        $parts = parse_url($target);
        if ($parts === false || (isset($parts['host']) && $parts['host'] !== $request->getHost())) {
            return $response;
        }

        $path = ($parts['path'] ?? '/').(isset($parts['query']) ? "?{$parts['query']}" : '').(isset($parts['fragment']) ? "#{$parts['fragment']}" : '');
        if (! LocalizedPaths::detach($parts['path'] ?? '/')[0]->isDefault()) {
            return $response;
        }

        $localized = LocalizedPaths::localize($path, $locale);
        if ($localized !== $path) {
            $origin = isset($parts['host']) ? ($parts['scheme'] ?? 'https').'://'.$parts['host'].(isset($parts['port']) ? ":{$parts['port']}" : '') : '';
            $response->setTargetUrl($origin.$localized);
        }

        return $response;
    }
}
