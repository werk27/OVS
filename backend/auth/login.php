<?php
// backend/auth/login.php
include '../config/db.php';
include '../includes/functions.php';
include '../includes/session.php'; // Starts session

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input)
        $input = $_POST;

    $identifier = sanitize($input['identifier'] ?? '');
    $password = $input['password'] ?? '';

    if (empty($identifier) || empty($password)) {
        jsonResponse('error', 'Identifier and Password are required.');
    }

    // Check User
    $stmt = $conn->prepare("SELECT * FROM users WHERE voter_id = ? OR email = ?");
    $stmt->execute([$identifier, $identifier]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Set Session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['voter_id'] = $user['voter_id'];

        // Return user data (excluding password)
        unset($user['password']);
        jsonResponse('success', 'Login successful', ['user' => $user]);
    } else {
        jsonResponse('error', 'Invalid credentials.');
    }
} else {
    jsonResponse('error', 'Invalid request method.');
}
?>