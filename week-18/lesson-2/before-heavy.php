<?php
declare(strict_types=1);

// Load local gitignored DB config from Week 18 Lesson 1 (never hardcoded in repo)
$appConfig = require dirname(__DIR__) . '/lesson-1/config.php';
$dsn = "mysql:host={$appConfig['dbHost']};dbname={$appConfig['dbName']};charset=utf8mb4";
$pdo = new PDO($dsn, $appConfig['dbUser'], $appConfig['dbPass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);

// Intentional BEFORE anti-pattern: N+1 SQL queries (1 list query + 1 query per row)
$queryCount = 0;
$entries = $pdo->query('SELECT id, category_id, title, status FROM w18_entries ORDER BY id ASC')->fetchAll();
$queryCount++;

$catStmt = $pdo->prepare('SELECT name FROM w18_categories WHERE id = ?');
foreach ($entries as &$entry) {
    $catStmt->execute([$entry['category_id']]);
    $entry['category_name'] = (string)$catStmt->fetchColumn();
    $queryCount++;
}
unset($entry);

function esc(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Obsidian Desk Studio - Unoptimized Baseline</title>
    <link rel="stylesheet" href="style.css">
    <!-- Intentional BEFORE anti-pattern: render-blocking script in <head> without defer -->
    <script src="app.js"></script>
</head>
<body>
    <div class="obsidianShell">
        <main class="surfaceCard">
            <span class="metaBadge">BEFORE Optimization | SQL Queries: <?= $queryCount ?> (N+1) | Heavy 663.8 KB PNG</span>
            <h1 style="margin:0;">Obsidian Desk &amp; Tech Studio (Baseline)</h1>
            <p style="color:#9AA0A8;">Unoptimized page demonstrating heavy hero PNG, missing image dimensions, render-blocking JS, and N+1 SQL queries.</p>

            <!-- Missing width/height causes CLS; oversized 1600x960 PNG slows LCP -->
            <img class="heroImg" src="images/hero-heavy.png" alt="Obsidian Desk Studio heavy unoptimized banner">

            <h2>Hardware Directory (<span id="visibleCount"><?= count($entries) ?></span> items)</h2>
            <p><label for="quickFilter">Filter directory:</label> <input class="filterInput" id="quickFilter" type="text" placeholder="Type to filter rows..."></p>

            <table class="catalogTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($entries as $row): ?>
                        <tr>
                            <td><?= (int)$row['id'] ?></td>
                            <td><?= esc($row['title']) ?></td>
                            <td><?= esc($row['category_name']) ?></td>
                            <td><?= esc($row['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>
