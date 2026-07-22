<?php

use Core\App;
use Core\Database;

header('Content-Type: application/json');

$db = App::resolve(Database::class);

try {
  $id = $_POST['id'] ?? null;
  if (!$id) {
    throw new Exception('Car model ID is required');
  }

  // Check if car model exists
  $carModel = $db->query('SELECT id, name FROM car_models WHERE id = :id', ['id' => $id])->find();
  if (!$carModel) {
    throw new Exception('Car model not found');
  }

  // Check if car model is being used in any transaction
  $inUse = $db->query('SELECT COUNT(*) as count FROM transactions WHERE car_model_id = :id', ['id' => $id])->find();
  if ($inUse['count'] > 0) {
    throw new Exception('Cannot delete this car model because it is being used in ' . $inUse['count'] . ' transaction(s)');
  }

  // Delete the car model
  $db->query('DELETE FROM car_models WHERE id = :id', ['id' => $id]);

  echo json_encode([
    'success' => true,
    'message' => 'Car model "' . $carModel['name'] . '" deleted successfully',
    'carModel' => $carModel
  ]);
} catch (Exception $e) {
  http_response_code(400);
  echo json_encode([
    'success' => false,
    'message' => $e->getMessage()
  ]);
}