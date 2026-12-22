<?php
/**
 * POST email, title, date, user, password
 * Reply: "Submitted", or empty body on failure.
 */
require __DIR__ . '/../../includes/bootstrap.php';
require_post();

$user     = find_user(required('email'));
$title    = required('title');
$date     = valid_date(required('date'));
$username = required('user');
$secret   = required('password');

if (!$user || $date === null) {
    respond('');
}

$stmt = db()->prepare(
    'INSERT INTO kn_vault_items (user_id, title, username, secret, saved_on) VALUES (?, ?, ?, ?, ?)'
);
$stmt->execute([$user['id'], $title, $username, $secret, $date]);

respond('Submitted');
