<?php

use Core\App;
use Core\Database;

header('Content-Type: application/json');

// Check if user is admin
if (!isset($_SESSION['user']) || !isset($_SESSION['user']['is_admin']) || $_SESSION['user']['is_admin'] !== true) {
  http_response_code(403);
  echo json_encode([
    'success' => false,
    'message' => 'Unauthorized. Only administrators can update users.'
  ]);
  exit;
}

$db = App::resolve(Database::class);

try {
  $id = $_POST['id'] ?? null;
  if (!$id) {
    throw new Exception('User ID is required');
  }

  // Check if user exists
  $existingUser = $db->query('SELECT * FROM users WHERE id = :id', ['id' => $id])->find();
  if (!$existingUser) {
    throw new Exception('User not found');
  }

  // Prevent admin from changing their own admin status or deactivating themselves
  if ($id == $_SESSION['user']['user_id']) {
    $isAdmin = isset($_POST['is_admin']) && $_POST['is_admin'] == '1' ? 'true' : 'false';
    $isActive = isset($_POST['is_active']) && $_POST['is_active'] == '1' ? 'true' : 'false';

    if (!$isAdmin) {
      throw new Exception('You cannot remove your own admin privileges');
    }
    if (!$isActive) {
      throw new Exception('You cannot deactivate your own account');
    }
  }

  $firstName = trim($_POST['first_name'] ?? '');
  $lastName = trim($_POST['last_name'] ?? '');
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  $isAdmin = isset($_POST['is_admin']) && $_POST['is_admin'] == '1' ? 'true' : 'false';
  $isActive = isset($_POST['is_active']) && $_POST['is_active'] == '1' ? 'true' : 'false';

  $errors = [];

  if (empty($firstName)) {
    $errors['first_name'] = 'First name is required';
  }
  if (empty($lastName)) {
    $errors['last_name'] = 'Last name is required';
  }
  if (empty($username)) {
    $errors['username'] = 'Username is required';
  }

  // Check if username already exists (excluding current user)
  if (!empty($username) && $username !== $existingUser['username']) {
    $existingUsername = $db->query('SELECT id FROM users WHERE username = :username AND id != :id', [
      'username' => $username,
      'id' => $id
    ])->find();

    if ($existingUsername) {
      $errors['username'] = 'Username is already taken';
    }
  }

  if (!empty($errors)) {
    http_response_code(422);
    echo json_encode([
      'success' => false,
      'message' => 'Validation failed',
      'errors' => $errors
    ]);
    exit;
  }

  // Build update query
  $updateFields = [
    'first_name' => $firstName,
    'last_name' => $lastName,
    'username' => $username,
    'is_admin' => $isAdmin,
    'is_active' => $isActive,
    'id' => $id
  ];

  $sql = 'UPDATE users SET 
            first_name = :first_name, 
            last_name = :last_name, 
            username = :username, 
            is_admin = :is_admin, 
            is_active = :is_active';

  // Include password if provided
  if (!empty($password)) {
    $sql .= ', password = :password';
    $updateFields['password'] = password_hash($password, PASSWORD_BCRYPT);
  }

  $sql .= ' WHERE id = :id';

  $db->query($sql, $updateFields);

  // If updating current user's session data
  if ($id == $_SESSION['user']['user_id']) {
    $_SESSION['user']['first_name'] = $firstName;
    $_SESSION['user']['last_name'] = $lastName;
    $_SESSION['user']['username'] = $username;
    $_SESSION['user']['is_admin'] = $isAdmin;
  }

  echo json_encode([
    'success' => true,
    'message' => 'User updated successfully'
  ]);
} catch (Exception $e) {
  http_response_code(400);
  echo json_encode([
    'success' => false,
    'message' => $e->getMessage()
  ]);
}