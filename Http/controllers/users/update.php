<?php

use Core\App;
use Core\Database;
use Core\Validator;

// find corresponding note
$db = App::resolve(Database::class);

// $currentUserId = 3;
$errors = [];

date_default_timezone_set('Asia/Manila');

$currentDateTime = date('Y-m-d h:i A');

// $communication = $db->query('select * from communication where id = :id', [
//   'id' => $_POST['id']
// ])->findOrFail();

// // authorize current user
// authorize($note['user_id'] === $currentUserId);

// // validate the form
// if (! Validator::string($_POST['body'], 1, 1000)) {
//     $errors['body'] = 'A body of no more than 1000 characters is required.';
// }

// if ($_POST['newPassword'] != $_POST['confirmPassword']) {
//   $errors['password'] = 'Passwords do not match';
// }

// // if no validation error, update
// if (count($errors)) {
//   return view("users.view.php", [
//     'heading' => 'Users',
//     // 'note' => $note,
//     'errors' => $errors
//   ]);
// }

// dd($_POST);

$query = 'UPDATE users SET name = :name, username = :username, status = :status, isAdmin = :isAdmin';

$params = [
  'id' => $_POST['id'],
  'name' => $_POST['name'],
  'username' => $_POST['username'],
  'status' => $_POST['status'],
  'isAdmin' => $_POST['isAdmin']
];

if (!empty($_POST['newPassword'])) {
  $query .= ", password = :password";
  $params['password'] = password_hash($_POST['newPassword'], PASSWORD_BCRYPT);
}

$query .= " WHERE id = :id";

$db->query($query, $params);

// $db->query('update users set name = :name, username = :username, password = :password, 
//   status = :status, isAdmin = :isAdmin where id = :id', [
//   'id' => $_POST['id'],
//   'name' => $_POST['name'],
//   'username' => $_POST['username'],
//   'status' => $_POST['status'],
//   'isAdmin' => $_POST['isAdmin'],
//   'password' => password_hash($_POST['newPassword'], PASSWORD_BCRYPT)
// ]);

header('location: /users');
die();
