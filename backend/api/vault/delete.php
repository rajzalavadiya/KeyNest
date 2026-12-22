<?php
/**
 * POST email, NO
 * Reply: "Deleted", or empty body if the item does not belong to that user.
 */
require __DIR__ . '/../../includes/bootstrap.php';
require_post();

$user   = find_user(required('email'));
$itemId = required('NO');

if (!$user || !ctype_digit($itemId)) {
    respond('');
}

$stmt = db()->prepare('DELETE FROM kn_vault_items WHERE id = ? AND user_id = ?');
$stmt->execute([(int) $itemId, $user['id']]);

respond($stmt->rowCount() > 0 ? 'Deleted' : '');
