# Bug Hunt Log - Arnold Kenn Fernandez (Week 17b Lesson 2)

## Symptom
`week-17b/lesson-2/tests.php` reported 1 failure on the 5-unit boundary discount test:
- Expected: `4500.0` (10% discount subtracted from `5000.0`)
- Actual: `5500.0` (10% discount was added instead of subtracted)

## Root Cause Located via `git bisect`
Ran automated binary search between known-good baseline `2364f03` and failing `HEAD`:
```powershell
git bisect start HEAD 2364f03
git bisect run C:/xampp/php/php.exe week-17b/lesson-2/bisect-check.php
```

Git pinpointed the exact first bad commit:
- **Commit:** `5adcc1b8eef0cccc307fc6e4a302d5144baf5704` (`refactor(week-17b): adjust bulk tier pricing calculation`)
- **Faulty line (`week-17b/lesson-2/logicHelper.php`):** `$final = round($subtotal + $discount, 2);`

## Fix & Verification
- Restored subtraction: `$final = round($subtotal - $discount, 2);`
- Re-ran `tests.php`: **8 passed, 0 failed** (exit code `0`).
- Verified `api-demo.php` returns `sampleQuote.total = 8505`.
