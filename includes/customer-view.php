<?php

require_once __DIR__ . '/session.php';

function customerView(string $name, array $values = []): string
{
    $replacements = [];
    foreach ($values as $key => $value) {
        $replacements['{{' . $key . '}}'] = $value;
    }

    return strtr(file_get_contents(__DIR__ . '/../html/' . $name . '.html'), $replacements);
}

function customerMessage(string $type, string $message): string
{
    if ($message === '') {
        return '';
    }

    return customerView('message', [
        'type' => $type,
        'role' => $type === 'error' ? 'alert' : 'status',
        'text' => htmlspecialchars($message),
    ]);
}

function renderCustomerPage(string $view, string $title, string $current, array $values = []): void
{
    $links = [
        'home' => ['index.php', 'Ballina'],
        'services' => ['sherbimet.php', 'Shërbimet'],
    ];

    if (isset($_SESSION['user_id'])) {
        $links['request'] = ['kerkesa.php', 'Kërko riparim'];
        $links['profile'] = ['profili.php', 'Llogaria ime'];
        if (($_SESSION['user_role'] ?? '') === 'admin') {
            $links['admin'] = ['admin/index.php', 'Administrimi'];
        }
    } else {
        $links['login'] = ['hyrja.php', 'Hyrja'];
        $links['register'] = ['regjistrimi.php', 'Regjistrimi'];
    }

    $navigation = '';
    foreach ($links as $key => [$url, $label]) {
        $navigation .= customerView('nav-link', [
            'url' => $url,
            'label' => $label,
            'current' => $key === $current ? ' aria-current="page"' : '',
        ]);
    }

    echo customerView('layout', [
        'title' => htmlspecialchars($title),
        'navigation' => $navigation,
        'content' => customerView($view, $values),
        'year' => date('Y'),
    ]);
}
