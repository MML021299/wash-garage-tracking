<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Fetch all services for the dropdown
$services = $db->query('SELECT id, name FROM services ORDER BY name')->get();

// Fetch all car models for the dropdown
$carModels = $db->query('SELECT id, name FROM car_models ORDER BY name')->get();

// Fetch all transactions with service name and car model name
$transactions = $db->query('
    SELECT t.*, s.name as service_name, c.name as car_model_name
    FROM transactions t
    JOIN services s ON t.service_id = s.id
    JOIN car_models c ON t.car_model_id = c.id
    ORDER BY t.date DESC, t.time_in DESC
')->get();

// Process transactions to format data
$processedTransactions = array_map(function ($transaction) {
  return [
    'id' => $transaction['id'],
    'service' => $transaction['service_name'],
    'service_id' => $transaction['service_id'],
    'amount' => number_format($transaction['amount'], 2),
    'bay' => $transaction['bay'],
    'car_model' => $transaction['car_model_name'],
    'car_model_id' => $transaction['car_model_id'],
    'date_in' => date('M d, Y', strtotime($transaction['date'])),
    'time_in' => date('h:i A', strtotime($transaction['time_in'])),
    'date_completed' => $transaction['date_completed'] ? date('M d, Y', strtotime($transaction['date_completed'])) : null,
    'time_completed' => $transaction['time_completed'] ? date('h:i A', strtotime($transaction['time_completed'])) : '-',
    'status' => $transaction['status'],
    'paid' => $transaction['paid'] ?? 'No',
    'created_at' => $transaction['created_at'],
  ];
}, $transactions);

view("user/transactions/index.view.php", [
  'heading' => 'Transactions',
  'transactions' => $processedTransactions,
  'services' => $services,
  'carModels' => $carModels,
  'currentPage' => 'transactions'
]);