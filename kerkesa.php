<?php

require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/RepairRequest.php';

if (!isset($_SESSION['user_id'])) {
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

$pageTitle = 'Kërkesë për riparim';
$currentPage = 'request';
include __DIR__ . '/includes/header.php';
?>

<main class="container">
    <section class="account-panel">
        <h1>Kërkesë për riparim</h1>

        <?php if ($error !== ''): ?>
            <p class="form-error" role="alert"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="post" class="account-form">
            <input type="hidden" name="form_token" value="<?php echo $_SESSION['form_token']; ?>">

            <label for="brand">Marka e telefonit</label>
            <input id="brand" name="brand" maxlength="60" required
                value="<?php echo htmlspecialchars($brand); ?>">

            <label for="model">Modeli</label>
            <input id="model" name="model" maxlength="80" required
                value="<?php echo htmlspecialchars($model); ?>">

            <label for="description">Përshkrimi i problemit</label>
            <textarea id="description" name="description" rows="5" maxlength="1000" required><?php echo htmlspecialchars($description); ?></textarea>

            <button type="submit" class="button">Dërgo kërkesën</button>
        </form>

        <p><a href="profili.php">Kthehu te kërkesat e mia</a></p>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
