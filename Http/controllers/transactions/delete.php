<?php

use Core\App;
use Core\Database;

header('Content-Type: application/json');

$db = App::resolve(Database::class);

try {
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