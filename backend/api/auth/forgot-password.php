<?php
/**
 * Two steps, same URL (kept as-is for the current app):
 *   1. POST email, otp       -> mails the OTP to the account's email
 *   2. POST email, password  -> sets the new password
 *
 * KNOWN ISSUE: the OTP is generated and checked inside the app, so the
 * server cannot tell whether step 2 was preceded by a valid OTP. Anyone
 * who knows a login ID can call step 2 directly. Fixing it needs the
 * server to generate and verify the OTP (see README, "Known issues").
 */
require __DIR__ . '/../../includes/bootstrap.php';
require_post();

$loginId  = required('email');
$otp      = input('otp');
$password = input('password');

$user = find_user($loginId);

if ($otp !== null) {
    if (!$user) {
        respond('Email id does not exist');
    }
    if (!filter_var($loginId, FILTER_VALIDATE_EMAIL)) {
        respond('This account has no email address to send a code to');
    }
    if (!preg_match('/^\d{6}$/', $otp)) {
        respond('');
    }
    $sent = mail(
        $loginId,
        'Your KeyNest verification code',
        'Your verification code: ' . $otp,
        'From: ' . config('mail.from')
    );
    respond($sent ? 'OTP sent successfully' : '');
}

if ($password !== null) {
    if (!$user) {
        respond('');
    }
    set_user_password((int) $user['id'], $password);
    respond('Password has been changed');
}

respond('');
