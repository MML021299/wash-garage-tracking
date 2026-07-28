<?php

use Core\App;
use Core\Database;

header('Content-Type: application/json');

// Check if user is admin
if (!isset($_SESSION['user']) || !isset($_SESSION['user']['is_admin']) || $_SESSION['user']['is_admin'] !== true) {
  http_response_code(403);
  echo json_encode([
    'success' => false,
    'message' => 'Unauthorized. Only administrators can delete users.'
  ]);
  exit;
}

$db = App::resolve(Database::class);

try {
  $id = $_POST['id'] ?? null;
  if (!$id) {
    throw new Exception('User ID is required');
  }

  // Prevent deleting yourself
  if ($id == $_SESSION['user']['user_id']) {
    throw new Exception('You cannot delete your own account');
  }

  // Check if user exists
  $user = $db->query('SELECT id, username FROM users WHERE id = :id', ['id' => $id])->find();
  if (!$user) {
    throw new Exception('User not found');
  }

  // Delete the user
  $db->query('DELETE FROM users WHERE id = :id', ['id' => $id]);

  echo json_encode([
    'success' => true,
    'message' => 'User "' . $user['username'] . '" deleted successfully'
  ]);
} catch (Exception $e) {
  http_response_code(400);
  echo json_encode([
    'success' => false,
    'message' => $e->getMessage()
  ]);
}