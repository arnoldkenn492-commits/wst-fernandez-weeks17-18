<?php
declare(strict_types=1);

// Load portable config (supports config.php in current folder or one level above public root)
$configPath = file_exists(__DIR__ . '/config.php')
    ? __DIR__ . '/config.php'
    : dirname(__DIR__) . '/config.php';

if (!file_exists($configPath)) {
    http_response_code(500);
    exit('Missing config.php. Copy config.example.php to config.php.');
}

$appConfig = require $configPath;
require_once __DIR__ . '/portableapp.php';

$app = new portableApp($appConfig);
$entries = $app->listJoinedEntries();

function esc(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Obsidian Desk Studio | Portable App (Week 18 Lesson 1)</title>
    <link rel="stylesheet" href="<?= esc($app->url('style.css')) ?>">
</head>
<body>
    <!-- Top studio header -->
    <header class="studioHeader">
        <div class="headerInner">
            <h1 class="brandMark">Obsidian Desk &amp; Tech Studio</h1>
            <p class="brandTag">
                Arnold Kenn Fernandez &middot; Week 18 Portable App &middot;
                DB: <?= esc($app->activeDb()) ?> &middot;
                Debug: <?= $app->isDebug() ? 'true' : 'false' ?>
            </p>
        </div>
    </header>

    <!-- Main portable inventory table -->
    <main class="obsidianShell">
        <section class="surfaceCard">
            <span class="metaBadge">All-Lowercase Filenames &middot; Single LEFT JOIN &middot; Zero Hardcoded Paths</span>
            <h2 style="margin:0;">Portable Hardware Inventory (<?= count($entries) ?> items)</h2>

            <table class="catalogTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Hardware Item</th>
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
                            <td><span class="statusPill"><?= esc($row['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>

    <!-- Footer strip -->
    <footer class="studioFooter">
        Obsidian Desk &amp; Tech Studio &middot; Portable Build &middot; <a href="<?= esc($app->url('debug-proof.php')) ?>" style="color:#D4D8DF;">Debug Log Proof</a>
    </footer>
</body>
</html>
