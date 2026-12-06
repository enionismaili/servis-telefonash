<?php

require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/RepairRequest.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: hyrja.php');
    exit;
}

$requests = [];
$error = '';

try {
    $repairRequests = new RepairRequest(Database::connect());
    $requests = $repairRequests->findByUser($_SESSION['user_id']);
} catch (RuntimeException $exception) {
    http_response_code(503);
    $error = 'Kërkesat nuk mund të shfaqen për momentin.';
}

$repairCreated = $_SESSION['repair_created'] ?? false;
unset($_SESSION['repair_created']);

require_once __DIR__ . '/includes/customer-view.php';

$history = customerMessage('error', $error);
if ($error === '' && $requests === []) {
    $history = customerMessage('info', 'Ende nuk ke dërguar ndonjë kërkesë.');
}

foreach ($requests as $request) {
    $history .= customerView('karta-e-kerkeses', [
        'device' => htmlspecialchars($request['brand'] . ' ' . $request['model']),
        'status' => htmlspecialchars($request['status']),
        'label' => htmlspecialchars(RepairRequest::STATUS_LABELS[$request['status']]),
        'date' => date('d.m.Y', strtotime($request['created_at'])),
        'description' => htmlspecialchars($request['description']),
    ]);
}

renderCustomerPage('profili', 'Llogaria ime', 'profile', [
    'name' => htmlspecialchars($_SESSION['user_name']),
    'token' => htmlspecialchars($_SESSION['form_token']),
    'success' => customerMessage('success', $repairCreated ? 'Kërkesa u dërgua.' : ''),
    'history' => $history,
]);
