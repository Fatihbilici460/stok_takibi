<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StokPro | Kurumsal Stok Yönetimi</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <aside class="sidebar">
        <div class="logo">
            <i class="fas fa-layer-group"></i> <span>StokPro</span>
        </div>
        <nav>
            <a href="#" class="active" onclick="showPage('dashboard')"><i class="fas fa-grid-2"></i> Dashboard</a>
            <a href="#" onclick="showPage('products')"><i class="fas fa-box-archive"></i> Envanter</a>
            <a href="#" onclick="showPage('movements')"><i class="fas fa-arrow-right-arrow-left"></i> Hareketler</a>
            <a href="#" onclick="showPage('suppliers')"><i class="fas fa-truck-fast"></i> Tedarikçiler</a>
            <a href="#" onclick="showPage('reports')"><i class="fas fa-chart-simple"></i> Raporlar</a>
        </nav>
    </aside>

    <main class="content">
        <!-- Dashboard Section -->
        <section id="dashboard" class="page">
            <header>
                <div>
                    <h1>Dashboard</h1>
                    <p>Sistem genel durumu ve kritik uyarılar.</p>
                </div>
            </header>
            
            <div class="stats-container">
                <div class="stat-card clickable" onclick="showPage('products')">
                    <div class="icon-box"><i class="fas fa-boxes-stacked"></i></div>
                    <h3 id="stat-total-products">0</h3>
                    <p>Toplam Ürün</p>
                </div>
                <div class="stat-card critical clickable" onclick="showCriticalProducts()">
                    <div class="icon-box"><i class="fas fa-triangle-exclamation"></i></div>
                    <h3 id="stat-critical-count">0</h3>
                    <p>Kritik Seviye</p>
                </div>
            </div>

            <div class="data-card">
                <div class="data-card-header">
                    <h3>Son İşlemler</h3>
                    <button class="btn-primary" style="padding: 8px 16px; font-size: 12px;" onclick="showPage('movements')">Tümünü Gör</button>
                </div>
                <table id="recent-movements-table">
                    <thead><tr><th>Ürün</th><th>İşlem</th><th>Miktar</th><th>Tarih</th></tr></thead>
                    <tbody></tbody>
                </table>
            </div>
        </section>

        <!-- Products Section -->
        <section id="products" class="page" style="display:none;">
            <header>
                <div>
                    <h1>Envanter Yönetimi</h1>
                    <p>Ürün kartlarını tanımlayın ve stokları izleyin.</p>
                </div>
                <div style="display: flex; gap: 12px;">
                    <select id="product-sort" onchange="loadProducts(currentFilter)" style="width: 180px;">
                        <option value="id_desc">En Yeni</option>
                        <option value="name_asc">İsim (A-Z)</option>
                        <option value="stock_asc">Stok (Azalan)</option>
                        <option value="stock_desc">Stok (Artan)</option>
                    </select>
                    <button class="btn-primary" onclick="openModal('productModal')"><i class="fas fa-plus"></i> Yeni Ürün</button>
                </div>
            </header>
            <div class="data-card">
                <table id="products-table">
                    <thead><tr><th>SKU</th><th>Ürün Adı</th><th>Kategori</th><th>Stok Durumu</th><th>Kritik</th><th>İşlem</th></tr></thead>
                    <tbody></tbody>
                </table>
            </div>
        </section>

        <!-- Reports Section -->
        <section id="reports" class="page" style="display:none;">
            <header>
                <div>
                    <h1>Analitik Raporlar</h1>
                    <p>Tüketim verilerini analiz edin ve PDF olarak dışa aktarın.</p>
                </div>
                <button class="btn-primary" style="background: var(--danger);" onclick="downloadPDF()">
                    <i class="fas fa-file-pdf"></i> PDF Dışa Aktar
                </button>
            </header>
            <div id="reports-print-area">
                <div style="text-align: left; margin-bottom: 40px; border-bottom: 2px solid var(--border); padding-bottom: 20px;">
                    <h2 style="font-size: 24px; color: var(--primary);">StokPro Tüketim Analizi</h2>
                    <p style="font-size: 14px; color: var(--text-muted);">Oluşturma Tarihi: <span id="report-date"></span></p>
                </div>
                <table id="reports-table" style="margin-bottom: 40px;">
                    <thead><tr><th>Ürün</th><th>Kategori</th><th>Toplam Tüketim</th></tr></thead>
                    <tbody></tbody>
                </table>
                <div style="max-width: 600px; margin: 0 auto;">
                    <canvas id="consumptionChart"></canvas>
                </div>
            </div>
        </section>

        <!-- Other Pages (Movements/Suppliers) -->
        <section id="movements" class="page" style="display:none;">
            <header><h1>Hareket Kayıtları</h1></header>
            <div class="data-card"><table id="movements-table"><thead><tr><th>Ürün</th><th>Tür</th><th>Miktar</th><th>Not</th><th>Zaman</th></tr></thead><tbody></tbody></table></div>
        </section>
        <section id="suppliers" class="page" style="display:none;">
            <header><h1>Tedarikçiler</h1><button class="btn-primary" onclick="openModal('supplierModal')">Yeni Tedarikçi</button></header>
            <div class="data-card"><table id="suppliers-table"><thead><tr><th>Firma</th><th>Yetkili</th><th>İletişim</th><th>E-posta</th></tr></thead><tbody></tbody></table></div>
        </section>
    </main>

    <!-- Modal: Product -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('productModal')">&times;</span>
            <h2>Ürün Tanımlama</h2>
            <form id="productForm">
                <div class="form-group"><label>Ürün Adı</label><input type="text" id="p_name" placeholder="Örn: A4 Kağıt" required></div>
                <div class="form-group"><label>SKU / Kod</label><input type="text" id="p_sku" placeholder="PROD-001" required></div>
                <div class="form-row">
                    <div class="form-group"><label>Kategori</label><select id="p_category"></select></div>
                    <div class="form-group"><label>Tedarikçi</label><select id="p_supplier"></select></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label>Mevcut Stok</label><input type="number" id="p_stock" value="0"></div>
                    <div class="form-group"><label>Kritik Seviye</label><input type="number" id="p_critical" value="10"></div>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">Ürünü Kaydet</button>
            </form>
        </div>
    </div>

    <!-- Modal: Supplier -->
    <div id="supplierModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('supplierModal')">&times;</span>
            <h2>Tedarikçi Kaydı</h2>
            <form id="supplierForm">
                <div class="form-group"><label>Firma Adı</label><input type="text" id="s_name" required></div>
                <div class="form-group"><label>Yetkili</label><input type="text" id="s_contact"></div>
                <div class="form-row">
                    <div class="form-group"><label>Telefon</label><input type="text" id="s_phone"></div>
                    <div class="form-group"><label>E-posta</label><input type="email" id="s_email"></div>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">Tedarikçiyi Kaydet</button>
            </form>
        </div>
    </div>

    <!-- Modal: Movement -->
    <div id="movementModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('movementModal')">&times;</span>
            <h2>Stok Güncelleme</h2>
            <form id="movementForm">
                <input type="hidden" id="m_product_id">
                <p id="m_product_name_label" style="font-size: 18px; font-weight: 800; color: var(--accent); margin-bottom: 24px;"></p>
                <div class="form-row">
                    <div class="form-group"><label>İşlem Türü</label><select id="m_type"><option value="IN">Stok Girişi (+)</option><option value="OUT">Stok Çıkışı (-)</option></select></div>
                    <div class="form-group"><label>Miktar</label><input type="number" id="m_quantity" required min="1"></div>
                </div>
                <div class="form-group"><label>İşlem Notu</label><textarea id="m_description" rows="3"></textarea></div>
                <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">İşlemi Onayla</button>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
