<?php

// Kur perdoret nje klase, PHP e gjen vete skedarin me te njejtin emer.
spl_autoload_register(function (string $class): void {
    foreach (['classes', 'pages'] as $folder) {
        $file = __DIR__ . '/' . $folder . '/' . $class . '.php';

        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});
