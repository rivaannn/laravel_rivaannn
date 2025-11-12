-- ============================================
-- SCRIPT MIGRATION DAN SEED
-- Sistem Manajemen Rumah Sakit
-- ============================================

-- PENJELASAN:
-- File ini berisi SQL script yang dihasilkan dari Laravel Migration dan Seeder
-- Untuk Laravel, lebih baik menggunakan command artisan:
-- php artisan migrate:fresh --seed

-- ============================================
-- 1. MIGRATION: CREATE USERS TABLE
-- ============================================
-- File: database/migrations/0001_01_01_000000_create_users_table.php
-- Tabel untuk menyimpan data user yang dapat login

CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `email_verified_at` TIMESTAMP NULL,
    `password` VARCHAR(255) NOT NULL,
    `remember_token` VARCHAR(100) NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 2. MIGRATION: ADD USERNAME TO USERS TABLE
-- ============================================
-- File: database/migrations/2025_11_12_150227_add_username_to_users_table.php
-- Menambahkan kolom username untuk login

ALTER TABLE `users`
ADD COLUMN `username` VARCHAR(255) NOT NULL UNIQUE AFTER `name`;

-- ============================================
-- 3. MIGRATION: CREATE HOSPITALS TABLE
-- ============================================
-- File: database/migrations/2025_11_12_150911_create_hospitals_table.php
-- Tabel untuk menyimpan data rumah sakit

CREATE TABLE IF NOT EXISTS `hospitals` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL COMMENT 'Nama Rumah Sakit',
    `address` VARCHAR(255) NULL COMMENT 'Alamat Rumah Sakit',
    `email` VARCHAR(255) NULL COMMENT 'Email Rumah Sakit',
    `phone` VARCHAR(255) NULL COMMENT 'Telepon Rumah Sakit',
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 4. MIGRATION: CREATE PATIENTS TABLE
-- ============================================
-- File: database/migrations/2025_11_12_150936_create_patients_table.php
-- Tabel untuk menyimpan data pasien dengan relasi ke rumah sakit

CREATE TABLE IF NOT EXISTS `patients` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL COMMENT 'Nama Pasien',
    `address` VARCHAR(255) NULL COMMENT 'Alamat Pasien',
    `phone` VARCHAR(255) NULL COMMENT 'No Telepon Pasien',
    `hospital_id` BIGINT UNSIGNED NOT NULL COMMENT 'ID Rumah Sakit (Foreign Key)',
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,

    -- Foreign Key Constraint
    -- Jika rumah sakit dihapus, pasiennya juga ikut terhapus (cascade)
    CONSTRAINT `patients_hospital_id_foreign`
        FOREIGN KEY (`hospital_id`)
        REFERENCES `hospitals`(`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Index untuk performa query
CREATE INDEX `patients_hospital_id_index` ON `patients`(`hospital_id`);

-- ============================================
-- 5. SEEDER: USER DATA
-- ============================================
-- File: database/seeders/DatabaseSeeder.php
-- Insert user admin untuk login

INSERT INTO `users` (`name`, `username`, `email`, `password`, `created_at`, `updated_at`)
VALUES (
    'Admin User',
    'admin',
    'admin@example.com',
    '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: password
    NOW(),
    NOW()
);

-- ============================================
-- 6. SEEDER: HOSPITAL DATA
-- ============================================
-- Insert 3 rumah sakit untuk testing

INSERT INTO `hospitals` (`name`, `address`, `email`, `phone`, `created_at`, `updated_at`)
VALUES
    (
        'RS Harapan Kita',
        'Jl. Letjen S. Parman Kav. 87, Jakarta Barat',
        'info@rshk.co.id',
        '021-5684085',
        NOW(),
        NOW()
    ),
    (
        'RS Cipto Mangunkusumo',
        'Jl. Diponegoro No. 71, Jakarta Pusat',
        'info@rscm.co.id',
        '021-3149494',
        NOW(),
        NOW()
    ),
    (
        'RS Siloam Hospitals',
        'Jl. Garnisun Dalam No. 2-3, Jakarta Pusat',
        'info@siloam.co.id',
        '021-23587777',
        NOW(),
        NOW()
    );

-- ============================================
-- 7. SEEDER: PATIENT DATA
-- ============================================
-- Insert 5 pasien dengan berbagai rumah sakit

INSERT INTO `patients` (`name`, `address`, `phone`, `hospital_id`, `created_at`, `updated_at`)
VALUES
    -- Pasien RS Harapan Kita (hospital_id = 1)
    (
        'Budi Santoso',
        'Jl. Kebon Jeruk No. 10, Jakarta',
        '081234567890',
        1,
        NOW(),
        NOW()
    ),
    (
        'Siti Nurhaliza',
        'Jl. Sudirman No. 25, Jakarta',
        '081234567891',
        1,
        NOW(),
        NOW()
    ),
    -- Pasien RS Cipto Mangunkusumo (hospital_id = 2)
    (
        'Ahmad Dhani',
        'Jl. Thamrin No. 15, Jakarta',
        '081234567892',
        2,
        NOW(),
        NOW()
    ),
    (
        'Dewi Lestari',
        'Jl. Gatot Subroto No. 8, Jakarta',
        '081234567893',
        2,
        NOW(),
        NOW()
    ),
    -- Pasien RS Siloam (hospital_id = 3)
    (
        'Rina Susanti',
        'Jl. Kuningan No. 12, Jakarta',
        '081234567894',
        3,
        NOW(),
        NOW()
    );

-- ============================================
-- VERIFICATION QUERIES
-- ============================================
-- Query untuk memverifikasi data sudah masuk

-- Cek user
SELECT * FROM users;

-- Cek hospitals
SELECT * FROM hospitals;

-- Cek patients
SELECT * FROM patients;

-- Cek patients dengan join hospital (untuk melihat relasi)
SELECT
    p.id,
    p.name AS patient_name,
    p.address AS patient_address,
    p.phone AS patient_phone,
    h.name AS hospital_name,
    h.address AS hospital_address
FROM patients p
INNER JOIN hospitals h ON p.hospital_id = h.id;

-- ============================================
-- PENJELASAN RELASI DATABASE
-- ============================================

/*
RELASI ONE-TO-MANY:
- Satu Rumah Sakit (hospitals) MEMILIKI banyak Pasien (patients)
- Satu Pasien (patients) DIMILIKI oleh satu Rumah Sakit (hospitals)

FOREIGN KEY:
- Kolom `hospital_id` di tabel `patients` adalah foreign key
- Mereferensi ke kolom `id` di tabel `hospitals`
- ON DELETE CASCADE: Jika rumah sakit dihapus, pasiennya ikut terhapus

CONTOH:
Jika kita hapus RS Harapan Kita (id=1):
- Budi Santoso (hospital_id=1) akan ikut terhapus
- Siti Nurhaliza (hospital_id=1) akan ikut terhapus

Ini mencegah data orphan (pasien tanpa rumah sakit).
*/

-- ============================================
-- CARA MENJALANKAN DI LARAVEL
-- ============================================

/*
Lebih baik menggunakan Laravel Artisan Command:

1. Fresh Migration (hapus semua tabel dan buat ulang):
   php artisan migrate:fresh

2. Migration + Seeder:
   php artisan migrate:fresh --seed

3. Hanya Seeder:
   php artisan db:seed

4. Rollback migration:
   php artisan migrate:rollback

5. Cek status migration:
   php artisan migrate:status
*/
