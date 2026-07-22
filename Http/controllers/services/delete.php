<?php

use Core\App;
use Core\Database;

header('Content-Type: application/json');

$db = App::resolve(Database::class);

try {
  $id = $_POST['id'] ?? null;
  if (!$id) {
    throw new Exception('Service ID is required');
  }

  // Check if service exists
  $service = $db->query('SELECT id, name FROM services WHERE id = :id', ['id' => $id])->find();
  if (!$service) {
    throw new Exception('Service not found');
  }

  // Check if service is being used in any transaction
  $inUse = $db->query('SELECT COUNT(*) as count FROM transactions WHERE service_id = :id', ['id' => $id])->find();
  if ($inUse['count'] > 0) {
    throw new Exception('Cannot delete this service because it is being used in ' . $inUse['count'] . ' transaction(s)');
  }

  // Delete the service
  $db->query('DELETE FROM services WHERE id = :id', ['id' => $id]);

  echo json_encode([
    'success' => true,
    'message' => 'Service "' . $service['name'] . '" deleted successfully',
    'service' => $service
  ]);
} catch (Exception $e) {
  http_response_code(400);
  echo json_encode([
    'success' => false,
    'message' => $e->getMessage()
  ]);
}