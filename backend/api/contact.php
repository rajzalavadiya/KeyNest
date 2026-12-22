<?php
/**
 * POST name, email, subject, massage   ("massage" is the field name the app sends)
 * Saves the message and forwards it to the inbox set in config.php.
 */
require __DIR__ . '/../includes/bootstrap.php';
require_post();

$name    = required('name');
$email   = required('email');
$subject = required('subject');
$message = required('massage');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond('Please enter a valid email address');
}

$stmt = db()->prepare(
    'INSERT INTO kn_contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)'
);
$stmt->execute([$name, $email, $subject, $message]);

// Strip line breaks so user input cannot add mail headers.
$safeSubject = str_replace(["\r", "\n"], ' ', $subject);
@mail(
    config('mail.contact_inbox'),
    '[KeyNest contact] ' . $safeSubject,
    "From: {$name} <{$email}>\n\n{$message}",
    'From: ' . config('mail.from') . "\r\nReply-To: " . $email
);

respond('Your message has been sent');
