# Merge Conflict Resolution Notes - Arnold Kenn Fernandez (Week 17b Lesson 1)

## Conflicting Branches
- `branch-hero-title` (commit `5c1db85`): Updated `<p class="brandTag">` to `Arnold Kenn Fernandez | Obsidian Hardware Directory` and the input placeholder to `Search by model or finish...`.
- `branch-search-copy` (commit `1970cfc`): Updated the exact same lines in `week-17b/lesson-1/index.php` to `Week 17b Lesson 1 | Live PDO Hardware Finder` and `Filter keyboards, hubs, or lighting...`.

## Resolution Decision
When merging `branch-search-copy` into `main` (which already had `branch-hero-title` merged), Git reported `CONFLICT (content): Merge conflict in week-17b/lesson-1/index.php`.

Both intentions were preserved cleanly:
1. Header subtitle combines student ownership and feature clarity: `Arnold Kenn Fernandez | Live PDO Hardware Finder (Week 17b Lesson 1)`.
2. Search placeholder lists all core hardware types plus code lookup: `Search keyboards, hubs, lighting, or code...`.

## Post-Resolution Verification
- Removed all `<<<<<<<`, `=======`, and `>>>>>>>` markers.
- Confirmed `php -l week-17b/lesson-1/index.php` passes with zero errors.
- Confirmed live search (`?q=Keyboard`) returns HTTP 200 and accurate PDO results.
