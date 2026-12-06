<?php

require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/User.php';

if (isset($_SESSION['user_id'])) {
    header('Location: profili.php');
    exit;
}

$name = '';
$email = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(formValue('name'));
    $email = strtolower(trim(formValue('email')));
    $password = formValue('password');
    $confirmation = formValue('confirmation');

    if (!validFormToken()) {
        http_response_code(403);
        $error = 'Formulari ka skaduar. Provo përsëri.';
    } elseif ($name === '' || !mb_check_encoding($name, 'UTF-8') || mb_strlen($name, 'UTF-8') > 100) {
        $error = 'Shkruaj një emër me deri në 100 shkronja.';
    } elseif (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Shkruaj një adresë emaili të vlefshme.';
    } elseif (strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
        $error = 'Fjalëkalimi duhet të ketë të paktën 8 shenja dhe jo më shumë se 72 bajte.';
    } elseif ($password !== $confirmation) {
        $error = 'Fjalëkalimet nuk përputhen.';
    } else {
        try {
            $users = new User(Database::connect());

            if ($users->register($name, $email, $password)) {
                $_SESSION['registered'] = true;
                header('Location: hyrja.php', true, 303);
                exit;
            }

            $error = 'Ky email është regjistruar më herët.';
        } catch (RuntimeException $exception) {
            http_response_code(503);
            $error = 'Regjistrimi nuk është i disponueshëm për momentin.';
        }
    }
}

require_once __DIR__ . '/includes/customer-view.php';
renderCustomerPage('regjistrimi', 'Regjistrimi', 'register', [
    'token' => htmlspecialchars($_SESSION['form_token']),
    'error' => customerMessage('error', $error),
    'name' => htmlspecialchars($name),
    'email' => htmlspecialchars($email),
]);
