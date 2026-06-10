Database structure for Kopijo (for MySQL / phpMyAdmin)

1) menus
- id: BIGINT unsigned AUTO_INCREMENT PRIMARY KEY
- nama: VARCHAR(255) NOT NULL
- kategori: VARCHAR(50) NULL
- harga: DECIMAL(10,2) NOT NULL
- stok: INT NOT NULL DEFAULT 0
- gambar: VARCHAR(255) NULL    -- stored path like "menu/163423423_name.jpg"
- deskripsi: TEXT NULL
- is_available: TINYINT(1) NOT NULL DEFAULT 1
- created_at: TIMESTAMP NULL
- updated_at: TIMESTAMP NULL
- deleted_at: TIMESTAMP NULL (soft deletes)

2) barangs (warehouse items)
- id
- nama
- harga
- stok
- other fields as in migrations

3) orders
- id
- user_id (nullable)
- total_amount DECIMAL(10,2)
- status VARCHAR(50)
- created_at, updated_at

4) order_items
- id
- order_id (FK)
- menu_id (FK)
- harga DECIMAL(10,2)
- jumlah INT
- total DECIMAL(10,2)

5) users
- id
- name
- email
- password
- timestamps

Notes / actions to migrate from SQLite to MySQL:
- Create a MySQL database (e.g., `kopijo`) in phpMyAdmin.
- Update `.env` DB settings (already set to MySQL defaults in repo).
- Run migrations: `php artisan migrate` (ensure DB user has privileges).
- If you want to import existing SQLite data, dump SQLite and import into MySQL (or use Laravel migrations + seeders).

Image storage:
- Files saved to `storage/app/public/menu/...`
- Ensure `php artisan storage:link` is run so `public/storage` points to `storage/app/public`.
- In views the accessor `gambarUrl` resolves to `asset('storage/' . $this->gambar)`.

If you want, I can prepare a SQL dump for the current SQLite data and a migration script to import it into MySQL.
