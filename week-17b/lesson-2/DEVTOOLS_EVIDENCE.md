# DevTools 5-Panel Evidence - Arnold Kenn Fernandez (Week 17b Lesson 2)

1. **Elements Panel:** Verified `#devtoolsPanel .statusBanner` (specificity `1,1,0`) overrides `.statusBanner` (`0,1,0`), rendering the solid `#D4D8DF` silver border on `#22252B` charcoal.
2. **Console Panel:** Verified `[ObsidianLab]` info log on page load and demo error stack trace when clicking `2. Console: Log Demo Warning`.
3. **Network Panel:** Verified `GET api-demo.php` returns `200 OK`, `Content-Type: application/json`, and valid quote JSON (`sampleQuote.total = 8505`).
4. **Sources Panel:** Inspected `inspectQuoteScope()` in `lab.js` showing `unitPrice = 1890`, `quantity = 5`, `subtotal = 9450`, `discount = 945`, and `finalTotal = 8505`.
5. **Application Panel:** Verified `PHPSESSID` cookie flags `HttpOnly = true` and `SameSite = Lax`.
