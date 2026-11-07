<?php

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/User.php';

// Pa hyre ne llogari nuk mund te hapet paneli.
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

    // E kontrollojme rolin ne databaze, sepse mund te kete ndryshuar pas hyrjes.
    if (!$users->isAdmin($_SESSION['user_id'])) {
        unset($_SESSION['user_role']);
        http_response_code(403);
        exit('Kjo faqe është vetëm për administratorin.');
    }

    return $db;
}
