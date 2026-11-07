<?php

require_once __DIR__ . '/includes/session.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: hyrja.php');
    exit;
}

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
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
