<?php
// backend/admin/get_candidates.php
// Publicly accessible to fetch candidate list, but editing is restricted.
// Could also be in a public folder, but placing here for grouping.
// If public need access, we skip checkAuth('admin').
// Let's make a separate public endpoint or just skip auth check here if GET.
include '../config/db.php';
include '../includes/functions.php';
include '../includes/session.php';

// Allow any logged in user to see candidates
checkAuth();

try {
    // Also fetch vote count if admin, or just basic info if voter?
    // For simplicity, we return everything. Voter dashboard needs basic info.
    // Results page needs votes.

    // In a real app, hide votes from voters until election ends.
    // Here we will return all data.

    $stmt = $conn->query("SELECT * FROM candidates ORDER BY id DESC");
    $candidates = $stmt->fetchAll();

    jsonResponse('success', 'Candidates fetched', ['candidates' => $candidates]);
} catch (PDOException $e) {
    jsonResponse('error', 'Database error: ' . $e->getMessage());
}
?>