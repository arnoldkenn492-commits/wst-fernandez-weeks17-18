<?php
// Demonstrates logging a server-side 500 error safely to php-500.log (gitignored)
// while hiding raw PHP stack traces from the visitor.
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/php-500.log');
error_reporting(E_ALL);

error_log('[ObsidianDesk500Proof] Controlled HTTP 500 error recorded for Arnold Kenn Fernandez (Week 17b Lesson 2).');
http_response_code(500);
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>500 Service Error | Obsidian Desk Studio</title>
    <link rel="stylesheet" href="lab.css">
</head>
<body>
    <div class="obsidianShell">
        <section class="surfaceCard">
            <span class="metaBadge">HTTP 500 Safe Handling Proof</span>
            <h1 class="brandMark">Temporary Server Error (500)</h1>
            <p class="brandTag">Raw PHP error details are suppressed in the browser and written safely to the local gitignored error log.</p>
        </section>
    </div>
</body>
</html>
