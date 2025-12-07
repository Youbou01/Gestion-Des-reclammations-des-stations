<?php
// delete_history.php
session_start();

if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
    die('Invalid CSRF token');
}

$jsonFile = 'reclamations.json';

// Clear the JSON file
file_put_contents($jsonFile, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Redirect back to main page
header('Location: index.php');
exit();
?>