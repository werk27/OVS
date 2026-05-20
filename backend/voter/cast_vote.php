<?php
// backend/voter/cast_vote.php
include '../config/db.php';
include '../includes/functions.php';
include '../includes/session.php';

checkAuth('voter');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $candidate_id = $input['candidate_id'] ?? '';
    // Assuming single active election with ID 1
    $election_id = 1;
    $user_id = $_SESSION['user_id'];

    if (empty($candidate_id)) {
        jsonResponse('error', 'Candidate selection required.');
    }

    // Check if valid election
    $elecStmt = $conn->prepare("SELECT status FROM elections WHERE id = ?");
    $elecStmt->execute([$election_id]);
    $election = $elecStmt->fetch();

    if (!$election || $election['status'] !== 'active') {
        jsonResponse('error', 'Election is not active.');
    }

    // Check double vote (also enforced by DB constraints, but good to check first)
    $stmt = $conn->prepare("SELECT id FROM votes WHERE user_id = ? AND election_id = ?");
    $stmt->execute([$user_id, $election_id]);

    if ($stmt->rowCount() > 0) {
        jsonResponse('error', 'You have already voted in this election.');
    }

    try {
        $conn->beginTransaction();

        // 1. Insert Vote
        $insertStmt = $conn->prepare("INSERT INTO votes (user_id, candidate_id, election_id) VALUES (?, ?, ?)");
        $insertStmt->execute([$user_id, $candidate_id, $election_id]);

        // 2. Increment Candidate Vote Count (Denormalization optimization)
        $updateStmt = $conn->prepare("UPDATE candidates SET votes = votes + 1 WHERE id = ?");
        $updateStmt->execute([$candidate_id]);

        $conn->commit();
        jsonResponse('success', 'Vote cast successfully!');
    } catch (PDOException $e) {
        $conn->rollBack();
        // Check for duplicate entry error specifically (1062)
        if ($e->getCode() == 23000) {
            jsonResponse('error', 'You have already voted.');
        }
        jsonResponse('error', 'Database error: ' . $e->getMessage());
    }
}
?>