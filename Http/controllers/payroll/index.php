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

// ========== PAYROLL CALCULATION ==========

// Get all employees with their attendance and calculate payroll
$payrollData = [];
$allEmployees = $employees;

// Get daily sales (total amount from transactions, excluding unpaid)
$dailySales = [];
$salesData = $db->query('
  SELECT date, COALESCE(SUM(amount), 0) as total_sales
  FROM transactions
  WHERE paid = "Yes"
  AND date BETWEEN :start_date AND :end_date
  GROUP BY date
', [
  'start_date' => date('Y-m-d', strtotime("$year-$month-01")),
  'end_date' => date('Y-m-t', strtotime("$year-$month-01"))
])->get();

foreach ($salesData as $row) {
  $dailySales[$row['date']] = floatval($row['total_sales']);
}

// Get all attendance records for the month for all employees
$allAttendance = [];
$attendanceRecords = $db->query('
  SELECT employee_id, date, status 
  FROM attendance 
  WHERE MONTH(date) = :month 
  AND YEAR(date) = :year
', [
  'month' => $month,
  'year' => $year
])->get();

foreach ($attendanceRecords as $record) {
  $allAttendance[$record['date']][$record['employee_id']] = $record['status'];
}

// Calculate payroll for each employee
$employeePayrollDetails = [];

foreach ($employees as $employee) {
  $employeeId = $employee['id'];

  // Get this employee's attendance
  $employeeAttendance = [];
  foreach ($attendanceRecords as $record) {
    if ($record['employee_id'] == $employeeId) {
      $employeeAttendance[$record['date']] = $record['status'];
    }
  }

  // Get all dates in the month
  $daysInMonth = date('t', strtotime("$year-$month-01"));
  $weeklyPayroll = [];
  $totalMonthlyPayroll = 0;
  $presentDays = 0;
  $absentDays = 0;
  $halfDays = 0;

  // Group by week (Sunday to Saturday)
  for ($day = 1; $day <= $daysInMonth; $day++) {
    $dateStr = date('Y-m-d', strtotime("$year-$month-$day"));
    $dayOfWeek = date('w', strtotime($dateStr)); // 0 = Sunday

    $weekNumber = (int)date('W', strtotime($dateStr));
    $weekKey = $weekNumber;

    if (!isset($weeklyPayroll[$weekKey])) {
      $weeklyPayroll[$weekKey] = [
        'week_number' => $weekNumber,
        'week_start' => date('Y-m-d', strtotime("$year-$month-$day -" . $dayOfWeek . " days")),
        'week_end' => date('Y-m-d', strtotime("$year-$month-$day +" . (6 - $dayOfWeek) . " days")),
        'total_share' => 0,
        'days' => [],
        'days_in_week' => 0
      ];
    }

    $weeklyPayroll[$weekKey]['days_in_week']++;

    // Get status for this day
    $status = $employeeAttendance[$dateStr] ?? null;

    // Count attendance
    if ($status === 'Full Day') {
      $presentDays++;
    } elseif ($status === 'Half Day') {
      $halfDays++;
    } elseif ($status === 'Absent' || $status === null) {
      $absentDays++;
    }

    // Store the attendance status for later calculation
    $weeklyPayroll[$weekKey]['days'][$dateStr] = [
      'status' => $status,
      'sales' => $dailySales[$dateStr] ?? 0,
      'share' => 0 // Will be calculated later
    ];
  }

  $employeePayrollDetails[$employeeId] = [
    'employee_id' => $employeeId,
    'first_name' => $employee['first_name'],
    'last_name' => $employee['last_name'],
    'weekly' => $weeklyPayroll,
    'present_days' => $presentDays,
    'half_days' => $halfDays,
    'absent_days' => $absentDays,
    'total_days' => $presentDays + $halfDays + $absentDays
  ];
}

// Now calculate the actual shares for each day
$dailyShares = [];

