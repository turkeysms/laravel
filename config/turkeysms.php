<?php

return [
    /*
    |--------------------------------------------------------------------------
    | TurkeySMS API Key
    |--------------------------------------------------------------------------
    |
    | You can get your API Key from the TurkeySMS Control Panel.
    | It is recommended to store it in your .env file.
    |
    */
    'api_key' => env('TURKEYSMS_API_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Default Sender ID
    |--------------------------------------------------------------------------
    |
    | The default title/sender ID to use for SMS messages.
    |
    */
    'default_title' => env('TURKEYSMS_DEFAULT_TITLE', 'TurkeySMS'),
];
