<?php

return [
    'default_locale' => 'id',

    'secondary_locale' => 'en',

    'locales' => [
        'id' => 'Indonesia (ID)',
        'en' => 'English (EN)',
    ],

    'user_model' => 'App\\Models\\User',

    /*
     * null = auto-enable when dg-fuadmhnr/filament-audit-trail is installed.
     * Set to true or false to explicitly force on/off.
     */
    'enable_activity_log' => null,
];
