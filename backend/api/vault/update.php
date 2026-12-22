<?php
/**
 * POST email, NO, title, date, user, password
 * Reply: "Updated", or empty body if the item does not belong to that user.
 */
require __DIR__ . '/../../includes/bootstrap.php';
require_post();

$user     = find_user(required('email'));
$itemId   = required('NO');
$title    = required('title');
$date     = valid_date(required('date'));
$username = required('user');
$secret   = required('password');

if (!$user || $date === null || !ctype_digit($itemId)) {
    respond('');
}

$stmt = db()->prepare(
    'UPDATE kn_vault_items
        SET title = ?, username = ?, secret = ?, saved_on = ?
      WHERE id = ? AND user_id = ?'
);
$stmt->execute([$title, $username, $secret, $date, (int) $itemId, $user['id']]);

// rowCount() is 0 when nothing changed, so check the row exists instead.
$check = db()->prepare('SELECT 1 FROM kn_vault_items WHERE id = ? AND user_id = ?');
$check->execute([(int) $itemId, $user['id']]);

respond($check->fetchColumn() ? 'Updated' : '');
