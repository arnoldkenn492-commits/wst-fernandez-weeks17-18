<?php
declare(strict_types=1);

// JSON demo endpoint inspected via Chrome DevTools Network panel
header('Content-Type: application/json; charset=UTF-8');
require_once __DIR__ . '/logicHelper.php';

$calc = new hardwareQuoteCalculator();
$quote = $calc->computeFinalTotal(1890, 5, 'Noir Monitor Light Bar Pack');

echo json_encode([
    'studio' => 'Obsidian Desk & Tech Studio',
    'owner' => 'Arnold Kenn Fernandez',
    'endpoint' => 'api-demo.php',
    'sampleQuote' => $quote,
    'timestamp' => date('c')
], JSON_PRETTY_PRINT);
