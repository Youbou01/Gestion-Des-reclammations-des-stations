<?php
session_start();
// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request method');
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Verify CSRF token
if (!isset($_SESSION['csrf_token']) || ($input['csrf_token'] ?? '') !== $_SESSION['csrf_token']) {
    die('Invalid CSRF token');
}
if (!isset($_SESSION['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('Invalid CSRF token');
}

$input = json_decode(file_get_contents('php://input'), true);
$complaintId = $input['complaint_id'] ?? null;

$reclamations = json_decode(file_get_contents('reclamations.json'), true);
$reclamations = array_filter($reclamations, fn($c) => $c['id'] != $complaintId);

file_put_contents('reclamations.json', json_encode(array_values($reclamations), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo json_encode(['success' => true]);
?>