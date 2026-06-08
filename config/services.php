<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT'),
    ],

    'facebook' => [
        'client_id' => env('FACEBOOK_CLIENT_ID'),
        'client_secret' => env('FACEBOOK_CLIENT_SECRET'),
        'redirect' => env('FACEBOOK_REDIRECT'),
        'host' => env('FACEBOOK_API_HOST'),
        'base_url' => env('FACEBOOK_API_BASE_URL'),
        'posts_endpoint' => env('FACEBOOK_POSTS_ENDPOINT', '/get_facebook_page_posts_details_from_id'),
        'cache_ttl' => env('FACEBOOK_CACHE_TTL', 1800),
        'limit' => env('FACEBOOK_FETCH_LIMIT', 20),
    ],

    // Third-party social provider used for Facebook/Instagram fetching
    'social_provider' => [
        'base_url' => env('SOCIAL_PROVIDER_BASE_URL'),
        'api_key' => env('SOCIAL_PROVIDER_API_KEY'),
    ],

    'rapidapi' => [
        'key' => env('RAPIDAPI_KEY'),
    ],

    'instagram' => [
        'key' => env('RAPIDAPI_KEY'),
        'host' => env('INSTAGRAM_API_HOST'),
        'base_url' => env('INSTAGRAM_API_BASE_URL'),
        'full_posts_endpoint' => env('INSTAGRAM_FULL_POSTS_ENDPOINT', '/api/v1/full-posts'),
        'cache_ttl' => env('INSTAGRAM_CACHE_TTL', 3600),
        'limit' => env('INSTAGRAM_FULL_POSTS_LIMIT', 20),
    ],

];
