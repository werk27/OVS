<?php
// backend/auth/register.php
include '../config/db.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get raw POST data (since we might send JSON from frontend)
    $input = json_decode(file_get_contents('php://input'), true);

    // Fallback to $_POST if not JSON
    if (!$input) {
        $input = $_POST;
    }

    $name = sanitize($input['name'] ?? '');
    $voter_id = sanitize($input['voterId'] ?? ''); // Maps to voterId from frontend
    $email = sanitize($input['email'] ?? '');
    $password = $input['password'] ?? '';

    if (empty($name) || empty($voter_id) || empty($email) || empty($password)) {
        jsonResponse('error', 'All fields are required.');
    }

    // Check if voter_id or email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE voter_id = ? OR email = ?");
    $stmt->execute([$voter_id, $email]);

    if ($stmt->rowCount() > 0) {
        jsonResponse('error', 'Voter ID or Email already exists.');
    }

    // Hash Password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert User
    try {
        $stmt = $conn->prepare("INSERT INTO users (name, voter_id, email, password, role) VALUES (?, ?, ?, ?, 'voter')");
        if ($stmt->execute([$name, $voter_id, $email, $hashed_password])) {
            jsonResponse('success', 'Registration successful! Please login.');
        } else {
            jsonResponse('error', 'Registration failed. Please try again.');
        }
    } catch (PDOException $e) {
        jsonResponse('error', 'Database error: ' . $e->getMessage());
    }
} else {
    jsonResponse('error', 'Invalid request method.');
}
?>