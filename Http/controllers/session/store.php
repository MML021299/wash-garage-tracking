<?php

header('Content-Type: application/json');

use Core\Authenticator;
use Http\Forms\LoginForm;
use Core\App;
use Core\Database;

try {
    // Get JSON input if using JSON
    $input = json_decode(file_get_contents('php://input'), true);
    $username = $input['username'] ?? $_POST['username'] ?? '';
    $password = $input['password'] ?? $_POST['password'] ?? '';

    $form = LoginForm::validate($attributes = [
        'username' => $username,
        'password' => $password
    ]);

    // Check if user is active before attempting login
    $db = App::resolve(Database::class);
    $user = $db->query('SELECT * FROM users WHERE username = :username', [
        'username' => $attributes['username']
    ])->find();

    if (!$user) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'error' => 'No matching account found for that username and password.'
        ]);
        exit;
    }

    // Check if user is active
    if (!$user['is_active']) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'error' => 'Your account has been deactivated. Please contact an administrator.'
        ]);
        exit;
    }

    $signedIn = (new Authenticator)->attempt(
        $attributes['username'],
        $attributes['password']
    );

    if (!$signedIn) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'error' => 'No matching account found for that username and password.'
        ]);
        exit;
    }

    // Login successful
    echo json_encode([
        'success' => true,
        'message' => 'Login successful!'
    ]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}