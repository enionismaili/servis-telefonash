<?php require_once __DIR__ . '/session.php'; ?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> | Servis telefonash</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-content">
            <a class="site-name" href="index.php">Servis telefonash</a>
            <nav aria-label="Menuja kryesore">
                <a href="index.php"<?php if ($currentPage === 'home') echo ' aria-current="page"'; ?>>Ballina</a>
                <a href="sherbimet.php"<?php if ($currentPage === 'services') echo ' aria-current="page"'; ?>>Shërbimet</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="profili.php"<?php if ($currentPage === 'profile') echo ' aria-current="page"'; ?>>Llogaria ime</a>
                <?php else: ?>
                    <a href="hyrja.php"<?php if ($currentPage === 'login') echo ' aria-current="page"'; ?>>Hyrja</a>
                    <a href="regjistrimi.php"<?php if ($currentPage === 'register') echo ' aria-current="page"'; ?>>Regjistrimi</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
