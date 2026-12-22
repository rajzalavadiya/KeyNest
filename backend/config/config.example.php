<?php
/**
 * Copy this file to config.php and fill in real values.
 * config.php is git-ignored: never commit database passwords.
 */
return [
    'db' => [
        'host'     => '127.0.0.1',
        'port'     => 3306,
        'name'     => 'keynest',
        'user'     => 'root',
        'password' => '',
    ],

    'mail' => [
        // Address that receives "Contact us" messages.
        'contact_inbox' => 'you@example.com',
        // Sender used for outgoing mail (OTP, notifications).
        'from'          => 'KeyNest <no-reply@example.com>',
    ],

    // Show PHP errors in responses. Keep false on the live server.
    'debug' => false,
];
