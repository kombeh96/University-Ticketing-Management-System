# Database Setup Instructions

## Manual Database Creation (Required)

Since MySQL/MariaDB service needs to be properly configured, please follow these steps:

### Option 1: Using phpMyAdmin (Recommended)
1. Open phpMyAdmin in your browser: http://localhost/phpmyadmin
2. Click on "New" in the left sidebar
3. Enter database name: `ustms`
4. Set collation to: `utf8mb4_unicode_ci`
5. Click "Create"

### Option 2: Using MySQL Command Line
```bash
# Start MySQL service (if not running)
sudo systemctl start mysql

# Login to MySQL
mysql -u root -p

# Create database
CREATE DATABASE ustms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

## After Database Creation

Once the database is created, run:
```bash
cd ustms
php artisan migrate
```

## Verify Database Connection

To test the connection:
```bash
php artisan tinker
\DB::connection()->getPdo();
```

If successful, you'll see PDO connection information.
