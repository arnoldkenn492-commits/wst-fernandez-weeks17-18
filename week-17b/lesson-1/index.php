<?php
declare(strict_types=1);

// Load local gitignored configuration and repository
$appConfig = require __DIR__ . '/config.php';
require_once __DIR__ . '/itemRepository.php';

// Bound search input to 80 characters to guard query length
$rawSearch = trim((string)($_GET['q'] ?? ''));
$search = substr($rawSearch, 0, 80);
$repo = new itemRepository($appConfig);
$itemList = $repo->searchItems($search);

function esc(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Obsidian Desk Studio | Fernandez Week 17b Lesson 1</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Top studio header -->
    <header class="studioHeader">
        <div class="headerInner">
            <h1 class="brandMark">Obsidian Desk &amp; Tech Studio</h1>
            <p class="brandTag">Arnold Kenn Fernandez | Live PDO Hardware Finder (Week 17b Lesson 1)</p>
        </div>
    </header>

    <!-- Search and results panel -->
    <main class="obsidianShell">
        <section class="surfaceCard">
            <span class="metaBadge">PDO Prepared Search &middot; Git Conflict &amp; PR Workflow</span>
            <h2 style="margin:0;">Hardware Search (<?= count($itemList) ?> results)</h2>

            <form class="searchForm" method="get" action="index.php">
                <input class="searchInput" type="text" name="q" maxlength="80" value="<?= esc($search) ?>" placeholder="Search keyboards, hubs, lighting, or code...">
                <button class="searchBtn" type="submit">Search</button>
                <?php if ($search !== ''): ?>
                    <a class="clearLink" href="index.php">Clear</a>
                <?php endif; ?>
            </form>

            <table class="catalogTable">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Title</th>
                        <th>Category</th>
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
        Arnold Kenn Fernandez &middot; Week 17b Lesson 1 &middot; Active DB: <?= esc($appConfig['dbName']) ?>
    </footer>
</body>
</html>
