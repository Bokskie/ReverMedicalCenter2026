<?php
/**
 * Centralized CORS (Cross-Origin Resource Sharing) Configuration.
 *
 * This script handles CORS headers to allow requests from specified origins.
 * It should be included at the very beginning of any PHP script that acts as an API endpoint.
 */

// List of allowed origins (your Vue development servers and future production domain)
$allowed_origins = [
    'http://localhost:8080',
    'http://localhost:8081',
    'http://localhost:8082',
    'http://localhost:8083',
    // 'https://your-live-domain.com' // Uncomment and replace when you go live
];

if (isset($_SERVER['HTTP_ORIGIN']) && in_array($_SERVER['HTTP_ORIGIN'], $allowed_origins)) {
    header("Access-Control-Allow-Origin: " . $_SERVER['HTTP_ORIGIN']);
}

header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Handle pre-flight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(204); // No Content
    exit;
}
?>