<?php
declare(strict_types=1);

// Enable PHP gzip compression when zlib is available
if (extension_loaded('zlib')) {
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    ob_start('ob_gzhandler');
}

// Load local gitignored DB config from Week 18 Lesson 1 (zero hardcoded secrets)
$appConfig = require dirname(__DIR__) . '/lesson-1/config.php';
$dsn = "mysql:host={$appConfig['dbHost']};dbname={$appConfig['dbName']};charset=utf8mb4";
$pdo = new PDO($dsn, $appConfig['dbUser'], $appConfig['dbPass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);

// AFTER optimization: N+1 eliminated with one single LEFT JOIN query
$queryCount = 0;
$entries = $pdo->query(
    'SELECT e.id, e.title, e.status, c.name AS category_name
     FROM w18_entries e
     LEFT JOIN w18_categories c ON c.id = e.category_id
     ORDER BY e.id ASC'
)->fetchAll();
$queryCount++;

function esc(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Obsidian Desk &amp; Tech Studio | Minimalist Black &amp; Gray Hardware Catalog</title>
    <meta name="description" content="Obsidian Desk &amp; Tech Studio by Arnold Kenn Fernandez: minimalist matte black mechanical keyboards, monitor light bars, aluminum hubs, and desk surfaces.">
    <link rel="canonical" href="https://fernandez.wst.example/week-18/lesson-2/after-optimized.php">

    <!-- Open Graph social preview metadata -->
    <meta property="og:title" content="Obsidian Desk &amp; Tech Studio | Minimalist Hardware Catalog">
    <meta property="og:description" content="Minimalist matte black and steel gray desk hardware curated by Arnold Kenn Fernandez.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://fernandez.wst.example/week-18/lesson-2/after-optimized.php">
    <meta property="og:image" content="https://fernandez.wst.example/week-18/lesson-2/images/hero-opt.jpg">

    <!-- Preload LCP hero asset and defer non-blocking JS -->
    <link rel="preload" as="image" href="images/hero-opt.jpg">
    <link rel="stylesheet" href="style.css">
    <script src="app.js" defer></script>

    <!-- Structured JSON-LD metadata -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Store",
        "name": "Obsidian Desk & Tech Studio",
        "founder": "Arnold Kenn Fernandez",
        "description": "Minimalist black and gray desk hardware catalog"
    }
    </script>
</head>
<body>
    <div class="obsidianShell">
        <main class="surfaceCard">
            <span class="metaBadge">AFTER Optimization | SQL Queries: <?= $queryCount ?> (Single LEFT JOIN) | Hero: 29.2 KB JPEG</span>
            <h1 style="margin:0;">Obsidian Desk &amp; Tech Studio</h1>
            <p style="color:#9AA0A8;">Minimalist matte black mechanical keyboards, monitor light bars, aluminum USB-C hubs, and acoustic desk surfaces.</p>

            <!-- Sized LCP hero image with explicit width/height and high fetchpriority -->
            <img class="heroImg" src="images/hero-opt.jpg" width="800" height="480" fetchpriority="high" alt="Obsidian Desk and Tech Studio minimalist matte black hardware showcase banner">

            <h2>Featured Desk Highlights (Lazy-Loaded)</h2>
            <div class="cardGrid">
                <figure style="margin:0;">
                    <img src="images/card1-opt.jpg" width="480" height="300" loading="lazy" alt="Monolith 75 anodized matte black aluminum mechanical keyboard preview">
                </figure>
                <figure style="margin:0;">
                    <img src="images/card2-opt.jpg" width="480" height="300" loading="lazy" alt="Noir asymmetric monitor light bar for zero-glare studio illumination">
                </figure>
            </div>

            <h2>Live Hardware Directory (<span id="visibleCount"><?= count($entries) ?></span> items)</h2>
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
