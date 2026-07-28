<?php

use Core\App;
use Core\Database;

// Check if user is admin
if (!isset($_SESSION['user']) || !isset($_SESSION['user']['is_admin']) || $_SESSION['user']['is_admin'] !== true) {
  http_response_code(403);
  echo json_encode([
    'success' => false,
    'message' => 'Unauthorized. Only administrators can access this page.'
  ]);
  exit;
}

$db = App::resolve(Database::class);

// Check if this is an AJAX request
$isAjax = isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false;

// Pagination settings
$perPage = 6;
$currentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($currentPage - 1) * $perPage;

// Get total count of users
$totalCount = $db->query('SELECT COUNT(*) as total FROM users')->find();
$totalPages = ceil($totalCount['total'] / $perPage);

// Ensure current page is within bounds
if ($currentPage < 1) {
  $currentPage = 1;
  $offset = 0;
} elseif ($currentPage > $totalPages && $totalPages > 0) {
  $currentPage = $totalPages;
  $offset = ($currentPage - 1) * $perPage;
}

// Fetch users with pagination - explicitly select id
$users = $db->query('
    SELECT id, first_name, last_name, username, is_admin, is_active, created_at
    FROM users
    ORDER BY created_at DESC
    LIMIT :limit OFFSET :offset
', [
  'limit' => $perPage,
  'offset' => $offset
])->get();

// If this is an AJAX request, return JSON
if ($isAjax) {
  header('Content-Type: application/json');
  echo json_encode([
    'success' => true,
    'users' => $users,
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
view("admin/users/index.view.php", [
  'heading' => 'User Management',
  'users' => $users,
  'currentPage' => 'users',
  'pagination' => [
    'current_page' => $currentPage,
    'total_pages' => $totalPages,
    'total_count' => (int)$totalCount['total'],
    'per_page' => $perPage,
    'offset' => $offset
  ]
]);