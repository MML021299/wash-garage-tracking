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
  $employeeId = isset($_POST['employee_id']) ? (int)$_POST['employee_id'] : null;
  $date = $_POST['date'] ?? null;
  $status = $_POST['status'] ?? null;

  if (!$employeeId) {
    throw new Exception('Employee ID is required');
  }

  if (!$date) {
    throw new Exception('Date is required');
  }

  $validStatuses = ['Full Day', 'Half Day', 'Absent'];
  if (!in_array($status, $validStatuses)) {
    throw new Exception('Invalid status');
  }

  // Check if employee exists
  $employee = $db->query('SELECT id FROM employees WHERE id = :id', ['id' => $employeeId])->find();
  if (!$employee) {
    throw new Exception('Employee not found');
  }

  // Check if attendance record exists
  $existing = $db->query('
    SELECT id FROM attendance 
    WHERE employee_id = :employee_id AND date = :date
  ', [
    'employee_id' => $employeeId,
    'date' => $date
  ])->find();

  if ($existing) {
    // Update existing record
    $db->query('
      UPDATE attendance 
      SET status = :status 
      WHERE employee_id = :employee_id AND date = :date
    ', [
      'status' => $status,
      'employee_id' => $employeeId,
      'date' => $date
    ]);
  } else {
    // Insert new record
    $db->query('
      INSERT INTO attendance (employee_id, date, status) 
      VALUES (:employee_id, :date, :status)
    ', [
      'employee_id' => $employeeId,
      'date' => $date,
      'status' => $status
    ]);
  }

  echo json_encode([
    'success' => true,
    'message' => 'Attendance updated successfully',
    'employee_id' => $employeeId,
    'date' => $date,
    'status' => $status
  ]);
} catch (Exception $e) {
  http_response_code(400);
  echo json_encode([
    'success' => false,
    'message' => $e->getMessage()
  ]);
}