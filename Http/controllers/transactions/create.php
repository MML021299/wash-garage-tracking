<?php

use Core\App;
use Core\Database;

header('Content-Type: application/json');

$db = App::resolve(Database::class);

try {
  // Validate required fields
  $required = ['services', 'amount', 'bay', 'car_model', 'date_in', 'time_in', 'status', 'paid'];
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
  $validStatuses = ['In Progress', 'Completed'];
  if (!in_array($_POST['status'], $validStatuses)) {
    throw new Exception('Invalid status selection');
  }

  // Validate paid
  $validPaid = ['Yes', 'No'];
  if (!in_array($_POST['paid'], $validPaid)) {
    throw new Exception('Invalid paid selection');
  }

  // Validate amount
  if (!is_numeric($_POST['amount']) || $_POST['amount'] < 0) {
    throw new Exception('Amount must be a positive number');
  }

  // Handle services - array of service names/ids
  $serviceNames = json_decode($_POST['services'], true);
  if (empty($serviceNames) || !is_array($serviceNames)) {
    throw new Exception('At least one service is required');
  }

  // Validate maximum of 6 services
  if (count($serviceNames) > 6) {
    throw new Exception('Maximum of 6 services allowed');
  }

  // Process each service - get or create
  $serviceIds = [];
  $newServices = [];
  foreach ($serviceNames as $serviceName) {
    $serviceName = trim($serviceName);
    if (empty($serviceName)) continue;

    $existingService = $db->query('SELECT id, name FROM services WHERE name = :name', ['name' => $serviceName])->find();

    if ($existingService) {
      $serviceIds[] = $existingService['id'];
    } else {
      // Create new service
      $db->query('INSERT INTO services (name) VALUES (:name)', ['name' => $serviceName]);
      $serviceId = $db->lastInsertId();
      $serviceIds[] = $serviceId;
      $newServices[] = ['id' => $serviceId, 'name' => $serviceName];
    }
  }

  if (empty($serviceIds)) {
    throw new Exception('No valid services provided');
  }

  // Handle car model - get or create
  $carModelName = trim($_POST['car_model']);
  if (empty($carModelName)) {
    throw new Exception('Car model is required');
  }

  $existingCarModel = $db->query('SELECT id FROM car_models WHERE name = :name', ['name' => $carModelName])->find();

  if ($existingCarModel) {
    $carModelId = $existingCarModel['id'];
  } else {
    $db->query('INSERT INTO car_models (name) VALUES (:name)', ['name' => $carModelName]);
    $carModelId = $db->lastInsertId();
  }

  // Prepare data - handle date_completed and time_completed based on status
  $dateCompleted = null;
  $timeCompleted = null;

  if ($_POST['status'] === 'Completed') {
    // Use provided values or current date/time
    $dateCompleted = !empty($_POST['date_completed']) ? $_POST['date_completed'] : date('Y-m-d');
    $timeCompleted = !empty($_POST['time_completed']) ? $_POST['time_completed'] : date('H:i:s');
  }

  // Generate unique service code
  $serviceCode = generateUniqueServiceCode($db);

  // Use the first service ID as the main service_id for backward compatibility
  $mainServiceId = $serviceIds[0];

  $data = [
    'service_id' => $mainServiceId,
    'car_model_id' => $carModelId,
    'amount' => floatval($_POST['amount']),
    'bay' => $_POST['bay'],
    'date' => $_POST['date_in'],
    'time_in' => $_POST['time_in'],
    'time_completed' => $timeCompleted,
    'date_completed' => $dateCompleted,
    'status' => $_POST['status'],
    'paid' => $_POST['paid'],
    'service_code' => $serviceCode
  ];

  // Insert into database
  $sql = "INSERT INTO transactions (service_id, car_model_id, amount, bay, date, time_in, time_completed, date_completed, status, paid, service_code) 
            VALUES (:service_id, :car_model_id, :amount, :bay, :date, :time_in, :time_completed, :date_completed, :status, :paid, :service_code)";

  $db->query($sql, $data);

  // Get the ID of the newly created transaction
  $transactionId = $db->lastInsertId();

  // Insert services into transaction_services junction table
  foreach ($serviceIds as $serviceId) {
    $db->query(
      'INSERT INTO transaction_services (transaction_id, service_id) VALUES (:transaction_id, :service_id)',
      ['transaction_id' => $transactionId, 'service_id' => $serviceId]
    );
  }

  // Fetch the complete transaction data
  $transaction = $db->query('
        SELECT t.*, c.name as car_model_name
        FROM transactions t
        JOIN car_models c ON t.car_model_id = c.id
        WHERE t.id = :id
    ', ['id' => $transactionId])->find();

  // Fetch service names for the transaction
  $transactionServices = $db->query('
        SELECT s.name 
        FROM transaction_services ts
        JOIN services s ON ts.service_id = s.id
        WHERE ts.transaction_id = :transaction_id
        ORDER BY s.name
    ', ['transaction_id' => $transactionId])->get();

  $serviceNamesArray = array_column($transactionServices, 'name');
  $serviceNamesDisplay = implode(', ', $serviceNamesArray);

  // Format the transaction data for response
  $formattedTransaction = [
    'id' => $transaction['id'],
    'service_code' => $transaction['service_code'] ?? '-',
    'services' => $serviceNamesArray,
    'service_names_display' => $serviceNamesDisplay,
    'service_ids' => $serviceIds,
    'amount' => number_format($transaction['amount'], 2),
    'bay' => $transaction['bay'],
    'car_model' => $transaction['car_model_name'],
    'car_model_id' => $transaction['car_model_id'],
    'date_in' => date('M d, Y', strtotime($transaction['date'])),
    'date_in_raw' => $transaction['date'],
    'time_in' => date('h:i A', strtotime($transaction['time_in'])),
    'time_in_raw' => $transaction['time_in'],
    'date_completed' => $transaction['date_completed'] ? date('M d, Y', strtotime($transaction['date_completed'])) : null,
    'date_completed_raw' => $transaction['date_completed'],
    'time_completed' => $transaction['time_completed'] ? date('h:i A', strtotime($transaction['time_completed'])) : '-',
    'time_completed_raw' => $transaction['time_completed'],
    'status' => $transaction['status'],
    'paid' => $transaction['paid'] ?? 'No',
    'created_at' => $transaction['created_at'],
  ];

  echo json_encode([
    'success' => true,
    'message' => 'Transaction created successfully',
    'transaction' => $formattedTransaction,
    'newServices' => $newServices,
    'newCarModel' => ['id' => $carModelId, 'name' => $carModelName]
  ]);
} catch (Exception $e) {
  http_response_code(400);
  echo json_encode([
    'success' => false,
    'message' => $e->getMessage()
  ]);
}

/**
 * Generate a unique service code in format XXXX-XXXX
 * 
 * @param Database $db Database connection
 * @return string Unique service code
 * @throws Exception If unable to generate unique code after multiple attempts
 */
function generateUniqueServiceCode($db)
{
  $maxAttempts = 100;
  $attempts = 0;

  while ($attempts < $maxAttempts) {
    $attempts++;

    // Generate 4 random uppercase letters
    $letters = '';
    for ($i = 0; $i < 4; $i++) {
      $letters .= chr(rand(65, 90)); // A-Z
    }

    // Generate 4 random numbers
    $numbers = '';
    for ($i = 0; $i < 4; $i++) {
      $numbers .= rand(0, 9);
    }

    $serviceCode = $letters . '-' . $numbers;

    // Check if code already exists
    $existing = $db->query('SELECT id FROM transactions WHERE service_code = :service_code', [
      'service_code' => $serviceCode
    ])->find();

    if (!$existing) {
      return $serviceCode;
    }
  }

  throw new Exception('Unable to generate a unique service code after ' . $maxAttempts . ' attempts');
}