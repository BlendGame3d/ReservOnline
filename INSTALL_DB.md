# Installing the Database (MariaDB / MySQL)

This project supports both SQLite (default) and MySQL/MariaDB. You can let the app create the MySQL database automatically on first run or import the provided schema manually.

## Quick automatic setup (WAMP - MariaDB)
1. Open `app/config.php` and set:

```php
define('DB_TYPE', 'mysql');
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'reserv_online');
define('DB_USER', 'root');
define('DB_PASS', '');
```

2. Make sure the PHP PDO MySQL extension is enabled (check `phpinfo()` or WAMP settings).
3. Load the site in your browser. On first run, the app will:
   - Create the database `reserv_online` if it doesn't exist
   - Create tables using `database/schema_mysql.sql`
   - Seed basic example data

If the app throws an error about the missing `schema_mysql.sql` file, ensure it exists at `database/schema_mysql.sql`.

Note: On first successful import the app seeds example data. It now inserts **20 flights, 20 hotels (with room entries)** and **20 activities** to help you test search pages. To regenerate the data: drop the `reserv_online` database (MySQL) or delete `database/reserv_online.db` (SQLite) and reload the site.

## Manual import (if automatic creation fails)
1. In WAMP, open phpMyAdmin or use the mysql cli.
2. Create the database and import the schema:

```sql
CREATE DATABASE IF NOT EXISTS `reserv_online` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `reserv_online`;
```

3. Import the `database/schema_mysql.sql` file using phpMyAdmin (Import tab) or the mysql CLI:

```bash
mysql -u root -p reserv_online < database/schema_mysql.sql
```

(If `root` has no password, omit `-p`.)

## Troubleshooting
- PDO MySQL extension missing: enable `pdo_mysql` in your `php.ini` and restart WAMP.
- Permissions error creating the database: ensure your DB user has CREATE DATABASE privileges.
- Charset issues: the schema uses utf8mb4; ensure your MySQL server supports it (modern versions do).
- "Index column size too large" (SQLSTATE[HY000] 1709):
  - Cause: some MySQL/MariaDB configurations limit index prefix size to 767 bytes; indexed VARCHAR(255) with `utf8mb4` can exceed that (255*4 = 1020 bytes).
  - Quick fix: change indexed VARCHAR columns to `VARCHAR(191)` (191*4 = 764 bytes) and re-import the schema, e.g.:

```sql
ALTER TABLE users MODIFY email VARCHAR(191) NOT NULL;
```

  - Alternative: enable larger index prefixes by setting InnoDB options in your MySQL config (`my.ini`) and restart MySQL:

```ini
[mysqld]
innodb_file_per_table=1
innodb_file_format=Barracuda
innodb_large_prefix=1
```

  - If the database creation already failed, drop the database and re-run the import or just run the `ALTER TABLE` command above on the existing DB.

- Missing table errors (SQLSTATE[42S02] 1146):
  - Cause: the application expects tables (e.g., `reviews`) that don't exist because the schema import failed part-way or an older schema was used.
  - Fix: either drop the `reserv_online` database and let the app recreate it, or manually create the missing table(s) with the proper statements. Example for `reviews`:

```sql
CREATE TABLE IF NOT EXISTS reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  item_type VARCHAR(50),
  item_id INT,
  rating INT,
  comment TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
```

- Note: some MariaDB versions do not support `CREATE INDEX IF NOT EXISTS`; the schema has been updated to use plain `CREATE INDEX` and `app/Database.php` will automatically retry index creation without the `IF NOT EXISTS` clause if needed. If you still see syntax errors on index creation, drop the DB and re-run the site to allow the schema to import cleanly.

- If `add to cart` fails silently or items are not added, it may be caused by a schema mismatch: older MySQL DBs may not have the `additional_data` column in `cart_items`. You can either drop the `reserv_online` database and reload the site or run:

```sql
ALTER TABLE cart_items ADD COLUMN additional_data TEXT;
ALTER TABLE cart_items ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP;
```

This repository's schema now includes `additional_data` and `created_at` for `cart_items` to support hotel room metadata and keep created timestamps.

## Reverting to SQLite
If you prefer SQLite, set in `app/config.php`:

```php
define('DB_TYPE', 'sqlite');
```

The app will use `database/reserv_online.db`.

---

If you want, I can also add a CLI script to force-recreate the DB (drop and re-import) for development purposes.