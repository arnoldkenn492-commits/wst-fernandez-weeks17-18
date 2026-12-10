<?php
declare(strict_types=1);

// Load local gitignored database configuration and repository class
$configPath = __DIR__ . '/config.php';
if (!file_exists($configPath)) {
    http_response_code(500);
    exit('Missing config.php. Copy config.example.php to config.php and configure your database.');
}
$appConfig = require $configPath;
require_once __DIR__ . '/itemRepository.php';

// Fetch all hardware records from the active database
$repo = new itemRepository($appConfig);
$itemList = $repo->listAll('All');

// Helper for safe HTML output
function esc(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Obsidian Desk &amp; Tech Studio | Fernandez Week 17a</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Top studio header -->
    <header class="studioHeader">
        <div class="headerInner">
            <h1 class="brandMark">Obsidian Desk &amp; Tech Studio</h1>
            <p class="brandTag">Arnold Kenn Fernandez &middot; Week 17a Git Workflow &middot; Active DB: <?= esc($appConfig['dbName']) ?></p>
        </div>
    </header>

    <!-- Main inventory panel -->
    <main class="obsidianShell">
        <section class="surfaceCard">
            <span class="metaBadge">config.php Gitignored &middot; OOP itemRepository</span>
            <h2 class="sectionHeading">Hardware Catalog (<?= count($itemList) ?> items)</h2>

            <table class="catalogTable">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Hardware Item</th>
                        <th>Category</th>
                        <th>Finish</th>
                        <th>Price (PHP)</th>
                        <th>Stock</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($itemList as $item): ?>
                        <tr>
                            <td><span class="codePill"><?= esc($item['item_code']) ?></span></td>
                            <td><?= esc($item['title']) ?></td>
                            <td><?= esc($item['category']) ?></td>
                            <td><?= esc($item['finish_note']) ?></td>
                            <td><?= number_format((float)$item['price_php'], 2) ?></td>
                            <td><?= (int)$item['stock_qty'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>

    <!-- Footer strip -->
    <footer class="studioFooter">
        Obsidian Desk &amp; Tech Studio &middot; Arnold Kenn Fernandez &middot; Environment: <?= esc($appConfig['appEnv']) ?>
    </footer>
</body>
</html>
