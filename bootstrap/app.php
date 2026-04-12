<?php

use Illuminate\Http\Request;
use App\Http\Middleware\Admin;
use App\Providers\ViewServiceProvider;
use Illuminate\Foundation\Application;
use Spatie\LaravelFlare\Facades\Flare;
use App\Providers\FlashServiceProvider;
use App\Providers\RouteServiceProvider;
use App\Providers\HealthServiceProvider;
use App\Providers\HorizonServiceProvider;
use App\Http\Middleware\CacheForCloudflare;
use App\Providers\NavigationServiceProvider;
use App\Providers\Filament\AdminPanelProvider;
use Illuminate\Validation\ValidationException;
use App\Providers\BladeComponentServiceProvider;
use App\Services\Twitter\TwitterServiceProvider;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Spatie\ResponseCache\Middlewares\CacheResponse;
use Spatie\MissingPageRedirector\RedirectsMissingPages;
use Livewire\Exceptions\PublicPropertyNotFoundException;
use Spatie\ResponseCache\Middlewares\DoNotCacheResponse;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders([
        FlashServiceProvider::class,
        HorizonServiceProvider::class,
        AdminPanelProvider::class,
        RouteServiceProvider::class,
        NavigationServiceProvider::class,
        TwitterServiceProvider::class,
        ViewServiceProvider::class,
        BladeComponentServiceProvider::class,
        HealthServiceProvider::class,
    ])
    ->withRouting(
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo('/');

        $middleware->append(RedirectsMissingPages::class);

        // CacheForCloudflare runs first in stack = last on response
        // This lets it remove cookies and set Cache-Control after session middleware
        $middleware->prependToGroup('web', CacheForCloudflare::class);

        $middleware->web([
            CacheResponse::class,
        ]);

        $middleware->api('throttle:60,1');

        $middleware->alias([
            'admin'              => Admin::class,
            'cacheResponse'      => CacheResponse::class,
            'doNotCacheResponse' => DoNotCacheResponse::class,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Trusted Proxies
        |--------------------------------------------------------------------------
        |
        | Configures which proxies are trusted to set X-Forwarded-* headers
        | (used to detect the correct scheme, host, port and client IP).
        |
        | Configure via the TRUSTED_PROXIES environment variable:
        |   - Leave empty if the app is exposed directly to the internet
        |   - Set to "*" when running behind Cloudflare Tunnel, Forge, or any
        |     reverse proxy you fully control (the origin must not be publicly
        |     reachable in that case)
        |   - Or provide a comma-separated list of IPs, e.g. "10.0.0.1,10.0.0.2"
        |
        */
        if ($proxies = env('TRUSTED_PROXIES')) {
            $middleware->trustProxies(
                at: '*' === $proxies ? '*' : array_map('trim', explode(',', $proxies)),
                headers: Request::HEADER_X_FORWARDED_FOR |
                Request::HEADER_X_FORWARDED_HOST |
                Request::HEADER_X_FORWARDED_PORT |
                Request::HEADER_X_FORWARDED_PROTO |
                Request::HEADER_X_FORWARDED_AWS_ELB
            );
        }
    })
    ->withExceptions(function (Exceptions $exceptions) {
        Flare::handles($exceptions);

        $exceptions->dontReport([
            PublicPropertyNotFoundException::class,
        ]);

        $exceptions->reportable(function (ValidationException $exception) {
            flash()->error('Please correct the errors in the form');
        });
    })->create();
