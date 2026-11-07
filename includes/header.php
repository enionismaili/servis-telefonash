<?php
require_once __DIR__ . '/session.php';
$basePath = $basePath ?? '';
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> | Servis telefonash</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-content">
            <a class="site-name" href="<?php echo $basePath; ?>index.php">Servis telefonash</a>
            <nav aria-label="Menuja kryesore">
                <a href="<?php echo $basePath; ?>index.php"<?php if ($currentPage === 'home') echo ' aria-current="page"'; ?>>Ballina</a>
                <a href="<?php echo $basePath; ?>sherbimet.php"<?php if ($currentPage === 'services') echo ' aria-current="page"'; ?>>Shërbimet</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="<?php echo $basePath; ?>profili.php"<?php if ($currentPage === 'profile') echo ' aria-current="page"'; ?>>Llogaria ime</a>
                    <?php if (($_SESSION['user_role'] ?? '') === 'admin'): ?>
                        <a href="<?php echo $basePath; ?>admin/index.php"<?php if ($currentPage === 'admin') echo ' aria-current="page"'; ?>>Administrimi</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?php echo $basePath; ?>hyrja.php"<?php if ($currentPage === 'login') echo ' aria-current="page"'; ?>>Hyrja</a>
                    <a href="<?php echo $basePath; ?>regjistrimi.php"<?php if ($currentPage === 'register') echo ' aria-current="page"'; ?>>Regjistrimi</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
