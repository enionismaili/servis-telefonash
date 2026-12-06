<?php

require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/User.php';

if (isset($_SESSION['user_id'])) {
    header('Location: profili.php');
    exit;
}

$email = '';
$error = '';
$registered = $_SESSION['registered'] ?? false;
unset($_SESSION['registered']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim(formValue('email')));
    $password = formValue('password');
    $error = 'Emaili ose fjalëkalimi është i pasaktë.';

    if (!validFormToken()) {
        http_response_code(403);
        $error = 'Formulari ka skaduar. Provo përsëri.';
    } elseif (strlen($email) <= 254 && filter_var($email, FILTER_VALIDATE_EMAIL)
        && strlen($password) >= 8 && strlen($password) <= 72 && !str_contains($password, "\0")) {
        try {
            $users = new User(Database::connect());
            $user = $users->findByEmail($email);

            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                unset($_SESSION['form_token']);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];

                $destination = !empty($_SESSION['open_repair_form']) ? 'kerkesa.php' : 'profili.php';
                unset($_SESSION['open_repair_form']);
                header('Location: ' . $destination, true, 303);
                exit;
            }
        } catch (RuntimeException $exception) {
            http_response_code(503);
            $error = 'Hyrja nuk është e disponueshme për momentin.';
        }
    }
}

require_once __DIR__ . '/includes/customer-view.php';
renderCustomerPage('hyrja', 'Hyrja', 'login', [
    'token' => htmlspecialchars($_SESSION['form_token']),
    'error' => customerMessage('error', $error),
    'success' => customerMessage('success', $registered ? 'Llogaria u krijua. Tani mund të hysh.' : ''),
    'email' => htmlspecialchars($email),
]);
