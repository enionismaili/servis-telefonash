<?php

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/RepairRequest.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../hyrja.php');
    exit;
}

if (($_SESSION['user_role'] ?? '') !== 'admin') {
    http_response_code(403);
    exit('Kjo faqe është vetëm për administratorin.');
}

$error = '';
$requests = [];

try {
    $db = Database::connect();
    $users = new User($db);

    if (!$users->isAdmin($_SESSION['user_id'])) {
        unset($_SESSION['user_role']);
        http_response_code(403);
        exit('Kjo faqe është vetëm për administratorin.');
    }

    $repairRequests = new RepairRequest($db);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $requestId = filter_var(formValue('request_id'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        $status = formValue('status');

        if (!validFormToken()) {
            http_response_code(403);
            exit('Formulari ka skaduar. Rifresko faqen dhe provo përsëri.');
        }

        if ($requestId === false || !isset(RepairRequest::STATUS_LABELS[$status])) {
            http_response_code(422);
            $error = 'Zgjidh një kërkesë dhe një status të vlefshëm.';
        } elseif (!$repairRequests->updateStatus($requestId, $status)) {
            http_response_code(404);
            $error = 'Kërkesa nuk u gjet.';
        } else {
            $_SESSION['status_saved'] = true;
            header('Location: index.php', true, 303);
            exit;
        }
    }

    $requests = $repairRequests->findAll();
} catch (RuntimeException $exception) {
    http_response_code(503);
    $error = 'Paneli nuk është i disponueshëm për momentin.';
}

$statusSaved = $_SESSION['status_saved'] ?? false;
unset($_SESSION['status_saved']);

$pageTitle = 'Paneli i administratorit';
$currentPage = 'admin';
$basePath = '../';
include __DIR__ . '/../includes/header.php';
?>

<main class="container">
    <section class="section admin-section">
        <h1>Kërkesat për riparim</h1>

        <?php if ($statusSaved): ?>
            <p class="form-success" role="status">Statusi u ruajt.</p>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <p class="form-error" role="alert"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <?php if ($requests === [] && $error === ''): ?>
            <p>Ende nuk ka kërkesa për riparim.</p>
        <?php endif; ?>

        <?php foreach ($requests as $request): ?>
            <article class="repair-item">
                <h2><?php echo htmlspecialchars($request['brand'] . ' ' . $request['model']); ?></h2>
                <p>
                    <strong>Klienti:</strong> <?php echo htmlspecialchars($request['client_name']); ?><br>
                    <strong>Data:</strong> <?php echo date('d.m.Y', strtotime($request['created_at'])); ?>
                </p>
                <p class="repair-description"><?php echo htmlspecialchars($request['description']); ?></p>

                <form method="post" class="admin-status-form">
                    <input type="hidden" name="form_token" value="<?php echo $_SESSION['form_token']; ?>">
                    <input type="hidden" name="request_id" value="<?php echo (int) $request['id']; ?>">

                    <label for="status-<?php echo (int) $request['id']; ?>">Statusi</label>
                    <select id="status-<?php echo (int) $request['id']; ?>" name="status">
                        <?php foreach (RepairRequest::STATUS_LABELS as $value => $label): ?>
                            <option value="<?php echo $value; ?>"<?php if ($request['status'] === $value) echo ' selected'; ?>><?php echo $label; ?></option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit" class="button">Ruaj statusin</button>
                </form>
            </article>
        <?php endforeach; ?>
    </section>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
