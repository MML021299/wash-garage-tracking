<?php

use Core\App;
use Core\Database;

header('Content-Type: application/json');

$db = App::resolve(Database::class);

try {
  // Check if this is a count_only request
  $countOnly = isset($_GET['count_only']) && $_GET['count_only'] === 'true';

  // Build the base query to get ALL transactions
  $sql = '
        SELECT DISTINCT 
            t.*,
            c.name as car_model_name,
            GROUP_CONCAT(s.name ORDER BY s.name SEPARATOR ", ") as service_names
        FROM transactions t
        JOIN car_models c ON t.car_model_id = c.id
        LEFT JOIN transaction_services ts ON t.id = ts.transaction_id
        LEFT JOIN services s ON ts.service_id = s.id
        WHERE 1=1
    ';

  $params = [];

  // Apply filters if any (from currentFilters)
  if (!empty($_GET['bay'])) {
    $sql .= ' AND t.bay = :bay';
    $params['bay'] = $_GET['bay'];
  }

  if (!empty($_GET['status'])) {
    $sql .= ' AND t.status = :status';
    $params['status'] = $_GET['status'];
  }

  if (!empty($_GET['paid'])) {
    $sql .= ' AND t.paid = :paid';
    $params['paid'] = $_GET['paid'];
  }

  if (!empty($_GET['service_code'])) {
    $sql .= ' AND t.service_code LIKE :service_code';
    $params['service_code'] = '%' . $_GET['service_code'] . '%';
  }

  if (isset($_GET['amount_min']) && $_GET['amount_min'] !== '' && is_numeric($_GET['amount_min'])) {
    $sql .= ' AND t.amount >= :amount_min';
    $params['amount_min'] = floatval($_GET['amount_min']);
  }

  if (isset($_GET['amount_max']) && $_GET['amount_max'] !== '' && is_numeric($_GET['amount_max'])) {
    $sql .= ' AND t.amount <= :amount_max';
    $params['amount_max'] = floatval($_GET['amount_max']);
  }

  if (!empty($_GET['date_in_from'])) {
    $sql .= ' AND t.date >= :date_in_from';
    $params['date_in_from'] = $_GET['date_in_from'];
  }

  if (!empty($_GET['date_in_to'])) {
    $sql .= ' AND t.date <= :date_in_to';
    $params['date_in_to'] = $_GET['date_in_to'];
  }

  if (!empty($_GET['date_completed_from'])) {
    $sql .= ' AND t.date_completed >= :date_completed_from';
    $params['date_completed_from'] = $_GET['date_completed_from'];
  }

  if (!empty($_GET['date_completed_to'])) {
    $sql .= ' AND t.date_completed <= :date_completed_to';
    $params['date_completed_to'] = $_GET['date_completed_to'];
  }

  // Add GROUP BY and ORDER BY
  $sql .= ' GROUP BY t.id, c.name';
  $sql .= ' ORDER BY t.date DESC, t.time_in DESC';

  // Execute query - NO LIMIT/OFFSET for export
  $transactions = $db->query($sql, $params)->get();

  // If count_only flag is set, just return the count
  if ($countOnly) {
    echo json_encode([
      'success' => true,
      'count' => count($transactions)
    ]);
    exit;
  }

  // Format transactions for response
  $formattedTransactions = array_map(function ($transaction) {
    $services = $transaction['service_names'] ? explode(', ', $transaction['service_names']) : [];

    // Get the raw amount as a float (not formatted with commas)
    $rawAmount = floatval($transaction['amount']);

    return [
      'Service Code' => $transaction['service_code'] ?? '-',
      'Services' => $services,
      'Amount' => $rawAmount,
      'Bay' => $transaction['bay'],
      'Car Model' => $transaction['car_model_name'],
      'Date In' => date('M d, Y', strtotime($transaction['date'])),
      'Time In' => date('h:i A', strtotime($transaction['time_in'])),
      'Date Completed' => $transaction['date_completed'] ? date('M d, Y', strtotime($transaction['date_completed'])) : '-',
      'Time Completed' => $transaction['time_completed'] ? date('h:i A', strtotime($transaction['time_completed'])) : '-',
      'Status' => $transaction['status'],
      'Paid' => $transaction['paid'] ?? 'No'
    ];
  }, $transactions);

  echo json_encode([
    'success' => true,
    'transactions' => $formattedTransactions,
    'count' => count($formattedTransactions)
  ]);
} catch (Exception $e) {
  http_response_code(400);
  echo json_encode([
    'success' => false,
    'message' => $e->getMessage()
  ]);
}