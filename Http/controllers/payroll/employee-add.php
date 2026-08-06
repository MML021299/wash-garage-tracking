<?php

use Core\App;
use Core\Database;

header('Content-Type: application/json');

// Redirect non-admins
if (!isset($_SESSION['user']) || $_SESSION['user']['is_admin'] !== 1) {
  http_response_code(403);
  echo json_encode([
    'success' => false,
    'message' => 'Unauthorized access'
  ]);
  exit();
}

$db = App::resolve(Database::class);

try {
  $firstName = trim($_POST['first_name'] ?? '');
  $lastName = trim($_POST['last_name'] ?? '');

  if (empty($firstName)) {
    throw new Exception('First name is required');
  }

  if (empty($lastName)) {
    throw new Exception('Last name is required');
  }

  // Insert employee
  $db->query('
    INSERT INTO employees (first_name, last_name) 
    VALUES (:first_name, :last_name)
  ', [
    'first_name' => $firstName,
    'last_name' => $lastName
  ]);

  $employeeId = $db->lastInsertId();

  // Fetch the newly created employee
  $employee = $db->query('
    SELECT id, first_name, last_name 
    FROM employees 
    WHERE id = :id
  ', ['id' => $employeeId])->find();

  echo json_encode([
    'success' => true,
    'message' => 'Employee added successfully',
    'employee' => $employee
  ]);
} catch (Exception $e) {
  http_response_code(400);
  echo json_encode([
    'success' => false,
    'message' => $e->getMessage()
  ]);
}