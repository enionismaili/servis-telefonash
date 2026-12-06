<?php

require_once __DIR__ . '/includes/customer-view.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/admin/Service.php';

try {
    $services = (new Service(Database::connect()))->findAll();
    $rows = '';
    foreach ($services as $service) {
        $rows .= customerView('rreshti-i-sherbimit', [
            'name' => htmlspecialchars($service['name']),
            'description' => htmlspecialchars($service['description']),
            'price' => number_format((float) $service['price'], 2, ',', '.'),
        ]);
    }

    $catalog = $rows === ''
        ? customerMessage('info', 'Ende nuk ka shërbime të publikuara.')
        : customerView('cmimorja', ['rows' => $rows]);
} catch (RuntimeException $exception) {
    http_response_code(503);
    $catalog = customerMessage('error', 'Çmimorja nuk është e disponueshme për momentin.');
}

renderCustomerPage('sherbimet', 'Shërbimet', 'services', ['catalog' => $catalog]);
