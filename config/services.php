<?php

return [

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

    'discord' => [
        'recruitment_webhook' => env('DISCORD_RECRUITMENT_WEBHOOK'),
    ],

    'eve' => [
        'client_id' => env('EVE_SSO_CLIENT_ID'),
        'client_secret' => env('EVE_SSO_CLIENT_SECRET'),
        'redirect' => env('EVE_SSO_CALLBACK_URL'),
        'authorize_url' => env('EVE_SSO_AUTHORIZE_URL', 'https://login.eveonline.com/v2/oauth/authorize'),
        'token_url' => env('EVE_SSO_TOKEN_URL', 'https://login.eveonline.com/v2/oauth/token'),
        'verify_url' => env('EVE_SSO_VERIFY_URL', 'https://login.eveonline.com/v2/oauth/verify'),
        'scopes' => env('EVE_SSO_SCOPES', 'publicData'),
        'corporation_scopes' => env('EVE_SSO_CORPORATION_SCOPES', 'publicData esi-corporations.track_members.v1 esi-corporations.read_titles.v1 esi-corporations.read_divisions.v1'),
    ],

];
