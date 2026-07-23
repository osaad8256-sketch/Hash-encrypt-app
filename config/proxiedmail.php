<?php

return [

    /*
    |--------------------------------------------------------------------------
    | API Token
    |--------------------------------------------------------------------------
    |
    | This token is used to authenticate with the ProxiedMail API.
    | You can get it from your ProxiedMail dashboard.
    |
    */

    'apiToken' => env('PROXIEDMAIL_API_TOKEN'),

    /*
    |--------------------------------------------------------------------------
    | API Base URL
    |--------------------------------------------------------------------------
    |
    | This is the base URL for the ProxiedMail API.
    |
    */

    'apiUrl' => env('PROXIEDMAIL_API_URL', 'https://proxiedmail.com/api/v1'),

    /*
    |--------------------------------------------------------------------------
    | Default Domain
    |--------------------------------------------------------------------------
    |
    | Default domain to use when creating proxy emails.
    |
    */

    'defaultDomain' => env('PROXIEDMAIL_DEFAULT_DOMAIN', 'proxiedmail.com'),

    /*
    |--------------------------------------------------------------------------
    | Webhook URL
    |--------------------------------------------------------------------------
    |
    | URL where ProxiedMail will send incoming emails.
    |
    */

    'webhookUrl' => env('PROXIEDMAIL_WEBHOOK_URL', null),

];