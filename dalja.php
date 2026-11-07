<?php

require_once __DIR__ . '/includes/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Metoda nuk lejohet.');
}

if (!validFormToken()) {
    http_response_code(403);
    exit('Formulari ka skaduar. Kthehu te llogaria dhe provo përsëri.');
}

$_SESSION = [];
session_regenerate_id(true);

header('Location: index.php', true, 303);
exit;
