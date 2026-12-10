# DEPLOY.md - Obsidian Desk & Tech Studio (Arnold Kenn Fernandez)

## Track A: Local XAMPP Fresh Clone (Completed)
- [x] Clone repository cleanly into `fernandez/track-a-clone`
- [x] Create isolated second database `wst_fernandez_tracka`
- [x] Import `week-17/lesson-1/schema.sql` into `wst_fernandez_tracka`
- [x] Copy `config.example.php` to `config.php` and point `dbName` to `wst_fernandez_tracka`
- [x] Verify `index.php` loads with HTTP 200 and category filters work from committed files alone
- [x] Verify `git status` and `git ls-files` contain zero tracked credentials

## Track B: Live Subdomain on CloudPanel (Ready for SFTP)
- [ ] Upload clean clone to subdomain web root via SFTP
- [ ] Create MySQL database in CloudPanel, import `schema.sql`, then delete `schema.sql` from public root
- [ ] Place `config.php` one level above the document root with live credentials
- [ ] Issue Let's Encrypt TLS certificate and turn on Force HTTPS
- [ ] Verify mobile load over `https://`
