<?php
header('Content-Type: application/json');

// Database configuration
$host = 'localhost';
$port = '5432';
$dbname = 'your_database_name';
$user = 'postgres';
$password = 'your_postgres_password';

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
    $roles = isset($_POST['roles']) ? json_decode($_POST['roles'], true) : [];

    $errors = [];

    // Validation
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

    if (empty($roles)) {
        $errors['roles'] = 'Please select at least one role';
    }

    // Only proceed with database operations if no validation errors
    if (empty($errors)) {
        // Connect to PostgreSQL
        $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;";
        $pdo = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

        // Check if username already exists
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :username');
        $stmt->execute(['username' => $username]);
        $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existingUser) {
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

    // Prepare role flags (PostgreSQL uses smallint)
    $isAdmin = in_array('Admin', $roles) ? 1 : 0;
    $isScorer = in_array('Scorer', $roles) ? 1 : 0;
    $isReferee = in_array('Referee', $roles) ? 1 : 0;

    // Get next ID for the users table
    $stmt = $pdo->query('SELECT COALESCE(MAX(id), 0) + 1 as next_id FROM users');
    $nextId = $stmt->fetch(PDO::FETCH_ASSOC)['next_id'];

    // Insert new user
    $sql = 'INSERT INTO users(
        id,
        first_name, 
        last_name, 
        username, 
        password, 
        status,
        "isAdmin",
        "isScorer",
        "isReferee"
    ) VALUES(
        :id,
        :firstName, 
        :lastName, 
        :username, 
        :password, 
        :status,
        :isAdmin,
        :isScorer,
        :isReferee
    )';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'id' => $nextId,
        'firstName' => $firstName,
        'lastName' => $lastName,
        'username' => $username,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'status' => 'Active',
        'isAdmin' => $isAdmin,
        'isScorer' => $isScorer,
        'isReferee' => $isReferee
    ]);

    // Success response
    echo json_encode([
        'success' => true,
        'message' => 'Registration successful! Redirecting to login page...'
    ]);
} catch (PDOException $e) {
    error_log('Registration Database Error: ' . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log('Registration Error: ' . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An unexpected error occurred. Please try again later.'
    ]);
}