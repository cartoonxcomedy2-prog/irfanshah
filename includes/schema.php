<?php
declare(strict_types=1);

function schema_table_exists(PDO $pdo, string $tableName): bool
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*)
         FROM information_schema.TABLES
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?'
    );
    $stmt->execute([$tableName]);
    return (int) $stmt->fetchColumn() > 0;
}

function schema_column_exists(PDO $pdo, string $tableName, string $columnName): bool
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*)
         FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?'
    );
    $stmt->execute([$tableName, $columnName]);
    return (int) $stmt->fetchColumn() > 0;
}

function ensure_database_schema(PDO $pdo): void
{
    static $schemaChecked = false;
    if ($schemaChecked) {
        return;
    }
    $schemaChecked = true;

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS users (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(80) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS appointments (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            phone VARCHAR(30) NOT NULL,
            email VARCHAR(160) NOT NULL,
            appointment_date DATE NOT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS complaints (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            city VARCHAR(120) NOT NULL,
            complaint TEXT NOT NULL,
            image VARCHAR(255) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS reviews (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            rating TINYINT UNSIGNED NOT NULL,
            comment TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS gallery (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            image VARCHAR(255) NOT NULL,
            title VARCHAR(150) NOT NULL,
            description TEXT NOT NULL,
            location VARCHAR(150) NOT NULL,
            event_date DATE NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS hero_slides (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            image VARCHAR(255) NOT NULL,
            display_order INT UNSIGNED NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS settings (
            id TINYINT UNSIGNED PRIMARY KEY,
            main_image VARCHAR(255) DEFAULT NULL,
            main_quote VARCHAR(255) NOT NULL,
            about_text TEXT NOT NULL,
            phone VARCHAR(40) NOT NULL DEFAULT \'+92 300 0000000\',
            fax VARCHAR(40) NOT NULL DEFAULT \'+92 91 0000000\',
            office_address TEXT NOT NULL,
            map_embed_url VARCHAR(500) NOT NULL DEFAULT \'https://www.google.com/maps?q=Pakistan&output=embed\',
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
    );

    $settingsColumns = [
        'phone' => "ALTER TABLE settings ADD COLUMN phone VARCHAR(40) NOT NULL DEFAULT '+92 300 0000000' AFTER about_text",
        'fax' => "ALTER TABLE settings ADD COLUMN fax VARCHAR(40) NOT NULL DEFAULT '+92 91 0000000' AFTER phone",
        'office_address' => "ALTER TABLE settings ADD COLUMN office_address TEXT NULL AFTER fax",
        'map_embed_url' => "ALTER TABLE settings ADD COLUMN map_embed_url VARCHAR(500) NOT NULL DEFAULT 'https://www.google.com/maps?q=Pakistan&output=embed' AFTER office_address",
    ];

    foreach ($settingsColumns as $column => $sql) {
        if (!schema_column_exists($pdo, 'settings', $column)) {
            $pdo->exec($sql);
        }
    }

    $legacyColumns = [
        'contact_phone' => 'phone',
        'contact_fax' => 'fax',
        'contact_address' => 'office_address',
        'contact_map' => 'map_embed_url',
    ];
    $migrationDefaults = [
        'phone' => '+92 300 0000000',
        'fax' => '+92 91 0000000',
        'office_address' => '',
        'map_embed_url' => 'https://www.google.com/maps?q=Pakistan&output=embed',
    ];

    foreach ($legacyColumns as $legacyColumn => $newColumn) {
        if (schema_column_exists($pdo, 'settings', $legacyColumn)) {
            $defaultValue = $migrationDefaults[$newColumn] ?? '';
            $sql = "UPDATE settings
                    SET {$newColumn} = {$legacyColumn}
                    WHERE {$legacyColumn} IS NOT NULL
                      AND {$legacyColumn} <> ''
                      AND (
                          {$newColumn} IS NULL
                          OR {$newColumn} = ''";

            if ($defaultValue !== '') {
                $sql .= " OR {$newColumn} = ?";
            }

            $sql .= ')';
            $copyStmt = $pdo->prepare($sql);
            if ($defaultValue !== '') {
                $copyStmt->execute([$defaultValue]);
            } else {
                $copyStmt->execute();
            }
        }
    }

    if (schema_table_exists($pdo, 'slider_images')) {
        $heroSlideCount = (int) $pdo->query('SELECT COUNT(*) FROM hero_slides')->fetchColumn();
        if ($heroSlideCount === 0) {
            $legacySlides = $pdo->query('SELECT image FROM slider_images ORDER BY id ASC')->fetchAll();
            if ($legacySlides !== []) {
                $insertHeroSlide = $pdo->prepare('INSERT INTO hero_slides (image, display_order) VALUES (?, ?)');
                foreach ($legacySlides as $index => $slide) {
                    if (!empty($slide['image'])) {
                        $insertHeroSlide->execute([(string) $slide['image'], $index + 1]);
                    }
                }
            }
        }
    }

    $pdo->exec("UPDATE settings SET phone = '+92 300 0000000' WHERE phone IS NULL OR phone = ''");
    $pdo->exec("UPDATE settings SET fax = '+92 91 0000000' WHERE fax IS NULL OR fax = ''");
    $pdo->exec("UPDATE settings SET office_address = 'Office of Youth Affairs, Peshawar, Khyber Pakhtunkhwa, Pakistan' WHERE office_address IS NULL OR office_address = ''");
    $pdo->exec("UPDATE settings SET map_embed_url = 'https://www.google.com/maps?q=Pakistan&output=embed' WHERE map_embed_url IS NULL OR map_embed_url = ''");

    $insertDefaultAdminStmt = $pdo->prepare(
        'INSERT INTO users (username, password)
         SELECT ?, ?
         WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = ?)'
    );
    $insertDefaultAdminStmt->execute([
        'admin',
        '$2y$10$t9/3Czeowtb6r4eWxEjegeA1w7pZTAZKg.mjHNzBOUizBQVe1URfO',
        'admin',
    ]);

    $adminPasswordFromEnv = getenv('DEFAULT_ADMIN_PASSWORD');
    if ($adminPasswordFromEnv !== false && trim((string) $adminPasswordFromEnv) !== '') {
        $passwordHash = password_hash((string) $adminPasswordFromEnv, PASSWORD_DEFAULT);
        if (is_string($passwordHash) && $passwordHash !== '') {
            $updateAdminPasswordStmt = $pdo->prepare('UPDATE users SET password = ? WHERE username = ?');
            $updateAdminPasswordStmt->execute([$passwordHash, 'admin']);
        }
    }

    $insertDefaultSettingsStmt = $pdo->prepare(
        'INSERT INTO settings (id, main_image, main_quote, about_text, phone, fax, office_address, map_embed_url)
         SELECT 1, NULL, ?, ?, ?, ?, ?, ?
         WHERE NOT EXISTS (SELECT 1 FROM settings WHERE id = 1)'
    );
    $insertDefaultSettingsStmt->execute([
        'Youth is the strength of our nation.',
        'Irfan Shah works on youth empowerment, civic participation, and citizen-focused governance.',
        '+92 300 0000000',
        '+92 91 0000000',
        'Office of Youth Affairs, Peshawar, Khyber Pakhtunkhwa, Pakistan',
        'https://www.google.com/maps?q=Pakistan&output=embed',
    ]);
}
