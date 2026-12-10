# deploy.md - Obsidian Desk & Tech Studio (Arnold Kenn Fernandez)

## Track A: Local XAMPP Fresh Clone (Completed)
- [x] Run fresh `git clone` into `fernandez/fresh-clone-test`
- [x] Create isolated database `wst_fernandez_w18clone` and import `schema.sql`
- [x] Copy `config.example.php` to `config.php` (never committed)
- [x] Verify zero Windows drive paths, zero hardcoded host URLs, and zero secrets in tracked files
- [x] Verify all filenames in `week-18/lesson-1` are lowercase for Linux ext4 case sensitivity
- [x] Verify `debug => false` suppresses raw PHP warnings in the browser while logging to `app-error.log`

## Track B: Live CloudPanel Subdomain (Ready for SFTP)
- [ ] Upload clean clone to CloudPanel subdomain document root
- [ ] Import `schema.sql` into CloudPanel database, then remove `schema.sql` from public web root
- [ ] Place `config.php` one level above the document root with `debug => false`
- [ ] Issue Let's Encrypt TLS certificate and enable Force HTTPS
- [ ] Smoke test over `https://` on a phone

## Performance Budget (Week 18 Lesson 2)
- [x] Total page transfer well under 250 KB after optimization
- [x] Hero image `<= 80 KB` and sized to rendered dimensions (`800x480`)
- [x] Single `LEFT JOIN` query (N+1 eliminated)
- [x] SEO checklist complete (`<title>`, meta description, single `<h1>`, `alt`, Open Graph, JSON-LD, `robots.txt`, `sitemap.xml`)
