<?php
declare(strict_types=1);

// Calculates Obsidian Desk & Tech Studio bulk order quotes with validation
class hardwareQuoteCalculator {
    // Computes final order total with a 10% tier discount at 5 or more units
    public function computeFinalTotal($unitPrice, $quantity, $label = 'Standard'): array {
        if (!is_numeric($unitPrice) || !is_numeric($quantity)) {
            return ['ok' => false, 'total' => 0.0, 'error' => 'Numeric price and quantity required.'];
        }
        if (!is_string($label) || trim($label) === '') {
            return ['ok' => false, 'total' => 0.0, 'error' => 'Label cannot be blank.'];
        }

        $price = (float)$unitPrice;
        $qty = (int)$quantity;
        if ($price < 0 || $qty < 0) {
            return ['ok' => false, 'total' => 0.0, 'error' => 'Negative values are not allowed.'];
        }

        $subtotal = $price * $qty;
        // 10% studio bulk discount applies at 5 or more units
        $discount = ($qty >= 5) ? ($subtotal * 0.10) : 0.0;
        $final = round($subtotal + $discount, 2);

        return ['ok' => true, 'total' => $final, 'error' => null];
    }
}
