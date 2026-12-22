<?php
/**
 * POST name, email, password
 * Reply: success message, or empty body if the account already exists.
 */
require __DIR__ . '/../../includes/bootstrap.php';
require_post();

$name     = required('name');
$loginId  = required('email');
$password = required('password');

if (find_user($loginId)) {
    respond('');
}

$stmt = db()->prepare('INSERT INTO kn_users (name, login_id, password_hash) VALUES (?, ?, ?)');
$stmt->execute([$name, $loginId, password_hash($password, PASSWORD_DEFAULT)]);

respond('Sign up successful');
