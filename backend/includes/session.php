<?php
// backend/includes/session.php
session_start();

function checkAuth($role = null) {
    if (!isset($_SESSION['user_id'])) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
        exit();
    }

    if ($role) {
        if ($_SESSION['role'] !== $role) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'Forbidden']);
            exit();
        }
    }
}
?>
