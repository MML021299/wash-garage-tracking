<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// header('Content-Type: application/json');

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
    exit();
}

try {
    // Get POST data
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName = trim($_POST['lastName'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';

    $errors = [];

    // Validation - Simple and practical
    if (empty($firstName)) {
        $errors['firstName'] = 'First name is required';
    } elseif (strlen($firstName) > 255) {
        $errors['firstName'] = 'First name is too long (max 255 characters)';
    }

    if (empty($lastName)) {
        $errors['lastName'] = 'Last name is required';
    } elseif (strlen($lastName) > 255) {
        $errors['lastName'] = 'Last name is too long (max 255 characters)';
    }

    if (empty($username)) {
        $errors['username'] = 'Username is required';
    } elseif (strlen($username) < 3) {
        $errors['username'] = 'Username must be at least 3 characters';
    } elseif (strlen($username) > 50) {
        $errors['username'] = 'Username is too long (max 50 characters)';
    }

    if (empty($password)) {
        $errors['password'] = 'Password is required';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters long';
    }

    if (empty($confirmPassword)) {
        $errors['confirmPassword'] = 'Please confirm your password';
    } elseif ($password !== $confirmPassword) {
        $errors['confirmPassword'] = 'Passwords do not match';
    }

    // Only proceed with database operations if no validation errors
    if (empty($errors)) {
        // Check if username already exists
        $user = $db->query('SELECT * FROM users WHERE username = :username', [
            'username' => $username
        ])->find();

        if ($user) {
            $errors['username'] = 'Username already exists';
        }
    }

    // If there are validation errors, return them
    if (!empty($errors)) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => 'Please fix the validation errors',
            'errors' => $errors
        ]);
        exit();
    }

    // Insert new user
    $db->query(
        'INSERT INTO users(
            first_name, 
            last_name, 
            username, 
            password, 
            is_admin,
            is_active
        ) VALUES(
            :firstName, 
            :lastName, 
            :username, 
            :password, 
            :is_admin,
            :is_active
        )',
        [
            'firstName' => $firstName,
            'lastName' => $lastName,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'is_admin' => false,
            'is_active' => false
        ]
    );

    // Success response
    echo json_encode([
        'success' => true,
        'message' => 'Registration successful! You can now login with your credentials.'
    ]);
} catch (Exception $e) {
    error_log('Registration Error: ' . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An unexpected error occurred. Please try again later.'
    ]);
}
