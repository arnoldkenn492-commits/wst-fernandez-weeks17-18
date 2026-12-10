<?php
declare(strict_types=1);

// Automated check script used by `git bisect run`
require_once __DIR__ . '/logicHelper.php';

$calc = new hardwareQuoteCalculator();
$res = $calc->computeFinalTotal(1000, 5, 'Bisect Verification');
if ($res['ok'] && $res['total'] === 4500.0) {
    echo "GOOD: 5 units at 1000 = 4500.0\n";
    exit(0);
}
echo "BAD: expected 4500.0, got " . var_export($res['total'], true) . "\n";
exit(1);
