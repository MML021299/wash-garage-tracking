<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Fetch all transactions
$transactions = $db->query('SELECT * FROM transactions ORDER BY date DESC, time_in DESC')->get();

// Process transactions to format data
$processedTransactions = array_map(function ($transaction) {
  return [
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
}, $transactions);

view("user/transactions/index.view.php", [
  'heading' => 'Transactions',
  'transactions' => $processedTransactions,
  'currentPage' => 'transactions'
]);