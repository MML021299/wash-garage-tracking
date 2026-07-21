<?php

use Core\App;
use Core\Database;

header('Content-Type: application/json');

$db = App::resolve(Database::class);
$userId = $_SESSION['user']['user_id'] ?? null;

try {
  if (!$userId) {
    echo json_encode([
      'success' => false,
      'is_admin' => false,
      'message' => 'User not logged in'
    ]);
    exit();
  }

  $user = $db->query("SELECT is_admin FROM users WHERE id = :user_id", [
    'user_id' => $userId
  ])->find();

  $isAdmin = $user && $user['is_admin'] === true;

  echo json_encode([
    'success' => true,
    'is_admin' => $isAdmin
  ]);
} catch (Exception $e) {
  error_log('Check Admin Error: ' . $e->getMessage());
  echo json_encode([
    'success' => false,
    'is_admin' => false,
    'message' => 'Failed to check admin status'
  ]);
}