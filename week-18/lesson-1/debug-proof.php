<?php
declare(strict_types=1);

// Demonstrates production-safe debug=false behavior: hides warnings in browser, writes to app-error.log
$appConfig = require __DIR__ . '/config.php';
require_once __DIR__ . '/portableapp.php';

$app = new portableApp($appConfig);
trigger_error('Controlled Week 18 debug=false notice for Arnold Kenn Fernandez.', E_USER_WARNING);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug Flag Proof | Obsidian Desk Studio</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="obsidianShell">
        <section class="surfaceCard">
            <span class="metaBadge">Week 18 Lesson 1 | Production Error Hygiene</span>
            <h1 class="brandMark">Debug Mode: <?= $app->isDebug() ? 'ON' : 'OFF (Production Safe)' ?></h1>
            <p class="brandTag">
                A controlled PHP warning was triggered on the server. Because <code>debug</code> is <code>false</code>,
                visitors see this clean page while the exact warning is recorded inside <code>app-error.log</code> (ignored by Git).
            </p>
            <p><a href="index.php" style="color:#D4D8DF;">Back to Portable Hardware Inventory</a></p>
        </section>
    </main>
</body>
</html>
