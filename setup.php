<?php
// Kurulum Betiği (Setup)
$host = 'localhost';
$user = 'root';
$pass = '';

try {
    // 1. MySQL Sunucusuna Bağlan
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Veritabanını Oluştur
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `stok_takip` CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci");
    $pdo->exec("USE `stok_takip` ");
    echo "✔ Veritabanı 'stok_takip' oluşturuldu veya zaten mevcut.<br>";

    // 3. Tabloları Oluştur
    $sql = "
    CREATE TABLE IF NOT EXISTS `categories` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `name` VARCHAR(100) NOT NULL,
      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;

    CREATE TABLE IF NOT EXISTS `suppliers` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `company_name` VARCHAR(150) NOT NULL,
      `contact_person` VARCHAR(100),
      `phone` VARCHAR(20),
      `email` VARCHAR(100),
      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;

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
    ) ENGINE=InnoDB;

    CREATE TABLE IF NOT EXISTS `movements` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `product_id` INT NOT NULL,
      `type` ENUM('IN', 'OUT') NOT NULL,
      `quantity` INT NOT NULL,
      `description` TEXT,
      `movement_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB;
    ";

    $pdo->exec($sql);
    echo "✔ Tablolar başarıyla oluşturuldu.<br>";

    // 4. Örnek Verileri Ekle (Eğer tablolar boşsa)
    $count = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    if ($count == 0) {
        $pdo->exec("INSERT INTO `categories` (`name`) VALUES ('Ofis Malzemeleri'), ('Temizlik'), ('Teknoloji')");
        $pdo->exec("INSERT INTO `suppliers` (`company_name`, `contact_person`, `phone`) VALUES ('ABC Kağıtçılık', 'Ahmet Bey', '0212 555 11 22')");
        $pdo->exec("INSERT INTO `products` (`category_id`, `supplier_id`, `name`, `sku`, `stock_quantity`, `critical_level`) VALUES (1, 1, 'A4 Kağıt 80gr', 'A4-001', 50, 20)");
        echo "✔ Örnek veriler yüklendi.<br>";
    }

    echo "<br><b>Kurulum tamamlandı!</b> <a href='index.php'>Sisteme Git</a>";

} catch (PDOException $e) {
    die("HATA: " . $e->getMessage());
}
?>
