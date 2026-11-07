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

$pageTitle = 'Regjistrimi';
$currentPage = 'register';
include __DIR__ . '/includes/header.php';
?>

<main class="container">
    <section class="account-panel">
        <h1>Regjistrimi</h1>

        <?php if ($error !== ''): ?>
            <p class="form-error" role="alert"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="post" class="account-form">
            <input type="hidden" name="form_token" value="<?php echo $_SESSION['form_token']; ?>">

            <label for="name">Emri</label>
            <input id="name" name="name" autocomplete="name" maxlength="100" required
                value="<?php echo htmlspecialchars($name); ?>">

            <label for="email">Emaili</label>
            <input type="email" id="email" name="email" autocomplete="email" maxlength="254" required
                value="<?php echo htmlspecialchars($email); ?>">

            <label for="password">Fjalëkalimi</label>
            <input type="password" id="password" name="password" autocomplete="new-password"
                minlength="8" maxlength="72" required>

            <label for="confirmation">Përsërit fjalëkalimin</label>
            <input type="password" id="confirmation" name="confirmation" autocomplete="new-password"
                minlength="8" maxlength="72" required>

            <button type="submit" class="button">Regjistrohu</button>
        </form>

        <p>Ke llogari? <a href="hyrja.php">Hyr këtu</a>.</p>
    </section>
</main>

<script src="assets/js/regjistrimi.js" defer></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
