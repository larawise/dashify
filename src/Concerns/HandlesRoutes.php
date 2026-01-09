<?php

namespace Larawise\Dashify\Concerns;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\RouteRegistrar;
use Illuminate\Support\Facades\Route;

/**
 * Srylius - The ultimate symphony for technology architecture!
 *
 * @package     Larawise
 * @subpackage  Dashify
 * @version     v1.0.0
 * @author      Selçuk Çukur <hk@selcukcukur.com.tr>
 * @copyright   Srylius Teknoloji Limited Şirketi
 *
 * @see https://docs.larawise.com/ Larawise : Docs
 */
trait HandlesRoutes
{
    /**
     * The initial path Dashify should route to when visiting the base.
     *
     * @var (Closure(Request):(string|null))|string
     */
    protected $initialPath = '/';

    /**
     * Retrieves the configured domain for the Dashify admin panel.
     *
     * @return string|null
     */
    public static function domain()
    {
        return config('dashify.domain');
    }

    /**
     * Retrieves the URI path prefix used by the Dashify admin panel.
     *
     * @return string
     */
    public static function prefix()
    {
        return config('dashify.prefix', 'dashify');
    }

    /**
     * Generates a full URL within the Dashify admin panel context.
     *
     * @param string|null $url
     *
     * @return string
     */
    public static function url($url = null)
    {
        // Normalize and concatenate the admin prefix with the given path
        return rtrim(static::prefix(), '/') . '/' . ltrim((string) $url, '/');
    }

    /**
     * Resolves the initial path the user should be redirected to upon entry.
     *
     * @param Request $request
     *
     * @return string
     */
    public function resolveInitialPath(Request $request)
    {
        return once(fn () => value($this->initialPath, $request) ?? '/');
    }

    /**
     * Prepares a route registrar scoped to the Dashify admin panel.
     *
     * @param array|null $middleware
     *
     * @return RouteRegistrar
     */
    public static function router($middleware = null)
    {
        return Route::domain(static::domain())
            ->prefix(static::prefix())
            ->middleware($middleware ?? config('dashify.middleware', []));
    }

    /**
     * Determines whether the current request is within the Dashify admin panel.
     *
     * @return bool
     */
    public function isInDashify()
    {
        // Fast route-based check for Dashify routes
        if (request()->routeIs('dashify.*')) {
            return true;
        }

        // Fallback to prefix-based check for custom admin paths
        $prefix = trim($this->prefix(), '/');

        return empty($prefix)
            || request()->is($prefix)
            || request()->is($prefix . '/*');
    }
}
