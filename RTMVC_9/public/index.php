<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once dirname(__DIR__) . '/app/bootstrap.php';

try {
    $app = new App();
} catch (Exception $e) {
    error_log("Fatal error: " . $e->getMessage());
    http_response_code(500);
    echo "Sistem mengalami gangguan. Silakan coba lagi nanti.";
}