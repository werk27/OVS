<?php
// backend/admin/delete_candidate.php
include '../config/db.php';
include '../includes/functions.php';
include '../includes/session.php';

checkAuth('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $id = $input['id'] ?? '';

    if (empty($id)) {
        jsonResponse('error', 'Candidate ID required.');
    }

    try {
        $stmt = $conn->prepare("DELETE FROM candidates WHERE id = ?");
        if ($stmt->execute([$id])) {
            jsonResponse('success', 'Candidate deleted successfully.');
        } else {
            jsonResponse('error', 'Failed to delete candidate.');
        }
    } catch (PDOException $e) {
        jsonResponse('error', 'Database error: ' . $e->getMessage());
    }
}
?>