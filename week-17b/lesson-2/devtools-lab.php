<?php
// Configure hardened session cookie flags for Application panel inspection
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();
$_SESSION['w17_user'] = 'Arnold Kenn Fernandez';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Obsidian Desk Studio | Week 17b DevTools 5-Panel Lab</title>
    <link rel="stylesheet" href="lab.css">
</head>
<body>
    <!-- Main DevTools workbench shell -->
    <div class="obsidianShell">
        <section class="surfaceCard" id="devtoolsPanel">
            <span class="metaBadge">Week 17b Lesson 2 | DevTools 5-Panel Lab</span>
            <h1 class="brandMark">Obsidian Desk &amp; Tech Studio - Debugging Workbench</h1>
            <p class="brandTag">Inspect Elements, Console, Network, Sources, and Application cookies on this page.</p>

            <!-- Specificity check banner for Elements panel -->
            <div class="statusBanner">Elements Panel Specificity Winner: #devtoolsPanel .statusBanner overrides .statusBanner</div>

            <!-- Interactive test trigger buttons -->
            <div class="actionRow">
                <button class="studioBtn" id="runApiBtn" type="button">1. Network: Fetch api-demo.php</button>
                <button class="studioBtn secondaryBtn" id="runErrBtn" type="button">2. Console: Log Demo Warning</button>
                <button class="studioBtn secondaryBtn" id="runScopeBtn" type="button">3. Sources: Inspect Quote Scope</button>
            </div>

            <!-- Live JSON response viewer -->
            <h2 class="subHeading">Live Network Response (api-demo.php)</h2>
            <pre class="codeBox" id="apiOutput">Loading...</pre>

            <!-- Session cookie verification box -->
            <h2 class="subHeading">Application Panel Cookie Proof</h2>
            <div class="noteCard">
                Session cookie <code>PHPSESSID</code> is set with <strong>HttpOnly=true</strong> and <strong>SameSite=Lax</strong>
                (active user: <code><?= htmlspecialchars($_SESSION['w17_user'], ENT_QUOTES, 'UTF-8') ?></code>).
            </div>
        </section>
    </div>
    <script src="lab.js"></script>
</body>
</html>
