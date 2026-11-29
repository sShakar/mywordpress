# Security and Backup

## Backup

I made a script `scripts/backup.ps1` that saves the database and the wp-content folder to `C:\xampp\backups`.

Run it:

```
powershell -ExecutionPolicy Bypass -File scripts\backup.ps1
```

To restore:
1. Import `database.sql` in phpMyAdmin (Import tab).
2. Unzip `wp-content.zip` and replace the wp-content folder.

I don't upload backups to GitHub because the database has user info in it.

## Security

- Turned off the theme/plugin file editor in the dashboard with `DISALLOW_FILE_EDIT` in wp-config.php
- Blocked access to the `scripts` folder with `.htaccess`
- Backups are saved outside htdocs so they can't be opened from the browser
- wp-config.php is not uploaded to GitHub
- Used `esc_html` and `sanitize_text_field` in my plugin
- Used a child theme so the parent theme can still be updated

## For a real site

- Set a password for the MySQL root user
- Use a strong admin password
- Keep WordPress, themes and plugins updated
- Delete plugins and themes I don't use
- Use HTTPS
