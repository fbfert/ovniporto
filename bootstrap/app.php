<?php

use App\Http\Middleware\ApplyOperationalSettings;
use App\Http\Middleware\EnsureNotBlocked;
use App\Http\Middleware\EnsurePanelArea;
use App\Http\Middleware\EnsureProfileCompleted;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\LocalizeRedirects;
use App\Http\Middleware\RevalidateWithETag;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\ThrottlePerRoute;
use App\Http\Middleware\TouchLastSeen;
use App\Http\Middleware\TranslateUserMessages;
use Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            ApplyOperationalSettings::class,
            // The page's language: from the route on public pages ("locale:es"), Portuguese elsewhere.
            SetLocale::class,
            LocalizeRedirects::class,
            TranslateUserMessages::class,
            HandleInertiaRequests::class,
            SecurityHeaders::class,
            // Signed-in members: last access at most once a day (the inactivity cycle counts from it).
            TouchLastSeen::class,
        ]);
        // HTTPS ends at the reverse proxy (Caddy or the VPS's own) on the Docker/private network:
        // trust its X-Forwarded-* so URLs, secure cookies and HSTS see the real scheme.
        $middleware->trustProxies(at: ['127.0.0.1', '10.0.0.0/8', '172.16.0.0/12', '192.168.0.0/16']);
        // The language comes before auth: a guest sent to sign in from /es/cuenta lands on /es/entrar.
        $middleware->prependToPriorityList(before: AuthenticatesRequests::class, prepend: SetLocale::class);
        $middleware->prependToPriorityList(before: AuthenticatesRequests::class, prepend: LocalizeRedirects::class);
        // Outermost, so the ETag covers the body exactly as it leaves.
        $middleware->web(prepend: [RevalidateWithETag::class]);
        // "throttle:N,M" counts each route on its own, so one area never spends another's attempts.
        $middleware->alias(['throttle' => ThrottlePerRoute::class, 'profile.complete' => EnsureProfileCompleted::class, 'panel' => EnsurePanelArea::class, 'not.blocked' => EnsureNotBlocked::class, 'locale' => SetLocale::class]);
        // The payment provider posts its notifications without our CSRF token (the signature is checked instead).
        // The Android app posts the Google ID token without a session yet (the token itself is verified).
        $middleware->validateCsrfTokens(except: ['webhooks/*', 'csp-report', 'auth/google/token']);
        // Signed-in members who still visit /entrar go straight to their account.
        $middleware->redirectUsersTo(fn () => route('account'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Themed error pages. 500s keep Laravel's debug screen while APP_DEBUG is on.
        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            $status = $response->getStatusCode();
            $themed = in_array($status, [403, 404, 419, 429, 500, 503], true);
            $showDebug = $status >= 500 && config('app.debug');

            if (! $themed || $showDebug || $request->expectsJson()) {
                return $response;
            }

            return Inertia::render('Errors/Error', ['status' => $status])
                ->toResponse($request)
                ->setStatusCode($status);
        });
    })->create();
