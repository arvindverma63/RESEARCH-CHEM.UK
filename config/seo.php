<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Canonical site URL
    |--------------------------------------------------------------------------
    |
    | The single absolute origin search engines should index, without a
    | trailing slash. Every canonical tag, og:url and JSON-LD identifier is
    | built from this rather than from the host the visitor happened to use,
    | so the same page cannot present itself under two different hosts.
    |
    | This deliberately does NOT fall back to APP_URL: a deployment whose
    | APP_URL is still "http://localhost" would otherwise publish localhost
    | canonicals across the whole site. Override per environment with
    | CANONICAL_URL in .env.
    |
    */

    'canonical_url' => rtrim(env('CANONICAL_URL', 'https://research-chem.uk'), '/'),

    /*
    |--------------------------------------------------------------------------
    | Hosts exempt from canonical rewriting
    |--------------------------------------------------------------------------
    |
    | Requests arriving on one of these hosts keep generating URLs for that
    | host, so local development and local tooling behave exactly as before.
    | Any other host (the live domain, or a stray alias such as www) has its
    | generated URLs pinned to canonical_url above.
    |
    */

    'local_hosts' => [
        'localhost',
        '127.0.0.1',
        '[::1]',
        '0.0.0.0',
        'host.docker.internal',
    ],

];
