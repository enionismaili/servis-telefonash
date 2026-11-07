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

$pageTitle = 'Llogaria ime';
$currentPage = 'profile';
include __DIR__ . '/includes/header.php';
?>

<main class="container">
    <section class="account-panel">
        <h1>Llogaria ime</h1>
        <p>Përshëndetje, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>

        <form method="post" action="dalja.php">
            <input type="hidden" name="form_token" value="<?php echo $_SESSION['form_token']; ?>">
            <button type="submit" class="button">Dil nga llogaria</button>
        </form>
    </section>

    <section class="section repair-section">
        <h2>Kërkesat e mia</h2>
        <p><a class="button" href="kerkesa.php">Kërkesë e re</a></p>

        <?php if ($repairCreated): ?>
            <p class="form-success" role="status">Kërkesa u dërgua.</p>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <p class="form-error" role="alert"><?php echo htmlspecialchars($error); ?></p>
        <?php elseif ($requests === []): ?>
            <p>Ende nuk ke dërguar ndonjë kërkesë.</p>
        <?php else: ?>
            <?php foreach ($requests as $request): ?>
                <article class="repair-item">
                    <h3><?php echo htmlspecialchars($request['brand'] . ' ' . $request['model']); ?></h3>
                    <p>
                        <strong>Statusi:</strong> <?php echo RepairRequest::STATUS_LABELS[$request['status']]; ?>
                        <br>
                        <strong>Data:</strong> <?php echo date('d.m.Y', strtotime($request['created_at'])); ?>
                    </p>
                    <p class="repair-description"><?php echo htmlspecialchars($request['description']); ?></p>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
