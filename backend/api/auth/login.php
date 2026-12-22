<?php
/**
 * POST email, password
 * Reply: "exist" on success, empty body otherwise (the app checks for "exist").
 */
require __DIR__ . '/../../includes/bootstrap.php';
require_post();

$loginId  = required('email');
$password = required('password');

$user = find_user($loginId);

respond($user && verify_user_password($user, $password) ? 'exist' : '');
