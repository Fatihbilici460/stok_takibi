<?php
// Veritabanı Yapılandırması
$host = 'localhost';
$db   = 'stok_takip';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // Hata durumunda (Örn: Veritabanı yoksa) kullanıcıya teknik detay vermeden mesaj gösterilebilir
     // throw new \PDOException($e->getMessage(), (int)$e->getCode());
     die("Veritabanı bağlantısı kurulamadı. Lütfen 'stok_takip' veritabanının mevcut olduğundan ve config.php ayarlarının doğruluğundan emin olun.");
}
?>