for ($day = 1; $day <= $daysInMonth; $day++) {
  $dateStr = date('Y-m-d', strtotime("$year-$month-$day"));
  $sales = $dailySales[$dateStr] ?? 0;

  if ($sales <= 0) continue;

  // Get all employees and their status for this day
  $fullDayEmployees = [];
  $halfDayEmployees = [];
  $absentEmployees = [];

  foreach ($employees as $emp) {
    $empId = $emp['id'];
    $status = null;

    // Find attendance for this employee on this day
    foreach ($attendanceRecords as $record) {
      if ($record['employee_id'] == $empId && $record['date'] == $dateStr) {
        $status = $record['status'];
        break;
      }
    }

    if ($status === 'Full Day') {
      $fullDayEmployees[] = $empId;
    } elseif ($status === 'Half Day') {
      $halfDayEmployees[] = $empId;
    } else {
      $absentEmployees[] = $empId;
    }
  }

  $totalFullDay = count($fullDayEmployees);
  $totalHalfDay = count($halfDayEmployees);
  $totalEmployees = $totalFullDay + $totalHalfDay;

  // If no one is present, skip this day
  if ($totalEmployees == 0) continue;

  // Daily pool = 40% of sales
  $dailyPool = $sales * 0.4;

  // === NEW CORRECT CALCULATION ===
  // Step 1: Calculate base share if everyone present were treated as full day
  // Base share = Daily Pool / Total Present Employees
  $baseShare = $dailyPool / $totalEmployees;

  // Step 2: Half day employees get half of the base share
  // Step 3: The reduced amount (half of base share) from half day employees
  //          is redistributed to full day employees

  $halfDayShare = $baseShare / 2; // Half day employees get half
  $reducedAmount = $halfDayShare; // Amount reduced from each half day employee
  $totalReduced = $totalHalfDay * $reducedAmount; // Total reduced from all half day employees

  // Step 4: Full day employees get base share + redistribution
  $fullDayShare = $baseShare;
  if ($totalFullDay > 0 && $totalReduced > 0) {
    $redistributionPerFullDay = $totalReduced / $totalFullDay;
    $fullDayShare += $redistributionPerFullDay;
  }

  // Assign shares
  $shares = [];

  // Full day employees get fullDayShare
  foreach ($fullDayEmployees as $empId) {
    $shares[$empId] = $fullDayShare;
  }

  // Half day employees get halfDayShare
  foreach ($halfDayEmployees as $empId) {
    $shares[$empId] = $halfDayShare;
  }

  // Absent employees get 0
  foreach ($absentEmployees as $empId) {
    $shares[$empId] = 0;
  }

  // Store the shares for this day
  $dailyShares[$dateStr] = $shares;
}

// Now assign the calculated shares to each employee's weekly payroll
foreach ($employees as $employee) {
  $employeeId = $employee['id'];

  for ($day = 1; $day <= $daysInMonth; $day++) {
    $dateStr = date('Y-m-d', strtotime("$year-$month-$day"));
    $weekNumber = (int)date('W', strtotime($dateStr));
    $weekKey = $weekNumber;

    // Find this employee's share for this day
    $share = 0;
    if (isset($dailyShares[$dateStr][$employeeId])) {
      $share = $dailyShares[$dateStr][$employeeId];
    }

    // Update the employee's weekly payroll
    if (isset($employeePayrollDetails[$employeeId]['weekly'][$weekKey]['days'][$dateStr])) {
      $employeePayrollDetails[$employeeId]['weekly'][$weekKey]['days'][$dateStr]['share'] = $share;
      $employeePayrollDetails[$employeeId]['weekly'][$weekKey]['total_share'] += $share;
    }
  }
}

// Recalculate total monthly payroll and prepare final data
$payrollData = [];
foreach ($employeePayrollDetails as $empId => $data) {
  $totalMonthly = 0;
  foreach ($data['weekly'] as $weekKey => $week) {
    $totalMonthly += $week['total_share'];
  }

  $data['total_monthly'] = $totalMonthly;
  $payrollData[] = $data;
}

// Sort payroll data by total monthly payroll (highest first)
usort($payrollData, function ($a, $b) {
  return $b['total_monthly'] <=> $a['total_monthly'];
});

// If this is an AJAX request, return JSON
if ($isAjax) {
  header('Content-Type: application/json');
  echo json_encode([
    'success' => true,
    'employees' => $employees,
    'selectedEmployeeId' => $selectedEmployeeId,
    'attendance' => $attendance,
    'month' => $month,
    'year' => $year,
    'payrollData' => $payrollData,
    'dailySales' => $dailySales,
    'dailyShares' => $dailyShares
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
  'year' => $year,
  'payrollData' => $payrollData,
  'dailySales' => $dailySales,
  'dailyShares' => $dailyShares,
  'daysInMonth' => date('t', strtotime("$year-$month-01"))
]);