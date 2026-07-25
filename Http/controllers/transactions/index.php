<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Check if this is an AJAX request
$isAjax = isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false;

// Pagination settings
$perPage = 6;
$currentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($currentPage - 1) * $perPage;

// Fetch all services for the dropdown
$services = $db->query('SELECT id, name FROM services ORDER BY name')->get();

// Fetch all car models for the dropdown
$carModels = $db->query('SELECT id, name FROM car_models ORDER BY name')->get();

// Get total count of transactions
$totalCount = $db->query('SELECT COUNT(DISTINCT t.id) as total FROM transactions t')->find();
$totalPages = ceil($totalCount['total'] / $perPage);

// Ensure current page is within bounds
if ($currentPage < 1) {
  $currentPage = 1;
  $offset = 0;
} elseif ($currentPage > $totalPages && $totalPages > 0) {
  $currentPage = $totalPages;
  $offset = ($currentPage - 1) * $perPage;
}

// Fetch transactions with pagination
$transactions = $db->query('
    SELECT DISTINCT 
        t.*,
        c.name as car_model_name,
        STRING_AGG(s.name, \', \' ORDER BY s.name) as service_names
    FROM transactions t
    JOIN car_models c ON t.car_model_id = c.id
    LEFT JOIN transaction_services ts ON t.id = ts.transaction_id
    LEFT JOIN services s ON ts.service_id = s.id
    GROUP BY t.id, c.name
    ORDER BY t.date DESC, t.time_in DESC
    LIMIT :limit OFFSET :offset
', [
  'limit' => $perPage,
  'offset' => $offset
])->get();

// Process transactions to format data
$processedTransactions = array_map(function ($transaction) {
  return [
    'id' => $transaction['id'],
    'service_code' => $transaction['service_code'] ?? '-',
    'services' => $transaction['service_names'] ? explode(', ', $transaction['service_names']) : [],
    'service_names_display' => $transaction['service_names'] ?: '-',
    'amount' => number_format($transaction['amount'], 2),
    'bay' => $transaction['bay'],
    'car_model' => $transaction['car_model_name'],
    'car_model_id' => $transaction['car_model_id'],
    'date_in' => date('M d, Y', strtotime($transaction['date'])),
    'date_in_raw' => $transaction['date'], // Raw date for sorting
    'time_in' => date('h:i A', strtotime($transaction['time_in'])),
    'time_in_raw' => $transaction['time_in'], // Raw time for sorting
    'date_completed' => $transaction['date_completed'] ? date('M d, Y', strtotime($transaction['date_completed'])) : null,
    'date_completed_raw' => $transaction['date_completed'],
    'time_completed' => $transaction['time_completed'] ? date('h:i A', strtotime($transaction['time_completed'])) : '-',
    'time_completed_raw' => $transaction['time_completed'],
    'status' => $transaction['status'],
    'paid' => $transaction['paid'] ?? 'No',
    'created_at' => $transaction['created_at'],
  ];
}, $transactions);

// Get service IDs for each transaction for editing
$transactionsWithServiceIds = array_map(function ($transaction) use ($db) {
  $serviceIds = $db->query('
        SELECT service_id FROM transaction_services 
        WHERE transaction_id = :transaction_id
    ', ['transaction_id' => $transaction['id']])->get();

  $transaction['service_ids'] = array_column($serviceIds, 'service_id');
  return $transaction;
}, $processedTransactions);

// If this is an AJAX request, return JSON
if ($isAjax) {
  header('Content-Type: application/json');
  echo json_encode([
    'success' => true,
    'transactions' => $transactionsWithServiceIds,
    'pagination' => [
      'current_page' => $currentPage,
      'total_pages' => $totalPages,
      'total_count' => (int)$totalCount['total'],
      'per_page' => $perPage,
      'offset' => $offset
    ]
  ]);
  exit;
}

// Otherwise, render the view
view("user/transactions/index.view.php", [
  'heading' => 'Transactions',
  'transactions' => $transactionsWithServiceIds,
  'services' => $services,
  'carModels' => $carModels,
  'currentPage' => 'transactions',
  'pagination' => [
    'current_page' => $currentPage,
    'total_pages' => $totalPages,
    'total_count' => (int)$totalCount['total'],
    'per_page' => $perPage,
    'offset' => $offset
  ]
]);