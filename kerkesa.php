<?php

require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/RepairRequest.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['open_repair_form'] = true;
    header('Location: hyrja.php');
    exit;
}

$brand = '';
$model = '';
$description = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand = trim(formValue('brand'));
    $model = trim(formValue('model'));
    $description = trim(formValue('description'));

    if (!validFormToken()) {
        http_response_code(403);
        $error = 'Formulari ka skaduar. Provo përsëri.';
    } elseif (!mb_check_encoding([$brand, $model, $description], 'UTF-8')) {
        http_response_code(422);
        $error = 'Teksti përmban shenja të pavlefshme.';
    } elseif ($brand === '' || $model === '' || $description === '') {
        http_response_code(422);
        $error = 'Plotëso markën, modelin dhe përshkrimin e problemit.';
    } elseif (mb_strlen($brand, 'UTF-8') > 60 || mb_strlen($model, 'UTF-8') > 80
        || mb_strlen($description, 'UTF-8') > 1000) {
        http_response_code(422);
        $error = 'Marka lejon deri në 60 shenja, modeli 80 dhe përshkrimi 1000.';
    } else {
        try {
            $requests = new RepairRequest(Database::connect());
            $requests->create($_SESSION['user_id'], $brand, $model, $description);

            $_SESSION['repair_created'] = true;
            header('Location: profili.php', true, 303);
            exit;
        } catch (RuntimeException $exception) {
            http_response_code(503);
            $error = 'Kërkesa nuk u ruajt. Provo përsëri më vonë.';
        }
    }
}

require_once __DIR__ . '/includes/customer-view.php';
renderCustomerPage('kerkesa', 'Kërkesë për riparim', 'request', [
    'token' => htmlspecialchars($_SESSION['form_token']),
    'error' => customerMessage('error', $error),
    'brand' => htmlspecialchars($brand),
    'model' => htmlspecialchars($model),
    'description' => htmlspecialchars($description),
]);
