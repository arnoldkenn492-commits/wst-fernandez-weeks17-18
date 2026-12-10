# Unit Test Report - Arnold Kenn Fernandez (Week 17b Lesson 2)

Command executed:
```powershell
C:\xampp\php\php.exe week-17b/lesson-2/tests.php
```

Test Matrix (`hardwareQuoteCalculator::computeFinalTotal`):
1. Standard 2 units at PHP 1,000 -> `2000.0` (PASS)
2. Boundary 5 units at PHP 1,000 (10% discount) -> `4500.0` (PASS)
3. Zero quantity edge case -> `ok=true, total=0.0` (PASS)
4. Empty label string -> `ok=false` (PASS)
5. Whitespace-only label string -> `ok=false` (PASS)
6. Null unit price -> `ok=false` (PASS)
7. Array quantity -> `ok=false` (PASS)
8. Negative quantity -> `ok=false` (PASS)

Result: **8 passed, 0 failed** (exit code `0`).
