<?php

namespace Larawise\Dashify;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use function Illuminate\Filesystem\join_paths;

/**
 * Srylius - The ultimate symphony for technology architecture!
 *
 * @package     Larawise
 * @subpackage  Core
 * @version     v1.0.0
 * @author      Selçuk Çukur <hk@selcukcukur.com.tr>
 * @copyright   Srylius Teknoloji Limited Şirketi
 *
 * @see https://docs.larawise.com/ Larawise : Docs
 */
class Dashify
{
    use Concerns\HandlesRoutes;

    /**
     * Retrieves the application name used by the Dashify admin panel.
     *
     * @return string
     */
    public static function name()
    {
        return config('dashify.name') ?? 'Dashify';
    }

    /**
     * Retrieves the current version of the Dashify package.
     *
     * @return string
     */
    public static function version()
    {
        return once(static function () {
            $manifest = File::json((string) realpath(join_paths(__DIR__, '..', 'composer.json')));

            return $manifest['version'] ?? '1.0.0';
        });
    }

    /**
     * Get the list of middleware applied to the application.
     *
     * @param array $except
     *
     * @return array
     */
    public function middlewares($except = [])
    {
        // Return the middleware stack applied to requests
        return Arr::except(config('dashify.middleware', []), $except);
    }
}
