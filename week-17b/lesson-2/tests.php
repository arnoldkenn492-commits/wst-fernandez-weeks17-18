<?php
declare(strict_types=1);

// Unit test suite for hardwareQuoteCalculator (8 cases)
require_once __DIR__ . '/logicHelper.php';

$passed = 0;
$failed = 0;

function check(string $label, $actual, $expected): void {
    global $passed, $failed;
    if ($actual === $expected) {
        $passed++;
        echo "[PASS] {$label}\n";
    } else {
        $failed++;
        echo "[FAIL] {$label} | expected=" . var_export($expected, true) . " actual=" . var_export($actual, true) . "\n";
    }
}

$calc = new hardwareQuoteCalculator();

// 1. Standard case without discount
$r1 = $calc->computeFinalTotal(1000, 2, 'Monitor Light Bars');
check('Standard 2 units (no discount)', $r1['total'], 2000.0);

// 2. Boundary case: exactly 5 units gets 10% discount
$r2 = $calc->computeFinalTotal(1000, 5, 'Studio Desk Mats');
check('Boundary 5 units gets 10% discount', $r2['total'], 4500.0);

// 3. Zero quantity edge case
$r3 = $calc->computeFinalTotal(1500, 0, 'Zero Qty');
check('Zero quantity returns total 0.0 and ok=true', $r3['ok'] && $r3['total'] === 0.0, true);

// 4. Empty string label rejected
$r4 = $calc->computeFinalTotal(1000, 2, '');
check('Empty label is rejected', $r4['ok'], false);

// 5. Whitespace-only label rejected
$r5 = $calc->computeFinalTotal(1000, 2, '   ');
check('Whitespace-only label is rejected', $r5['ok'], false);

// 6. Null unit price rejected
$r6 = $calc->computeFinalTotal(null, 2, 'Null Price');
check('Null price is rejected', $r6['ok'], false);

// 7. Array quantity rejected
$r7 = $calc->computeFinalTotal(1000, ['five'], 'Array Qty');
check('Array quantity is rejected', $r7['ok'], false);

// 8. Negative quantity rejected
$r8 = $calc->computeFinalTotal(1000, -3, 'Negative');
check('Negative quantity is rejected', $r8['ok'], false);

echo "\nSummary: {$passed} passed, {$failed} failed.\n";
exit($failed === 0 ? 0 : 1);
