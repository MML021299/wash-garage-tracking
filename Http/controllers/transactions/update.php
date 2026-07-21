<?php

use Core\App;
use Core\Database;

header('Content-Type: application/json');

$db = App::resolve(Database::class);

try {
  // Get transaction ID
  $id = $_POST['id'] ?? null;
  if (!$id) {
    throw new Exception('Transaction ID is required');
  }

  // Validate required fields
  $required = ['service', 'amount', 'bay', 'car_model', 'date', 'time_in', 'status'];
  foreach ($required as $field) {
    if (empty($_POST[$field]) && $_POST[$field] !== '0') {
      throw new Exception("$field is required");
    }
  }

  // Validate bay
  $validBays = ['Bay 1', 'Bay 2', 'Bay 3'];
  if (!in_array($_POST['bay'], $validBays)) {
    throw new Exception('Invalid bay selection');
  }

  // Validate status
  $validStatuses = ['Pending', 'In Progress', 'Completed'];
  if (!in_array($_POST['status'], $validStatuses)) {
    throw new Exception('Invalid status selection');
  }

  // Validate amount
  if (!is_numeric($_POST['amount']) || $_POST['amount'] < 0) {
    throw new Exception('Amount must be a positive number');
  }

  // Check if transaction exists
  $existing = $db->query('SELECT id FROM transactions WHERE id = :id', ['id' => $id])->find();
  if (!$existing) {
    throw new Exception('Transaction not found');
  }

  // Prepare data
  $data = [
    'id' => $id,
    'service' => trim($_POST['service']),
    'amount' => floatval($_POST['amount']),
    'bay' => $_POST['bay'],
    'car_model' => trim($_POST['car_model']),
    'date' => $_POST['date'],
    'time_in' => $_POST['time_in'],
    'time_completed' => !empty($_POST['time_completed']) ? $_POST['time_completed'] : null,
    'status' => $_POST['status']
  ];

  // Update in database
  $sql = "UPDATE transactions 
            SET service = :service, 
                amount = :amount, 
                bay = :bay, 
                car_model = :car_model, 
                date = :date, 
                time_in = :time_in, 
                time_completed = :time_completed, 
                status = :status,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id";

  $db->query($sql, $data);

  // Fetch the updated transaction data
  $transaction = $db->query('SELECT * FROM transactions WHERE id = :id', ['id' => $id])->find();

  // Format the transaction data for response
  $formattedTransaction = [
    'id' => $transaction['id'],
    'service' => $transaction['service'],
    'amount' => number_format($transaction['amount'], 2),
    'bay' => $transaction['bay'],
    'car_model' => $transaction['car_model'],
    'date' => $transaction['date'],
    'time_in' => date('h:i A', strtotime($transaction['time_in'])),
    'time_completed' => $transaction['time_completed'] ? date('h:i A', strtotime($transaction['time_completed'])) : '-',
    'status' => $transaction['status'],
    'created_at' => $transaction['created_at'],
  ];

  echo json_encode([
    'success' => true,
    'message' => 'Transaction updated successfully',
    'transaction' => $formattedTransaction
  ]);
} catch (Exception $e) {
  http_response_code(400);
  echo json_encode([
    'success' => false,
    'message' => $e->getMessage()
  ]);
}