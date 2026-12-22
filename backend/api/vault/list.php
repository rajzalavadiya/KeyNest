<?php
/**
 * POST email
 * Reply: JSON array of { NO, title, date, user, password }
 * (key names kept as the app's MainActivity reads them).
 */
require __DIR__ . '/../../includes/bootstrap.php';
require_post();

$user = find_user(required('email'));
if (!$user) {
    respond([]);
}

$stmt = db()->prepare(
    'SELECT id AS NO, title, saved_on AS date, username AS user, secret AS password
       FROM kn_vault_items
      WHERE user_id = ?
      ORDER BY title'
);
$stmt->execute([$user['id']]);

respond($stmt->fetchAll());
