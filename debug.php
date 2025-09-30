<?php
// Simple debug script to check if PHP is working
header('Content-Type: application/json');

echo json_encode([
    'status' => 'PHP is working!',
    'time' => date('Y-m-d H:i:s'),
    'post_data' => $_POST,
    'server' => [
        'PHP_VERSION' => PHP_VERSION,
        'SERVER_SOFTWARE' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'
    ]
]);
?>
