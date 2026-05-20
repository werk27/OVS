<?php
// backend/admin/add_candidate.php
include '../config/db.php';
include '../includes/functions.php';
include '../includes/session.php';

checkAuth('admin'); // Only admin

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input)
        $input = $_POST;

    $name = sanitize($input['name'] ?? '');
    $party = sanitize($input['party'] ?? '');
    $photo_url = sanitize($input['photoUrl'] ?? '');
    // Default election ID to 1 for this simple version
    $election_id = 1;

    if (empty($name) || empty($party)) {
        jsonResponse('error', 'Name and Party are required.');
    }

    try {
        $stmt = $conn->prepare("INSERT INTO candidates (name, party, photo_url, election_id) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $party, $photo_url, $election_id])) {
            jsonResponse('success', 'Candidate added successfully.');
        } else {
            jsonResponse('error', 'Failed to add candidate.');
        }
    } catch (PDOException $e) {
        jsonResponse('error', 'Database error: ' . $e->getMessage());
    }
} else {
    jsonResponse('error', 'Invalid request method.');
}
?>