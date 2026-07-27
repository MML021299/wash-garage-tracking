<?php

use Core\App;
use Core\Database;

header('Content-Type: application/json');

$db = App::resolve(Database::class);

try {
  // Verify user is admin (double-check)
  if (!isset($_SESSION['user']) || !isset($_SESSION['user']['is_admin']) || $_SESSION['user']['is_admin'] !== true) {
    http_response_code(403);
    echo json_encode([
      'success' => false,
      'message' => 'Unauthorized. Only administrators can delete transactions.'
    ]);
    exit;
  }

  $id = $_POST['id'] ?? null;
  if (!$id) {
    throw new Exception('Transaction ID is required');
  }

  // Check if transaction exists
  $existing = $db->query('SELECT id FROM transactions WHERE id = :id', ['id' => $id])->find();
  if (!$existing) {
    throw new Exception('Transaction not found');
  }

  // Delete transaction
  $db->query('DELETE FROM transactions WHERE id = :id', ['id' => $id]);

  echo json_encode([
    'success' => true,
    'message' => 'Transaction deleted successfully'
  ]);
} catch (Exception $e) {
  http_response_code(400);
  echo json_encode([
    'success' => false,
    'message' => $e->getMessage()
  ]);
}