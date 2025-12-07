<?php
session_start();
// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request method');
}
// Verify CSRF token
if (!isset($_SESSION['csrf_token']) || ($input['csrf_token'] ?? '') !== $_SESSION['csrf_token']) {
    die('Invalid CSRF token');
}
if (!isset($_SESSION['csrf_token']) || ($_POST['csrf_token'] ?? '') !== $_SESSION['csrf_token']) {
    die('Invalid CSRF token');
}
// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

file_put_contents('reclamations.json', json_encode([], JSON_PRETTY_PRINT));
header('Location: index.php');
exit();
?>