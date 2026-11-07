<?php

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/User.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../hyrja.php');
    exit;
}

if (($_SESSION['user_role'] ?? '') !== 'admin') {
    http_response_code(403);
    exit('Kjo faqe është vetëm për administratorin.');
}

function adminDatabase(): PDO
{
    $db = Database::connect();
    $users = new User($db);

    if (!$users->isAdmin($_SESSION['user_id'])) {
        unset($_SESSION['user_role']);
        http_response_code(403);
        exit('Kjo faqe është vetëm për administratorin.');
    }

    return $db;
}
