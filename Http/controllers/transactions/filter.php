<?php

use Core\App;
use Core\Database;

header('Content-Type: application/json');

$db = App::resolve(Database::class);

try {
  // Check if this is an export request (no pagination)
  $isExport = isset($_GET['export']) && $_GET['export'] === 'true';
  $countOnly = isset($_GET['count_only']) && $_GET['count_only'] === 'true';

  // Pagination settings (only for non-export requests)
  $perPage = 6;
  $currentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
  $offset = ($currentPage - 1) * $perPage;

  // Build the base query
  $sql = '
        SELECT DISTINCT 
            t.*,
            c.name as car_model_name,
            STRING_AGG(s.name, \', \' ORDER BY s.name) as service_names
        FROM transactions t
        JOIN car_models c ON t.car_model_id = c.id
        LEFT JOIN transaction_services ts ON t.id = ts.transaction_id
        LEFT JOIN services s ON ts.service_id = s.id
        WHERE 1=1
    ';

  $params = [];

  // Apply filters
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

  // Service code filter - exact match or partial
  if (!empty($_GET['service_code'])) {
    $sql .= ' AND t.service_code ILIKE :service_code';
    $params['service_code'] = '%' . $_GET['service_code'] . '%';
  }

  // Amount range
  if (isset($_GET['amount_min']) && $_GET['amount_min'] !== '' && is_numeric($_GET['amount_min'])) {
    $sql .= ' AND t.amount >= :amount_min';
    $params['amount_min'] = floatval($_GET['amount_min']);
  }

  if (isset($_GET['amount_max']) && $_GET['amount_max'] !== '' && is_numeric($_GET['amount_max'])) {
    $sql .= ' AND t.amount <= :amount_max';
    $params['amount_max'] = floatval($_GET['amount_max']);
  }

  // Date In range
  if (!empty($_GET['date_in_from'])) {
    $sql .= ' AND t.date >= :date_in_from';
    $params['date_in_from'] = $_GET['date_in_from'];
  }

  if (!empty($_GET['date_in_to'])) {
    $sql .= ' AND t.date <= :date_in_to';
    $params['date_in_to'] = $_GET['date_in_to'];
  }

  // Date Completed range
  if (!empty($_GET['date_completed_from'])) {
    $sql .= ' AND t.date_completed >= :date_completed_from';
    $params['date_completed_from'] = $_GET['date_completed_from'];
  }

  if (!empty($_GET['date_completed_to'])) {
    $sql .= ' AND t.date_completed <= :date_completed_to';
    $params['date_completed_to'] = $_GET['date_completed_to'];
  }

  // Get total count for pagination
  $countSql = 'SELECT COUNT(DISTINCT t.id) as total FROM transactions t
        JOIN car_models c ON t.car_model_id = c.id
        LEFT JOIN transaction_services ts ON t.id = ts.transaction_id
        LEFT JOIN services s ON ts.service_id = s.id
        WHERE 1=1';

  // Copy the same WHERE conditions to count query
  if (!empty($_GET['bay'])) {
    $countSql .= ' AND t.bay = :bay';
  }
  if (!empty($_GET['status'])) {
    $countSql .= ' AND t.status = :status';
  }
  if (!empty($_GET['paid'])) {
    $countSql .= ' AND t.paid = :paid';
  }
  if (!empty($_GET['service_code'])) {
    $countSql .= ' AND t.service_code ILIKE :service_code';
  }
  if (isset($_GET['amount_min']) && $_GET['amount_min'] !== '' && is_numeric($_GET['amount_min'])) {
    $countSql .= ' AND t.amount >= :amount_min';
  }
  if (isset($_GET['amount_max']) && $_GET['amount_max'] !== '' && is_numeric($_GET['amount_max'])) {
    $countSql .= ' AND t.amount <= :amount_max';
  }
  if (!empty($_GET['date_in_from'])) {
    $countSql .= ' AND t.date >= :date_in_from';
  }
  if (!empty($_GET['date_in_to'])) {
    $countSql .= ' AND t.date <= :date_in_to';
  }
  if (!empty($_GET['date_completed_from'])) {
    $countSql .= ' AND t.date_completed >= :date_completed_from';
  }
  if (!empty($_GET['date_completed_to'])) {
    $countSql .= ' AND t.date_completed <= :date_completed_to';
  }

  // Execute count query
  $totalResult = $db->query($countSql, $params)->find();
  $totalCount = $totalResult['total'] ?? 0;

  // If count_only, return just the count
  if ($countOnly) {
    echo json_encode([
      'success' => true,
      'count' => (int)$totalCount
    ]);
    exit;
  }

  // For export, get all records without pagination
  if ($isExport) {
    $sql .= ' GROUP BY t.id, c.name';
    $sql .= ' ORDER BY t.date DESC, t.time_in DESC';

    $transactions = $db->query($sql, $params)->get();

    $formattedTransactions = array_map(function ($transaction) {
      $services = $transaction['service_names'] ? explode(', ', $transaction['service_names']) : [];
      return [
        'Service Code' => $transaction['service_code'] ?? '-',
        'Services' => $services,
        'Amount' => number_format($transaction['amount'], 2),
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
    exit;
  }

  // Regular paginated response
  $totalPages = ceil($totalCount / $perPage);

  // Add GROUP BY and ORDER BY to main query
  $sql .= ' GROUP BY t.id, c.name';
  $sql .= ' ORDER BY t.date DESC, t.time_in DESC';
  $sql .= ' LIMIT :limit OFFSET :offset';
  $params['limit'] = $perPage;
  $params['offset'] = $offset;

  // Execute query
  $transactions = $db->query($sql, $params)->get();

  // Format transactions for response
  $formattedTransactions = array_map(function ($transaction) {
    $services = $transaction['service_names'] ? explode(', ', $transaction['service_names']) : [];
    return [
      'id' => $transaction['id'],
      'service_code' => $transaction['service_code'] ?? '-',
      'services' => $services,
      'service_names_display' => $transaction['service_names'] ?: '-',
      'amount' => number_format($transaction['amount'], 2),
      'bay' => $transaction['bay'],
      'car_model' => $transaction['car_model_name'],
      'car_model_id' => $transaction['car_model_id'],
      'date_in' => date('M d, Y', strtotime($transaction['date'])),
      'date_in_raw' => $transaction['date'],
      'time_in' => date('h:i A', strtotime($transaction['time_in'])),
      'time_in_raw' => $transaction['time_in'],
      'date_completed' => $transaction['date_completed'] ? date('M d, Y', strtotime($transaction['date_completed'])) : '-',
      'date_completed_raw' => $transaction['date_completed'],
      'time_completed' => $transaction['time_completed'] ? date('h:i A', strtotime($transaction['time_completed'])) : '-',
      'time_completed_raw' => $transaction['time_completed'],
      'status' => $transaction['status'],
      'paid' => $transaction['paid'] ?? 'No',
      'created_at' => $transaction['created_at'],
    ];
  }, $transactions);

  echo json_encode([
    'success' => true,
    'transactions' => $formattedTransactions,
    'count' => count($formattedTransactions),
    'pagination' => [
      'current_page' => $currentPage,
      'total_pages' => (int)$totalPages,
      'total_count' => (int)$totalCount,
      'per_page' => $perPage,
      'offset' => $offset
    ]
  ]);
} catch (Exception $e) {
  http_response_code(400);
  echo json_encode([
    'success' => false,
    'message' => $e->getMessage()
  ]);
}