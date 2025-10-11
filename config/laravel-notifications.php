<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Broadcasting Enabled
    |--------------------------------------------------------------------------
    |
    | This option controls whether notifications should be broadcast in real-time
    | using Laravel Echo and Reverb. When enabled, notifications will be sent
    | to the configured broadcasting channel.
    |
    */
    'broadcasting_enabled' => env('NOTIFICATIONS_BROADCASTING_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Notification Channels
    |--------------------------------------------------------------------------
    |
    | This option defines which channels should be used for notifications.
    | Available channels: 'database', 'mail', 'broadcast'
    |
    */
    'channels' => [
        'database',
        // 'mail', // Uncomment to enable email notifications
    ],

    /*
    |--------------------------------------------------------------------------
    | Broadcasting Channel Pattern
    |--------------------------------------------------------------------------
    |
    | This option defines the pattern for the broadcasting channel name.
    | Available placeholders: {tenantId}, {userId}
    |
    */
    'broadcast_channel_pattern' => 'tenant.{tenantId}.user.{userId}',

    /*
    |--------------------------------------------------------------------------
    | Broadcast Event Name
    |--------------------------------------------------------------------------
    |
    | This option defines the name of the broadcast event.
    |
    */
    'broadcast_event_name' => 'notification.sent',
];
