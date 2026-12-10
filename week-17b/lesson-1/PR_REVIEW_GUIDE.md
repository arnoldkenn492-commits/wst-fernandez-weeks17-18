# GitHub Pull Request & Review Guide - Arnold Kenn Fernandez

## 1. Push Both Branches to GitHub
Both `main` and `pr-security-polish` are prepared in `c:\xampp\htdocs\WST\fernandez`.
Push both to `https://github.com/arnoldkenn492-commits/wst-fernandez-weeks17-18.git`.

## 2. Open the Pull Request on GitHub
1. Open `https://github.com/arnoldkenn492-commits/wst-fernandez-weeks17-18` in the browser.
2. Click **Compare & pull request** for `pr-security-polish` into `main`.
3. Title: `Guard search input length and add conditional Clear filter link`
4. Click **Create pull request**.

## 3. Leave 2 Line Comments in the "Files changed" Tab
- **Comment 1 (Security observation - Week 15-16 checklist):** Confirm that `$_GET['q']` is bounded to 80 characters with `substr(..., 0, 80)`, passed into a PDO prepared statement (`?` placeholder), and escaped with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` on output to prevent SQL injection and reflected XSS.
- **Comment 2 (Usability observation):** Confirm that the Clear filter link only renders when `$search !== ''` so the default catalog page stays uncluttered.

## 4. Merge & Screenshot
Click **Merge pull request** -> **Confirm merge**, then take a screenshot of the merged Pull Request showing both review comments.
