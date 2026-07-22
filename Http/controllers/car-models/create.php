<?php

use Core\App;
use Core\Database;

header('Content-Type: application/json');

$db = App::resolve(Database::class);

try {
  $carModelName = trim($_POST['name'] ?? '');

  if (empty($carModelName)) {
    throw new Exception('Car model name is required');
  }

  // Check if car model already exists
  $existingCarModel = $db->query('SELECT id, name FROM car_models WHERE name = :name', ['name' => $carModelName])->find();

  if ($existingCarModel) {
    echo json_encode([
      'success' => true,
      'message' => 'Car model already exists',
      'carModel' => $existingCarModel,
      'exists' => true
    ]);
    exit;
  }

  // Insert new car model
  $db->query('INSERT INTO car_models (name) VALUES (:name)', ['name' => $carModelName]);
  $carModelId = $db->lastInsertId();

  // Fetch the newly created car model
  $carModel = $db->query('SELECT id, name FROM car_models WHERE id = :id', ['id' => $carModelId])->find();

  echo json_encode([
    'success' => true,
    'message' => 'Car model added successfully',
    'carModel' => $carModel,
    'exists' => false
  ]);
} catch (Exception $e) {
  http_response_code(400);
  echo json_encode([
    'success' => false,
    'message' => $e->getMessage()
  ]);
}