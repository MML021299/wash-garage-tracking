<?php

use Core\App;
use Core\Database;
use Core\Transaction;

header('Content-Type: application/json');

$db = App::resolve(Database::class);

try {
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

  // Prepare data
  $data = [
    'service' => trim($_POST['service']),
    'amount' => floatval($_POST['amount']),
    'bay' => $_POST['bay'],
    'car_model' => trim($_POST['car_model']),
    'date' => $_POST['date'],
    'time_in' => $_POST['time_in'],
    'time_completed' => !empty($_POST['time_completed']) ? $_POST['time_completed'] : null,
    'status' => $_POST['status']
  ];

  // Insert into database
  $sql = "INSERT INTO transactions (service, amount, bay, car_model, date, time_in, time_completed, status) 
            VALUES (:service, :amount, :bay, :car_model, :date, :time_in, :time_completed, :status)";

  $db->query($sql, $data);

  // Get the ID of the newly created transaction
  $transactionId = $db->lastInsertId();

  // Fetch the complete transaction data
  $transaction = $db->query('SELECT * FROM transactions WHERE id = :id', ['id' => $transactionId])->find();

  // Format the transaction data for response (matching the format in index.php)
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
    'message' => 'Transaction created successfully',
    'transaction' => $formattedTransaction
  ]);
} catch (Exception $e) {
  http_response_code(400);
  echo json_encode([
    'success' => false,
    'message' => $e->getMessage()
  ]);
}