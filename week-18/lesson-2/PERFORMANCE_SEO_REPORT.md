# Obsidian Desk & Tech Studio Performance & SEO Report (Arnold Kenn Fernandez)

## Before vs After Measurements (Week 18 Lesson 2)

| Metric | BEFORE (`before-heavy.php`) | AFTER (`after-optimized.php`) | Improvement |
| --- | --- | --- | --- |
| Hero Image File | `images/hero-heavy.png` (1600x960) | `images/hero-opt.jpg` (800x480) | Sized to rendered width |
| Hero Transfer Size | `679,706 bytes` (663.8 KB) | `29,917 bytes` (29.2 KB) | **-95.6% smaller** |
| Secondary Cards | None | `card1-opt.jpg` (11.6 KB) + `card2-opt.jpg` (11.9 KB) | `loading="lazy"` + explicit dimensions |
| SQL Queries per Load | **9 queries** (`1 + 8` N+1 loop) | **1 query** (single `LEFT JOIN`) | **-88.9% DB round-trips** |
| Script Loading | Blocking `<script src="app.js">` in `<head>` | Non-blocking `<script src="app.js" defer>` | Zero render blocking |
| CLS Protection | Missing `width` / `height` on `<img>` | Explicit `width` & `height` on all images | Stable layout |
| Compression & Cache | Disabled | PHP `ob_gzhandler` + Apache `.htaccess` `mod_deflate` & `mod_expires` | Compressed HTML/CSS/JS |

## SEO & Crawlability Checklist
- Unique descriptive `<title>` and `<meta name="description">`
- Single semantic `<h1>` heading and descriptive `alt` text on every image
- Canonical link (`<link rel="canonical">`), Open Graph tags (`og:title`, `og:description`, `og:type`, `og:url`, `og:image`), and JSON-LD `Store` schema
- Crawler metadata via `robots.txt` and `sitemap.xml`
- Zero hardcoded database credentials in tracked files (loads gitignored `../lesson-1/config.php`)
