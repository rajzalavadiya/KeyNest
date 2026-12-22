<?php
/**
 * POST email, oldPassword, password
 * Reply: success message, or empty body if the old password is wrong.
 */
require __DIR__ . '/../../includes/bootstrap.php';
require_post();

$loginId     = required('email');
$oldPassword = required('oldPassword');
$newPassword = required('password');

$user = find_user($loginId);
if (!$user || !verify_user_password($user, $oldPassword)) {
    respond('');
}

set_user_password((int) $user['id'], $newPassword);

respond('Password has been changed');
