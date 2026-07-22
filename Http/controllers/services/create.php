<?php

use Core\App;
use Core\Database;

header('Content-Type: application/json');

$db = App::resolve(Database::class);

try {
  $serviceName = trim($_POST['name'] ?? '');

  if (empty($serviceName)) {
    throw new Exception('Service name is required');
  }

  // Check if service already exists
  $existingService = $db->query('SELECT id, name FROM services WHERE name = :name', ['name' => $serviceName])->find();

  if ($existingService) {
    echo json_encode([
      'success' => true,
      'message' => 'Service already exists',
      'service' => $existingService,
      'exists' => true
    ]);
    exit;
  }

  // Insert new service
  $db->query('INSERT INTO services (name) VALUES (:name)', ['name' => $serviceName]);
  $serviceId = $db->lastInsertId();

  // Fetch the newly created service
  $service = $db->query('SELECT id, name FROM services WHERE id = :id', ['id' => $serviceId])->find();

  echo json_encode([
    'success' => true,
    'message' => 'Service added successfully',
    'service' => $service,
    'exists' => false
  ]);
} catch (Exception $e) {
  http_response_code(400);
  echo json_encode([
    'success' => false,
    'message' => $e->getMessage()
  ]);
}