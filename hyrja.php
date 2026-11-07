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

                header('Location: profili.php', true, 303);
                exit;
            }
        } catch (RuntimeException $exception) {
            http_response_code(503);
            $error = 'Hyrja nuk është e disponueshme për momentin.';
        }
    }
}

$pageTitle = 'Hyrja';
$currentPage = 'login';
include __DIR__ . '/includes/header.php';
?>

<main class="container">
    <section class="account-panel">
        <h1>Hyrja</h1>

        <?php if ($registered): ?>
            <p class="form-success" role="status">Llogaria u krijua. Tani mund të hysh.</p>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <p class="form-error" role="alert"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="post" class="account-form">
            <input type="hidden" name="form_token" value="<?php echo $_SESSION['form_token']; ?>">

            <label for="email">Emaili</label>
            <input type="email" id="email" name="email" autocomplete="username" maxlength="254" required
                value="<?php echo htmlspecialchars($email); ?>">

            <label for="password">Fjalëkalimi</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>

            <button type="submit" class="button">Hyr</button>
        </form>

        <p>S’ke llogari? <a href="regjistrimi.php">Regjistrohu</a>.</p>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
