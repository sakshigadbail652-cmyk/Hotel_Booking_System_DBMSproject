# Hotel Management (PHP + MySQL)

This is a minimal, self-contained Hotel Management System demo built with PHP and MySQL (mysqli + prepared statements). It's designed to run on XAMPP/WAMP.

Quick start
1. Copy the `hotel_management` folder into `C:/xampp/htdocs/` (it should already be there if you're using this workspace).
2. Start Apache & MySQL in XAMPP.
3. Open http://localhost/<your-folder>/hotel_management/login.php in your browser. If you placed the `hotel_management` folder directly in `htdocs` use `http://localhost/hotel_management/login.php`.

Default admin credentials (auto-created):
- Email: admin@example.com
- Password: admin123

Notes
- `db.php` will attempt to connect to MySQL using user `root` with empty password (XAMPP defaults). If your setup differs, edit `db.php` to change credentials.
- The DB schema and a seeded admin user are created automatically on first request.
- All DB operations use prepared statements.
