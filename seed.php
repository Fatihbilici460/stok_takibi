<?php
require_once 'config.php';

try {
    // 1. Mevcut verileri temizleyelim (isteğe bağlı, temiz bir başlangıç için)
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    $pdo->exec("TRUNCATE TABLE movements");
    $pdo->exec("TRUNCATE TABLE products");
    $pdo->exec("TRUNCATE TABLE suppliers");
    $pdo->exec("TRUNCATE TABLE categories");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

    // 2. Kategoriler
    $pdo->exec("INSERT INTO categories (name) VALUES ('Ofis Malzemeleri'), ('Temizlik'), ('Teknoloji'), ('Gıda & İçecek'), ('Mobilya')");
    $catIds = $pdo->query("SELECT id FROM categories")->fetchAll(PDO::FETCH_COLUMN);

    // 3. Tedarikçiler
    $suppliers = [
        ['Global Kırtasiye Ltd.', 'Mert Yılmaz', '0212 111 22 33', 'info@global.com'],
        ['Tekno Market A.Ş.', 'Ayşe Demir', '0216 444 55 66', 'satis@teknomarket.com'],
        ['Hijyen Dünyası', 'Canan Ak', '0232 777 88 99', 'destek@hijyen.com'],
        ['Yiyecek Deposu', 'Hakan Can', '0312 333 44 55', 'depo@yiyecek.com'],
        ['Ofis Konfor Mobilya', 'Selin Arı', '0224 555 66 77', 'iletisim@ofiskonfor.com']
    ];
    $stmt = $pdo->prepare("INSERT INTO suppliers (company_name, contact_person, phone, email) VALUES (?, ?, ?, ?)");
    foreach ($suppliers as $s) $stmt->execute($s);
    $supIds = $pdo->query("SELECT id FROM suppliers")->fetchAll(PDO::FETCH_COLUMN);

    // 4. Ürünler
    $products = [
        ['A4 Kağıt (500lü)', 'A4-BK01', 1, 1, 100, 20],
        ['Sıvı Sabun 5L', 'TEM-S05', 2, 3, 50, 10],
        ['Kablosuz Mouse', 'TEK-M02', 3, 2, 30, 5],
        ['Türk Kahvesi 1kg', 'GID-K01', 4, 4, 20, 5],
        ['Ergonomik Koltuk', 'MOB-K01', 5, 5, 10, 2],
        ['Mavi Klasör', 'OFI-K12', 1, 1, 200, 50],
        ['USB Bellek 64GB', 'TEK-U64', 3, 2, 45, 10],
        ['Çamaşır Suyu 2L', 'TEM-C02', 2, 3, 40, 15],
        ['Bitki Çayı (20li)', 'GID-C20', 4, 4, 15, 8],
        ['Led Ampul 9W', 'TEK-L09', 3, 2, 60, 20],
        ['Zımba Teli No:10', 'OFI-Z10', 1, 1, 150, 30],
        ['Defter A5 Çizgili', 'OFI-D5C', 1, 1, 80, 25]
    ];
    $stmt = $pdo->prepare("INSERT INTO products (name, sku, category_id, supplier_id, stock_quantity, critical_level) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($products as $p) $stmt->execute($p);
    $prodIds = $pdo->query("SELECT id FROM products")->fetchAll(PDO::FETCH_COLUMN);

    // 5. Stok Hareketleri (Rastgele Giriş/Çıkışlar)
    $stmt = $pdo->prepare("INSERT INTO movements (product_id, type, quantity, description) VALUES (?, ?, ?, ?)");
    
    foreach ($prodIds as $pid) {
        // Her ürün için önce bir giriş yapalım
        $stmt->execute([$pid, 'IN', rand(10, 50), 'İlk stok yüklemesi']);
        
        // Rastgele 2-4 tane çıkış (tüketim) yapalım
        $outCount = rand(2, 4);
        for ($i=0; $i < $outCount; $i++) {
            $qty = rand(1, 8);
            $stmt->execute([$pid, 'OUT', $qty, 'Bölüm ihtiyacı için çıkış']);
            
            // Ürün tablosundaki stoku da güncelleyelim (simülasyon için)
            $pdo->exec("UPDATE products SET stock_quantity = stock_quantity - $qty WHERE id = $pid");
        }
    }

    echo "<h2>Veri Tohumlama Başarılı!</h2>";
    echo "<ul>
            <li>5 Kategori eklendi.</li>
            <li>5 Tedarikçi eklendi.</li>
            <li>12 Ürün eklendi.</li>
            <li>30+ Stok hareketi oluşturuldu.</li>
          </ul>";
    echo "<a href='index.php' style='padding:10px 20px; background:#3498db; color:white; text-decoration:none; border-radius:5px;'>Dashboard'u İncele</a>";

} catch (PDOException $e) {
    die("HATA: " . $e->getMessage());
}
?>
