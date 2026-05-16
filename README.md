# Blog (PHP)

Simple PHP blog application intended to run on a local XAMPP (Apache + MySQL) setup.

## Overview

This repository is a small blog site with user registration/login and basic post CRUD operations.

## Requirements

- PHP (7.4+ recommended)
- MySQL / MariaDB
- XAMPP (or other Apache+PHP+MySQL stack)

## Quick Setup

1. Place the `Blog` folder inside your web root (for XAMPP: `C:\\xampp\\htdocs\\Blog`).
2. Start Apache and MySQL using the XAMPP control panel.
3. Import the database schema:
   - Open phpMyAdmin and import `blog_1.sql` (root) or `db/queries.sql`.
4. Configure database connection:
   - Edit `config/db.php` and set your DB host, name, user, and password.
5. Open the app in your browser: `http://localhost/Blog/` (or `http://localhost/Blog/index.php`).

## Common Files

- `index.php` — Home / posts list
- `viewPost.php` — Single post view
- `addPost.php`, `editPost.php`, `deletePost.php` — Post management pages
- `Login.php`, `register.php`, `Logout.php` — Authentication pages
- `config/db.php` — Database configuration
- `handle/*` — Form handlers for create/edit/login/register
- `inc/header.php`, `inc/footer.php` — Shared layout
- `assets/` — CSS, JS, images (post uploads in `assets/images/postImage/`)
- `lang/` and `inc/lang.php` — Language strings

## Notes

- Image uploads are stored in `assets/images/postImage/` — ensure this folder is writable by the web server if uploading images.
- To reset the database, re-import the SQL file mentioned above.
- If you enable pretty URLs or move the app, update any paths in `inc/header.php` and `config/db.php` as needed.

## Troubleshooting

- Blank pages: enable PHP error display in `php.ini` or check Apache/PHP error logs.
- DB connection errors: confirm credentials in `config/db.php` and that MySQL is running.

If you want, I can add usage examples, default credentials, or a sample import script—tell me which.
