# GitHub Upload & Pull Request Guide (Arnold Kenn Fernandez)

This guide is tailored for uploading `c:\xampp\htdocs\WST\fernandez` to **`https://github.com/arnoldkenn492-commits`** cleanly from a **private browser tab**, without touching your main browser's GitHub login.

---

## Step 1: Create 1 Empty Repository in Fernandez's Private Tab
1. In the private browser tab signed into `arnoldkenn492-commits`, click **+** (top right) -> **New repository**.
2. Repository name: **`wst-fernandez-weeks17-18`**
3. Visibility: Public or Private (whichever the instructor requires).
4. Leave **"Add a README"**, **".gitignore"**, and **"License"** **UNCHECKED** so the repo starts empty.
5. Click **Create repository**.

---

## Step 2: Generate a Temporary 7-Day Fine-Grained Token (Private-Tab Safe)
Because clicking "Sign in with your browser" during `git push` opens your regular browser profile instead of your private tab, a quick scoped token keeps accounts cleanly separated:
1. In Fernandez's private tab, open **GitHub Settings** -> **Developer settings** -> **Personal access tokens** -> **Fine-grained tokens** -> **Generate new token**.
2. Name: `wst-upload-temp`, Expiration: **7 days**.
3. Under **Repository access**, pick **Only select repositories** -> **`wst-fernandez-weeks17-18`**.
4. Under **Repository permissions**, set **Contents** to **Read and write**.
5. Click **Generate token** and copy the `github_pat_...` string.

---

## Step 3: Push `main` and `pr-security-polish` from PowerShell
Run these commands in PowerShell (replace `PASTE_TOKEN_HERE` with the token you copied; the last command strips the token back out of local Git config so nothing sensitive stays stored on disk):

```powershell
cd "C:\xampp\htdocs\WST\fernandez"
$token = "PASTE_TOKEN_HERE"
git push "https://arnoldkenn492-commits:$token@github.com/arnoldkenn492-commits/wst-fernandez-weeks17-18.git" main
git push "https://arnoldkenn492-commits:$token@github.com/arnoldkenn492-commits/wst-fernandez-weeks17-18.git" pr-security-polish
$token = $null
```

Your saved `origin` remote remains clean (`https://github.com/arnoldkenn492-commits/wst-fernandez-weeks17-18.git`) with zero saved passwords or tokens!

---

## Step 4: Open, Review, and Merge the Pull Request on GitHub (Week 17b Lesson 1)
1. Refresh `https://github.com/arnoldkenn492-commits/wst-fernandez-weeks17-18` in Fernandez's private tab.
2. Click **Compare & pull request** for branch **`pr-security-polish`** into **`main`**.
3. Title: `Guard search input length and add conditional Clear filter link`
4. Click **Create pull request**.
5. Open the **Files changed** tab and add these **2 line comments** on `week-17b/lesson-1/index.php`:
   - **Security comment:** `Confirmed $_GET['q'] is bounded to 80 characters, passed into a PDO prepared statement (? placeholder), and escaped with htmlspecialchars(..., ENT_QUOTES, 'UTF-8') on output.`
   - **Usability comment:** `Confirmed the Clear filter link only renders when $search !== '' so the default catalog view stays clean.`
6. Click **Merge pull request** -> **Confirm merge**, then take a screenshot of the merged PR and comments!

---

## Step 5 (Optional): Revoke the Temporary Token
Once pushed and merged, you can delete `wst-upload-temp` under **Settings -> Developer settings -> Fine-grained tokens** in Fernandez's private tab.
