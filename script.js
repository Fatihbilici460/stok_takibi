document.addEventListener('DOMContentLoaded', () => {
    loadSummary();
    loadCategories();
    loadSuppliers();
});

let consumptionChart = null;
let currentFilter = null;

// Sayfa Yönetimi
function showPage(pageId, filter = null) {
    currentFilter = filter;
    document.querySelectorAll('.page').forEach(p => p.style.display = 'none');
    const targetPage = document.getElementById(pageId);
    if (targetPage) targetPage.style.display = 'block';
    
    document.querySelectorAll('.sidebar nav a').forEach(a => a.classList.remove('active'));
    const activeLink = Array.from(document.querySelectorAll('.sidebar nav a')).find(a => a.getAttribute('onclick')?.includes(`'${pageId}'`));
    if (activeLink) activeLink.classList.add('active');

    if (pageId === 'products') loadProducts(filter);
    if (pageId === 'dashboard') loadSummary();
    if (pageId === 'movements') loadMovements();
    if (pageId === 'suppliers') loadSuppliersPage();
    if (pageId === 'reports') loadReports();
}

function showCriticalProducts() { showPage('products', 'critical'); }

// Dashboard Verileri
async function loadSummary() {
    const res = await fetch('api.php?action=get_summary');
    const data = await res.json();
    
    document.getElementById('stat-total-products').innerText = data.total_products;
    document.getElementById('stat-critical-count').innerText = data.critical_count;
    
    const tbody = document.querySelector('#recent-movements-table tbody');
    tbody.innerHTML = data.recent_movements.map(m => `
        <tr>
            <td><strong>${m.product_name}</strong></td>
            <td>
                <span class="badge ${m.type === 'IN' ? 'badge-success' : 'badge-critical'}">
                    <i class="fas fa-circle" style="font-size:8px;"></i> ${m.type === 'IN' ? 'Giriş' : 'Çıkış'}
                </span>
            </td>
            <td>${m.quantity} Adet</td>
            <td><small style="color:var(--text-muted); font-weight:600;">${new Date(m.movement_date).toLocaleDateString('tr-TR')}</small></td>
        </tr>
    `).join('');
}

// Ürün Listesi
async function loadProducts(filter = null) {
    const res = await fetch('api.php?action=get_products');
    let products = await res.json();
    const sortType = document.getElementById('product-sort').value;

    if (filter === 'critical') {
        products = products.filter(p => parseInt(p.stock_quantity) <= parseInt(p.critical_level));
    }

    products.sort((a, b) => {
        switch (sortType) {
            case 'name_asc': return a.name.localeCompare(b.name, 'tr');
            case 'stock_asc': return parseInt(b.stock_quantity) - parseInt(a.stock_quantity);
            case 'stock_desc': return parseInt(a.stock_quantity) - parseInt(b.stock_quantity);
            default: return parseInt(b.id) - parseInt(a.id);
        }
    });
    
    const tbody = document.querySelector('#products-table tbody');
    tbody.innerHTML = products.map(p => {
        const isCritical = parseInt(p.stock_quantity) <= parseInt(p.critical_level);
        return `
            <tr>
                <td><code style="background:var(--accent-light); color:var(--accent); padding:4px 8px; border-radius:6px; font-weight:700;">${p.sku}</code></td>
                <td><strong>${p.name}</strong></td>
                <td><span class="badge badge-neutral">${p.category_name || '-'}</span></td>
                <td>
                    <span class="badge ${isCritical ? 'badge-critical' : 'badge-success'}">
                        ${p.stock_quantity} Adet
                    </span>
                </td>
                <td><span style="color:var(--text-muted); font-weight:700;">${p.critical_level}</span></td>
                <td>
                    <button class="btn-primary" style="padding: 6px 12px; font-size: 11px;" onclick="openMovementModal(${p.id}, '${p.name}')">
                        <i class="fas fa-plus-minus"></i> STOK
                    </button>
                </td>
            </tr>
        `;
    }).join('');
}

// Hareket Kayıtları
async function loadMovements() {
    const res = await fetch('api.php?action=get_summary');
    const data = await res.json();
    const tbody = document.querySelector('#movements-table tbody');
    tbody.innerHTML = data.recent_movements.map(m => `
        <tr>
            <td><strong>${m.product_name}</strong></td>
            <td><span class="badge ${m.type === 'IN' ? 'badge-success' : 'badge-critical'}">${m.type === 'IN' ? 'Giriş' : 'Çıkış'}</span></td>
            <td><strong>${m.quantity}</strong></td>
            <td>${m.description || '-'}</td>
            <td><small>${new Date(m.movement_date).toLocaleString('tr-TR')}</small></td>
        </tr>
    `).join('');
}

