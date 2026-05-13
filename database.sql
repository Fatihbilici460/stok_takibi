-- Stok ve Sarf Malzeme Yönetim Sistemi Veritabanı
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+03:00";

-- 1. Kategoriler
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- 2. Tedarikçiler
CREATE TABLE IF NOT EXISTS `suppliers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `company_name` VARCHAR(150) NOT NULL,
  `contact_person` VARCHAR(100),
  `phone` VARCHAR(20),
  `email` VARCHAR(100),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- 3. Ürünler (Stok Kartı)
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT,
  `supplier_id` INT,
  `name` VARCHAR(255) NOT NULL,
  `sku` VARCHAR(50) UNIQUE,
  `stock_quantity` INT DEFAULT 0,
  `critical_level` INT DEFAULT 10,
  `unit` VARCHAR(20) DEFAULT 'Adet',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- 4. Stok Hareketleri
CREATE TABLE IF NOT EXISTS `movements` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `product_id` INT NOT NULL,
  `type` ENUM('IN', 'OUT') NOT NULL, -- IN: Giriş, OUT: Çıkış
  `quantity` INT NOT NULL,
  `description` TEXT,
  `movement_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- Örnek veriler
INSERT INTO `categories` (`name`) VALUES ('Ofis Malzemeleri'), ('Temizlik'), ('Teknoloji');
INSERT INTO `suppliers` (`company_name`, `contact_person`, `phone`) VALUES ('ABC Kağıtçılık', 'Ahmet Bey', '0212 555 11 22');
INSERT INTO `products` (`category_id`, `supplier_id`, `name`, `sku`, `stock_quantity`, `critical_level`) VALUES 
(1, 1, 'A4 Kağıt 80gr', 'A4-001', 50, 20),
(1, 1, 'Mavi Tükenmez Kalem', 'PEN-002', 5, 15);
COMMIT;
