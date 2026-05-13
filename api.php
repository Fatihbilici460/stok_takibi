<?php
require_once 'config.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_summary':
        // Dashboard özet verileri
        $totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
        $criticalCount = $pdo->query("SELECT COUNT(*) FROM products WHERE stock_quantity <= critical_level")->fetchColumn();
        $recentMovements = $pdo->query("SELECT m.*, p.name as product_name FROM movements m JOIN products p ON m.product_id = p.id ORDER BY movement_date DESC LIMIT 5")->fetchAll();
        
        echo json_encode([
            'total_products' => $totalProducts,
            'critical_count' => $criticalCount,
            'recent_movements' => $recentMovements
        ]);
        break;

    case 'get_products':
        // Ürün listesi (Kategori ve Tedarikçi bilgileriyle birlikte)
        $sql = "SELECT p.*, c.name as category_name, s.company_name as supplier_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN suppliers s ON p.supplier_id = s.id 
                ORDER BY p.id DESC";
        $products = $pdo->query($sql)->fetchAll();
        echo json_encode($products);
        break;

    case 'add_product':
        // Yeni Ürün Ekleme
        $data = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare("INSERT INTO products (name, category_id, supplier_id, sku, stock_quantity, critical_level, unit) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $result = $stmt->execute([
            $data['name'], $data['category_id'], $data['supplier_id'], 
            $data['sku'], $data['stock_quantity'], $data['critical_level'], $data['unit']
        ]);
        echo json_encode(['success' => $result]);
        break;

    case 'update_stock':
        // Stok Hareketi (Giriş/Çıkış)
        $data = json_decode(file_get_contents('php://input'), true);
        $pdo->beginTransaction();
        try {
            // 1. Hareketi kaydet
            $stmt = $pdo->prepare("INSERT INTO movements (product_id, type, quantity, description) VALUES (?, ?, ?, ?)");
            $stmt->execute([$data['product_id'], $data['type'], $data['quantity'], $data['description']]);

            // 2. Ürün stoğunu güncelle
            $operator = ($data['type'] == 'IN') ? '+' : '-';
            $updateSql = "UPDATE products SET stock_quantity = stock_quantity $operator ? WHERE id = ?";
            $stmt = $pdo->prepare($updateSql);
            $stmt->execute([$data['quantity'], $data['product_id']]);

            $pdo->commit();
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        break;

    case 'get_categories':
        echo json_encode($pdo->query("SELECT * FROM categories")->fetchAll());
        break;

    case 'get_suppliers':
        echo json_encode($pdo->query("SELECT * FROM suppliers")->fetchAll());
        break;

    case 'add_supplier':
        // Yeni Tedarikçi Ekleme
        $data = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare("INSERT INTO suppliers (company_name, contact_person, phone, email) VALUES (?, ?, ?, ?)");
        $result = $stmt->execute([
            $data['company_name'], $data['contact_person'], $data['phone'], $data['email']
        ]);
        echo json_encode(['success' => $result]);
        break;

    case 'get_reports':
        // En çok tüketilen (çıkış yapılan) 5 ürün ve kategorileri
        $sql = "SELECT p.name, c.name as category_name, SUM(m.quantity) as total_out 
                FROM movements m 
                JOIN products p ON m.product_id = p.id 
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE m.type = 'OUT' 
                GROUP BY m.product_id 
                ORDER BY total_out DESC LIMIT 5";
        echo json_encode($pdo->query($sql)->fetchAll());
        break;

    default:
        echo json_encode(['error' => 'Geçersiz işlem']);
        break;
}
?>
