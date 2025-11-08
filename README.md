# Simple PHP MySQL Blog

This small blog demonstrates registration, login, and a per-user posts CRUD (create, read, update, delete) using PHP and MySQL.

Quick setup:

1. Start XAMPP and MySQL.
2. Import `create_tables.sql` into MySQL (via phpMyAdmin or mysql client) to create `blog_db` and tables.

   Example using mysql client:

```powershell
mysql -u root -p < create_tables.sql
```

3. Ensure `db.php` contains correct DB credentials. By default it uses `root` with empty password and database name `blog_db`.

4. Place this project in `c:\xampp\htdocs\Blog` and open `http://localhost/Blog/login.php`.

Notes:
- Passwords are hashed using password_hash() and verified with password_verify().
- Only the post owner can edit or delete their posts.
