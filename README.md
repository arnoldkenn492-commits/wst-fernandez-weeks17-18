# Obsidian Desk & Tech Studio - WST Weeks 17 to 18 (Arnold Kenn Fernandez)

- **Student:** Arnold Kenn Fernandez
- **GitHub:** `https://github.com/arnoldkenn492-commits/wst-fernandez-weeks17-18`
- **Theme:** Obsidian Desk & Tech Studio (Minimalist Black & Gray Hardware Catalog)
- **Palette:** Matte Obsidian (`#0D0E10`), Deep Graphite (`#181A1E`), Charcoal Slate (`#22252B`), Steel Gray (`#2E323A`), Crisp Light Gray (`#E6E8EC`)

## Repository Structure

- `week-17/lesson-1/`: Git workflow, `.gitignore` credential hygiene, `config.example.php`, OOP `itemRepository`, feature branch merge (`feature/category-filter`), `DEPLOY.md`, `TRACK_A_VS_B_DIFF.md`, proof & screenshots.
- `week-17b/lesson-1/`: PDO prepared search catalog, genuine resolved merge conflict (`branch-hero-title` + `branch-search-copy`), `CONFLICT_NOTES.md`, `PR_REVIEW_GUIDE.md`, and unmerged `pr-security-polish` branch for GitHub Pull Request review.
- `week-17b/lesson-2/`: DevTools 5-Panel Lab (`devtools-lab.php`, `api-demo.php`, `lab.js`), `hardwareQuoteCalculator` + 8 passing unit tests (`tests.php`), authentic `git bisect` regression hunt (`BUG_HUNT_LOG.md`), and controlled HTTP 500 logging (`trigger-500.php`).
- `week-18/lesson-1/`: All-lowercase Linux-portable PHP app (`portableapp.php`, `index.php`, `debug-proof.php`, `schema.sql`, `deploy.md`) with `debug => false` error logging and `fresh-clone-notes.md`.
- `week-18/lesson-2/`: Performance and SEO optimization (`before-heavy.php` vs `after-optimized.php`), 95.6% hero image size reduction, single `LEFT JOIN` eliminating N+1 queries, `.htaccess` compression/caching, `robots.txt`, `sitemap.xml`, and `PERFORMANCE_SEO_REPORT.md`.

## Local Setup After Fresh Clone
1. Create a MySQL database (for example `wst_fernandez_studio`).
2. Import `week-17/lesson-1/schema.sql` and `week-18/lesson-1/schema.sql`.
3. Copy `config.example.php` to `config.php` inside `week-17/lesson-1`, `week-17b/lesson-1`, and `week-18/lesson-1` and set your local DB credentials (`config.php` is gitignored).
4. Run unit tests: `php week-17b/lesson-2/tests.php` (`8 passed, 0 failed`).