// Tedarikçi Sayfası
async function loadSuppliersPage() {
    const res = await fetch('api.php?action=get_suppliers');
    const data = await res.json();
    const tbody = document.querySelector('#suppliers-table tbody');
    tbody.innerHTML = data.map(s => `
        <tr>
            <td><strong>${s.company_name}</strong></td>
            <td>${s.contact_person || '-'}</td>
            <td><i class="fas fa-phone" style="color:var(--accent); margin-right:8px;"></i> ${s.phone || '-'}</td>
            <td><small>${s.email || '-'}</small></td>
        </tr>
    `).join('');
}

// Raporlar & PDF
async function loadReports() {
    const res = await fetch('api.php?action=get_reports');
    const data = await res.json();
    document.getElementById('report-date').innerText = new Date().toLocaleString('tr-TR');

    const tbody = document.querySelector('#reports-table tbody');
    tbody.innerHTML = data.map(r => `
        <tr>
            <td><strong>${r.name}</strong></td>
            <td><span class="badge badge-neutral">${r.category_name || '-'}</span></td>
            <td style="color:var(--danger); font-weight:800;">${r.total_out} Adet</td>
        </tr>
    `).join('');

    setTimeout(() => {
        const ctx = document.getElementById('consumptionChart').getContext('2d');
        if (consumptionChart) consumptionChart.destroy();
        consumptionChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.map(r => r.name),
                datasets: [{
                    label: 'Tüketim',
                    data: data.map(r => r.total_out),
                    backgroundColor: '#6366f1',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { font: { weight: 'bold' } } } }
            }
        });
    }, 100);
}

function downloadPDF() {
    const element = document.getElementById('reports-print-area');
    const opt = {
        margin: 1,
        filename: 'StokPro_Rapor.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
    };
    html2pdf().set(opt).from(element).save();
}

// Modal & Form İşlemleri
function openModal(id) { document.getElementById(id).style.display = 'block'; }
function closeModal(id) { document.getElementById(id).style.display = 'none'; }

function openMovementModal(id, name) {
    document.getElementById('m_product_id').value = id;
    document.getElementById('m_product_name_label').innerText = name;
    openModal('movementModal');
}

async function loadCategories() {
    const res = await fetch('api.php?action=get_categories');
    const data = await res.json();
    document.getElementById('p_category').innerHTML = data.map(c => `<option value="${c.id}">${c.name}</option>`).join('');
}

async function loadSuppliers() {
    const res = await fetch('api.php?action=get_suppliers');
    const data = await res.json();
    document.getElementById('p_supplier').innerHTML = data.map(s => `<option value="${s.id}">${s.company_name}</option>`).join('');
}

// Form Kayıtları
document.getElementById('productForm').onsubmit = async (e) => {
    e.preventDefault();
    const data = {
        name: document.getElementById('p_name').value,
        sku: document.getElementById('p_sku').value,
        category_id: document.getElementById('p_category').value,
        supplier_id: document.getElementById('p_supplier').value,
        stock_quantity: document.getElementById('p_stock').value,
        critical_level: document.getElementById('p_critical').value,
        unit: 'Adet'
    };
    await fetch('api.php?action=add_product', { method: 'POST', body: JSON.stringify(data) });
    closeModal('productModal');
    loadProducts(currentFilter);
    loadSummary();
};

document.getElementById('supplierForm').onsubmit = async (e) => {
    e.preventDefault();
    const data = {
        company_name: document.getElementById('s_name').value,
        contact_person: document.getElementById('s_contact').value,
        phone: document.getElementById('s_phone').value,
        email: document.getElementById('s_email').value
    };
    await fetch('api.php?action=add_supplier', { method: 'POST', body: JSON.stringify(data) });
    closeModal('supplierModal');
    loadSuppliersPage();
};

document.getElementById('movementForm').onsubmit = async (e) => {
    e.preventDefault();
    const data = {
        product_id: document.getElementById('m_product_id').value,
        type: document.getElementById('m_type').value,
        quantity: document.getElementById('m_quantity').value,
        description: document.getElementById('m_description').value
    };
    await fetch('api.php?action=update_stock', { method: 'POST', body: JSON.stringify(data) });
    closeModal('movementModal');
    loadProducts(currentFilter);
    loadSummary();
};
