<?php

return [
    'domain'                                    => env('DASHIFY_DOMAIN', null),
    'prefix'                                    => env('DASHIFY_PREFIX', 'dashify'),
    'middleware'                                => [],

    /*
    |--------------------------------------------------------------------------
    | ℹ️ SEO (Dashify)
    |--------------------------------------------------------------------------
    |
    | Centralized, config-driven SEO metadata for the admin interface.
    | Allows consistent control over meta tags, OpenGraph, and Twitter cards.
    | Designed for semantic clarity, branding consistency, and easy overrides.
    |
    */
    'seo'                                       => [
        /*
        |--------------------------------------------------------------------------
        | ℹ️ SEO (General)
        |--------------------------------------------------------------------------
        |
        | Controls the global structure of SEO titles across the admin panel.
        | Centralized pattern, sitename, and separator ensure semantic consistency.
        | Ideal for branding clarity and contributor-friendly customization.
        |
        */
        'general'       => [
            'pattern'       => '{page} {separator} {sitename}',
            'sitename'      => 'Larawise',
            'separator'     => '-',
        ],

        /*
        |--------------------------------------------------------------------------
        | ℹ️ Meta (Title)
        |--------------------------------------------------------------------------
        |
        | Default fallback title for admin panel pages.
        | Used when no specific title is set by the module or route.
        | Ensures consistent page labeling and search engine previews.
        |
        */
        'title'         => 'page.general.title',

        /*
        |--------------------------------------------------------------------------
        | ℹ️ Meta (Description)
        |--------------------------------------------------------------------------
        |
        | Default meta description for backend pages.
        | Helps search engines generate meaningful preview snippets.
        | Can be overridden per view or module for contextual relevance.
        |
        */
        'description'   => 'page.general.description',

        /*
        |--------------------------------------------------------------------------
        | ℹ️ Meta (Keywords)
        |--------------------------------------------------------------------------
        |
        | Default keywords for SEO indexing of admin panel routes.
        | Useful for search visibility and semantic tagging.
        | Extendable per module for more granular control.
        |
        */
        'keywords'      => 'page.general.keywords',

        /*
        |--------------------------------------------------------------------------
        | ℹ️ Meta (Robots)
        |--------------------------------------------------------------------------
        |
        | Controls how search engines index and follow admin panel pages.
        | 'noindex,nofollow' prevents sensitive backend routes from being crawled.
        | Recommended for non-public or internal-only interfaces.
        |
        */
        'robots'        => 'noindex,nofollow',

        /*
        |--------------------------------------------------------------------------
        | ℹ️ Meta (Author)
        |--------------------------------------------------------------------------
        |
        | Attribution metadata for the admin panel.
        | Can reflect the framework, team, or company identity.
        | Useful for transparency and content ownership.
        |
        */
        'author'        => 'Larawise',

        /*
        |--------------------------------------------------------------------------
        | ℹ️ Meta (Canonical)
        |--------------------------------------------------------------------------
        |
        | Canonical URL configuration for SEO clarity.
        | 'auto' resolves the canonical URL based on current route context.
        | Prevents duplicate content issues and improves indexing accuracy.
        |
        */
        'canonical'     => 'auto',

        /*
        |--------------------------------------------------------------------------
        | ℹ️ SEO (Opengraph)
        |--------------------------------------------------------------------------
        |
        | Default OpenGraph metadata for social sharing.
        | Ensures consistent previews when admin panel pages are shared externally.
        | Centralized config improves branding and contributor ergonomics.
        |
        */
        'opengraph'     => [
            'type'          => 'website',
            'image'         => '#',
            'locale'        => 'auto',
            'alternate'     => 'auto',
            'url'           => 'auto'
        ],

        /*
        |--------------------------------------------------------------------------
        | ℹ️ SEO (Twitter)
        |--------------------------------------------------------------------------
        |
        | Twitter Card metadata for optimized sharing on Twitter.
        | Centralized config ensures consistent branding and preview behavior.
        | Supports summary cards, author attribution, and dynamic URLs.
        |
        */
        'twitter'       => [
            'card'          => 'summary',
            'site'          => '@larawise',
            'image'         => '#',
            'author'        => '@larawise',
            'creator'       => '@larawise',
            'url'           => 'auto'
        ],
    ]
];
