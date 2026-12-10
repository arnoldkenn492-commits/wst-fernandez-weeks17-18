# Track A (Local XAMPP) vs Track B (CloudPanel Live Subdomain)

1. **Web Server & Config Rules:** Local XAMPP runs Apache and honors `.htaccess` directly, while CloudPanel uses Nginx and ignores `.htaccess` (headers and compression move into the Nginx vhost config).
2. **Filesystem Case Sensitivity:** Windows NTFS treats `itemRepository.php` and `itemrepository.php` identically, whereas Linux ext4 on CloudPanel is strictly case-sensitive.
3. **Database Credentials Placement:** Track A stores `config.php` inside the repo folder (ignored by `.gitignore`); Track B places `config.php` outside the public web root.
4. **Transport Security:** Track A runs on local HTTP (`http://localhost/...`), whereas Track B enforces HTTPS with Let's Encrypt TLS.
