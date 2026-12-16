<?php

namespace App\Http\Middleware;

use App\Domain\Localization\SiteLocale;
use App\Domain\Members\Contracts\MemberRepository;
use App\Models\Member;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Symfony\Component\HttpFoundation\Response;

/**
 * Chooses the language of a request.
 *
 * - Public pages carry it in their route ("locale:es"): the page renders in it, and the visitor's
 *   language is remembered in the session and on their member account (for their e-mails).
 * - Other pages (checkout, panel) render in Portuguese: they exist in Portuguese only; the panel
 *   answers in Portuguese even to its form posts.
 * - Form posts and JSON calls answer in the remembered language, so errors and redirects follow
 *   the page the visitor came from.
 */
class SetLocale
{
    public const SESSION_KEY = 'locale';

    public function __construct(private readonly MemberRepository $members) {}

    public function handle(Request $request, Closure $next, ?string $routeLocale = null): Response
    {
        // In the web group the route is already matched: read its "locale:xx" now, so the shared
        // props, the remembered language and the redirects all see it before auth or Inertia run.
        $routeLocale ??= self::fromRoute($request);
        $locale = $routeLocale !== null ? (SiteLocale::tryFrom($routeLocale) ?? SiteLocale::default()) : $this->fallback($request);
        app()->setLocale($locale->laravel());

        if ($routeLocale !== null && $request->isMethod('GET') && $request->hasSession()) {
            $this->remember($request, $locale);
        }

        return $next($request);
    }

    /** The language the visitor last read the site in. */
    private static function fromRoute(Request $request): ?string
    {
        $route = $request->route();
        if (! $route instanceof Route) {
            return null;
        }
        foreach ($route->gatherMiddleware() as $middleware) {
            if (is_string($middleware) && str_starts_with($middleware, 'locale:')) {
                return substr($middleware, strlen('locale:'));
            }
        }

        return null;
    }

    public static function remembered(Request $request): SiteLocale
    {
        if (! $request->hasSession()) {
            return SiteLocale::default();
        }

        return SiteLocale::tryFrom((string) $request->session()->get(self::SESSION_KEY)) ?? SiteLocale::default();
    }

    private function fallback(Request $request): SiteLocale
    {
        // The panel is used by the team in Lages and works in Portuguese, posts included.
        if ($request->is('painel', 'painel/*')) {
            return SiteLocale::default();
        }
        $isPage = $request->isMethod('GET') && ! $request->expectsJson();

        return $isPage ? SiteLocale::default() : self::remembered($request);
    }

    private function remember(Request $request, SiteLocale $locale): void
    {
        $request->session()->put(self::SESSION_KEY, $locale->value);

        $member = $request->user();
        if ($member instanceof Member && $member->locale !== $locale->value) {
            $this->members->setLocale($member->id, $locale->value);
            $member->locale = $locale->value;
        }
    }
}
