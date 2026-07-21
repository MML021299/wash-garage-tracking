<?php

use Core\App;
use Core\Database;

header('Content-Type: application/json');

$db = App::resolve(Database::class);
$userId = $_SESSION['user']['user_id'];

try {
  $input = json_decode(file_get_contents('php://input'), true);

  $matchId = $input['match_id'] ?? null;
  $targetUserId = $input['user_id'] ?? null;
  $roles = $input['roles'] ?? [];

  if (!$matchId || !$targetUserId) {
    http_response_code(400);
    echo json_encode([
      'success' => false,
      'message' => 'Match ID and User ID are required'
    ]);
    exit();
  }

  // Check if user is admin
  $user = $db->query("SELECT is_admin FROM users WHERE id = :user_id", [
    'user_id' => $userId
  ])->find();

  $isAdmin = $user && $user['is_admin'] === true;

  // Verify user has permission to update roles (must be match owner or admin)
  $match = $db->query(
    "SELECT id, user_roles FROM matches WHERE id = :match_id AND (user_id = :user_id OR :is_admin = true)",
    [
      'match_id' => $matchId,
      'user_id' => $userId,
      'is_admin' => $isAdmin ? 'true' : 'false'
    ]
  )->find();

  if (!$match) {
    http_response_code(403);
    echo json_encode([
      'success' => false,
      'message' => 'You do not have permission to update user roles for this match'
    ]);
    exit();
  }

  // Get current roles
  $userRoles = json_decode($match['user_roles'] ?? '{}', true);

  // Update roles for this user
  $userRoles[(string)$targetUserId] = $roles;

  // Remove user entry if no roles
  if (empty($roles)) {
    unset($userRoles[(string)$targetUserId]);
  }

  // Save back to database
  $db->query(
    "UPDATE matches SET user_roles = :user_roles, updated_at = CURRENT_TIMESTAMP WHERE id = :match_id",
    [
      'user_roles' => json_encode($userRoles),
      'match_id' => $matchId
    ]
  );

  echo json_encode([
    'success' => true,
    'message' => 'User roles updated successfully',
    'user_id' => $targetUserId,
    'roles' => $roles
  ]);
} catch (Exception $e) {
  error_log('User Role Update Error: ' . $e->getMessage());
  http_response_code(500);
  echo json_encode([
    'success' => false,
    'message' => 'An unexpected error occurred'
  ]);
}