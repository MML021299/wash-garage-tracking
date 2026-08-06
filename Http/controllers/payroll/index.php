<?php

use Core\App;
use Core\Database;

// Redirect non-admins
if (!isset($_SESSION['user']) || $_SESSION['user']['is_admin'] !== 1) {
  header('Location: /transactions');
  exit();
}

$db = App::resolve(Database::class);

// Check if this is an AJAX request
$isAjax = isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false;

// Get all employees for dropdown
$employees = $db->query('SELECT id, first_name, last_name FROM employees ORDER BY first_name, last_name')->get();

// Get selected employee ID (default to first employee if exists)
$selectedEmployeeId = isset($_GET['employee_id']) && is_numeric($_GET['employee_id']) ? (int)$_GET['employee_id'] : null;

// If no employee selected and we have employees, select the first one
if (!$selectedEmployeeId && !empty($employees)) {
  $selectedEmployeeId = $employees[0]['id'];
}

// Get current month and year
$month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('m');
$year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');

// Get attendance for selected employee
$attendance = [];
if ($selectedEmployeeId) {
  $attendanceData = $db->query('
    SELECT date, status 
    FROM attendance 
    WHERE employee_id = :employee_id 
    AND MONTH(date) = :month 
    AND YEAR(date) = :year
  ', [
    'employee_id' => $selectedEmployeeId,
    'month' => $month,
    'year' => $year
  ])->get();

  foreach ($attendanceData as $row) {
    $attendance[$row['date']] = $row['status'];
  }
}

// If this is an AJAX request, return JSON
if ($isAjax) {
  header('Content-Type: application/json');
  echo json_encode([
    'success' => true,
    'employees' => $employees,
    'selectedEmployeeId' => $selectedEmployeeId,
    'attendance' => $attendance,
    'month' => $month,
    'year' => $year
  ]);
  exit;
}

// Otherwise, render the view
view("admin/payroll/index.view.php", [
  'heading' => 'Payroll',
  'currentPage' => 'payroll',
  'employees' => $employees,
  'selectedEmployeeId' => $selectedEmployeeId,
  'attendance' => $attendance,
  'month' => $month,
  'year' => $year
]);