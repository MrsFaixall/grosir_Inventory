<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grosir Teh Tini - POS & Inventory</title>
    <!-- FontAwesome for Premium Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- 1. AUTHENTICATION SECTION (LOGIN) -->
    <div id="auth-section" class="auth-wrapper" style="display: none;">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo"><i class="fa-solid fa-cart-shopping"></i> Grosir Teh Tini</div>
                <div class="auth-subtitle">POS & Inventory Management System</div>
            </div>
            <div id="login-error" class="badge badge-danger w-full mb-20" style="display: none; padding: 10px; justify-content: center;"></div>
            <form id="login-form">
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="text" id="username" class="form-input" placeholder="Masukkan username..." required autocomplete="username">
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" id="password" class="form-input" placeholder="Masukkan password..." required autocomplete="current-password">
                </div>
                <button type="submit" class="btn btn-primary w-full" style="margin-top: 10px;">
                    <i class="fa-solid fa-right-to-bracket" style="margin-right: 8px;"></i> Masuk ke Sistem
                </button>
            </form>
        </div>
    </div>

    <!-- 2. MAIN APPLICATION INTERFACE -->
    <div id="app-section" class="app-container" style="display: none;">
        
        <!-- SIDEBAR NAVIGATION -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-brand"><i class="fa-solid fa-store"></i> Grosir Teh Tini</div>
            </div>
            <nav class="sidebar-menu">
                <div class="menu-item active" onclick="switchSection('dashboard')">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Dashboard / Rekap</span>
                </div>

                <div class="menu-category">Menu Penjualan</div>
                <div class="menu-item" onclick="switchSection('pos')">
                    <i class="fa-solid fa-cash-register"></i>
                    <span>POS Kasir (Ctrl+P)</span>
                </div>
                <div class="menu-item" onclick="switchSection('reprint')">
                    <i class="fa-solid fa-receipt"></i>
                    <span>Reprint Struk</span>
                </div>
                <div class="menu-item" onclick="switchSection('sales-detail-report')">
                    <i class="fa-solid fa-list-check"></i>
                    <span>Lap Sales Detil per Tgl</span>
                </div>
                <div class="menu-item" onclick="switchSection('sales-total-report')">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Lap Sales Total per Tgl</span>
                </div>

                <div class="menu-category">Menu Proses</div>
                <div class="menu-item" onclick="switchSection('purchase-process')">
                    <i class="fa-solid fa-truck-ramp-box"></i>
                    <span>Proses Beli Barang</span>
                </div>
                <div class="menu-item" onclick="switchSection('purchase-report')">
                    <i class="fa-solid fa-clipboard-list"></i>
                    <span>Laporan Beli Barang</span>
                </div>
                <div class="menu-item" onclick="switchSection('return-process')">
                    <i class="fa-solid fa-arrow-rotate-left"></i>
                    <span>Proses Retur Barang</span>
                </div>
                <div class="menu-item" onclick="switchSection('return-report')">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Laporan Retur Barang</span>
                </div>

                <div class="menu-category">Menu Master Data</div>
                <div class="menu-item" onclick="switchSection('master-products')">
                    <i class="fa-solid fa-box"></i>
                    <span>Data Stock & Barang</span>
                </div>
                <div class="menu-item" onclick="switchSection('master-suppliers')">
                    <i class="fa-solid fa-truck-field"></i>
                    <span>Data Supplier</span>
                </div>
                <div class="menu-item" onclick="switchSection('master-users')">
                    <i class="fa-solid fa-users"></i>
                    <span>Data User</span>
                </div>

                <div class="menu-category">Menu Setting</div>
                <div class="menu-item" onclick="switchSection('settings')">
                    <i class="fa-solid fa-gears"></i>
                    <span>Setting Profile Toko</span>
                </div>
                <div class="menu-item" onclick="backupDatabase()">
                    <i class="fa-solid fa-database"></i>
                    <span>Backup Database</span>
                </div>
            </nav>
            <div class="sidebar-footer">
                <div class="user-info">
                    <span id="user-display-name" class="user-name">User</span>
                    <span id="user-display-role" class="user-role">Role</span>
                </div>
                <button class="logout-btn" onclick="logout()" title="Keluar"><i class="fa-solid fa-power-off"></i></button>
            </div>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <main class="main-content">
            <header class="top-header">
                <h1 id="page-current-title" class="page-title">Dashboard</h1>
                <div class="date-indicator"><i class="fa-regular fa-calendar-days"></i> <span id="current-date-text">Selasa, 4 Agustus 2026</span></div>
            </header>

            <!-- ================= SECTION: DASHBOARD ================= -->
            <section id="section-dashboard" class="page-section active">
                <div class="grid-container">
                    <div class="recap-card sales">
                        <span class="recap-title">Penjualan Hari Ini</span>
                        <span id="dash-sales-value" class="recap-value">Rp 0</span>
                        <span id="dash-sales-count" class="recap-desc">0 Transaksi</span>
                    </div>
                    <div class="recap-card purchases">
                        <span class="recap-title">Pembelian Hari Ini</span>
                        <span id="dash-purchases-value" class="recap-value">Rp 0</span>
                        <span id="dash-purchases-count" class="recap-desc">0 Transaksi</span>
                    </div>
                    <div class="recap-card returns">
                        <span class="recap-title">Retur Hari Ini</span>
                        <span id="dash-returns-value" class="recap-value">Rp 0</span>
                        <span id="dash-returns-count" class="recap-desc">0 Transaksi</span>
                    </div>
                    <div class="recap-card profit">
                        <span class="recap-title">Estimasi Laba Kotor</span>
                        <span id="dash-profit-value" class="recap-value">Rp 0</span>
                        <span class="recap-desc">Berdasarkan HPP Penjualan</span>
                    </div>
                </div>

                <div class="table-card">
                    <div class="table-header-bar">
                        <div class="table-title"><i class="fa-solid fa-triangle-exclamation" style="color: var(--warning);"></i> Peringatan Stok Rendah (&lt; 15 unit)</div>
                    </div>
                    <div class="table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Kode Barang</th>
                                    <th>Barcode</th>
                                    <th>Nama Barang</th>
                                    <th>Harga Jual</th>
                                    <th>Stok Sekarang</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="dashboard-low-stock-list">
                                <tr>
                                    <td colspan="6" style="text-align: center; color: var(--text-muted);">Memuat data stok...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- ================= SECTION: POS KASIR ================= -->
            <section id="section-pos" class="page-section">
                <div class="pos-layout">
                    <!-- Products Area -->
                    <div class="pos-products">
                        <div class="pos-search-box">
                            <input type="text" id="pos-search-input" class="form-input" placeholder="Cari Barang dengan nama, kode, atau scan barcode..." oninput="filterPOSProducts()">
                        </div>
                        <div id="pos-product-grid" class="product-grid">
                            <!-- Dynamically Loaded Products -->
                        </div>
                    </div>

                    <!-- Cart Area -->
                    <div class="pos-cart">
                        <div class="pos-header">
                            <span style="font-weight: 600;"><i class="fa-solid fa-basket-shopping"></i> Keranjang Belanja</span>
                            <span class="badge badge-info" id="cart-item-count">0 Barang</span>
                        </div>
                        <div id="cart-items-list" class="cart-items">
                            <!-- Items in Cart -->
                            <div style="text-align: center; color: var(--text-muted); margin-top: 100px;">
                                <i class="fa-solid fa-cart-flatbed-suitcase" style="font-size: 40px; margin-bottom: 10px;"></i>
                                <p>Keranjang kosong. Pilih barang di sebelah kiri.</p>
                            </div>
                        </div>
                        <div class="cart-summary">
                            <div class="summary-row">
                                <span>Subtotal</span>
                                <span id="cart-subtotal">Rp 0</span>
                            </div>
                            <div class="summary-row total">
                                <span>TOTAL AKHIR</span>
                                <span id="cart-total-price">Rp 0</span>
                            </div>
                            <button class="btn btn-accent w-full" onclick="openCheckoutModal()">
                                <i class="fa-solid fa-money-bill-wave" style="margin-right: 8px;"></i> Bayar Sekarang (F8)
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ================= SECTION: REPRINT STRUK ================= -->
            <section id="section-reprint" class="page-section">
                <div class="table-card">
                    <div class="table-header-bar">
                        <div class="table-title">Daftar Transaksi Penjualan</div>
                        <div>
                            <input type="date" id="reprint-date-filter" class="form-input" style="width: 200px;" onchange="loadReprintSales()">
                        </div>
                    </div>
                    <div class="table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Nomor Invoice</th>
                                    <th>Waktu Transaksi</th>
                                    <th>Total Belanja</th>
                                    <th>Jumlah Bayar</th>
                                    <th>Kembalian</th>
                                    <th>Kasir</th>
                                    <th style="text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="reprint-sales-list">
                                <!-- Loaded dynamically -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- ================= SECTION: SALES DETAIL REPORT ================= -->
            <section id="section-sales-detail-report" class="page-section">
                <div class="table-card">
                    <div class="table-header-bar">
                        <div class="table-title">Laporan Penjualan Detail</div>
                        <div class="flex gap-10 align-center">
                            <input type="date" id="report-detail-start" class="form-input">
                            <span>s/d</span>
                            <input type="date" id="report-detail-end" class="form-input">
                            <button class="btn btn-primary" onclick="loadSalesDetailReport()">Filter</button>
                        </div>
                    </div>
                    <div class="table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Tanggal/Waktu</th>
                                    <th>Invoice</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th class="text-right">Qty</th>
                                    <th class="text-right">HPP</th>
                                    <th class="text-right">Harga Jual</th>
                                    <th class="text-right">Subtotal</th>
                                    <th class="text-right">Laba Kotor</th>
                                    <th>Kasir</th>
                                </tr>
                            </thead>
                            <tbody id="report-detail-list">
                                <tr><td colspan="10" style="text-align: center; color: var(--text-muted);">Pilih rentang tanggal dan klik Filter.</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="cart-summary" style="background: rgba(19, 26, 38, 0.4);">
                        <div class="grid-container" style="margin-bottom: 0;">
                            <div class="recap-card sales" style="padding: 15px;">
                                <span class="recap-title">Total Kuantitas</span>
                                <span id="rep-detail-total-qty" class="recap-value" style="font-size: 18px;">0</span>
                            </div>
                            <div class="recap-card profit" style="padding: 15px;">
                                <span class="recap-title">Total Penjualan</span>
                                <span id="rep-detail-total-sales" class="recap-value" style="font-size: 18px;">Rp 0</span>
                            </div>
                            <div class="recap-card" style="padding: 15px; background: rgba(16,185,129,0.1);">
                                <span class="recap-title">Total Profit Kotor</span>
                                <span id="rep-detail-total-profit" class="recap-value" style="font-size: 18px; color: var(--accent);">Rp 0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ================= SECTION: SALES TOTAL REPORT ================= -->
            <section id="section-sales-total-report" class="page-section">
                <div class="table-card">
                    <div class="table-header-bar">
                        <div class="table-title">Laporan Penjualan Harian (Total)</div>
                        <div class="flex gap-10 align-center">
                            <input type="date" id="report-total-start" class="form-input">
                            <span>s/d</span>
                            <input type="date" id="report-total-end" class="form-input">
                            <button class="btn btn-primary" onclick="loadSalesTotalReport()">Filter</button>
                        </div>
                    </div>
                    <div class="table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th class="text-right">Jumlah Transaksi</th>
                                    <th class="text-right">Total Nilai Penjualan</th>
                                </tr>
                            </thead>
                            <tbody id="report-total-list">
                                <tr><td colspan="3" style="text-align: center; color: var(--text-muted);">Pilih rentang tanggal dan klik Filter.</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- ================= SECTION: PROSES BELI BARANG ================= -->
            <section id="section-purchase-process" class="page-section">
                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px;">
                    <div class="table-card" style="padding: 20px;">
                        <h3 class="mb-20" style="font-weight: 600;">Data Transaksi Pembelian</h3>
                        <div class="form-group">
                            <label class="form-label">Nomor Invoice Supplier</label>
                            <input type="text" id="purchase-invoice-num" class="form-input" placeholder="Contoh: INV-SUP-987">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Pilih Supplier</label>
                            <select id="purchase-supplier-select" class="form-input">
                                <!-- Loaded dynamically -->
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Cari Barang</label>
                            <select id="purchase-product-select" class="form-input" onchange="addPurchaseItem()">
                                <option value="">-- Pilih Barang untuk ditambahkan --</option>
                            </select>
                        </div>
                    </div>

                    <div class="table-card">
                        <div class="table-header-bar">
                            <div class="table-title">Daftar Barang Pembelian</div>
                        </div>
                        <div class="table-wrapper">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Nama Barang</th>
                                        <th style="width: 120px;">Qty</th>
                                        <th style="width: 160px;">HPP Beli (Rp)</th>
                                        <th class="text-right">Subtotal</th>
                                        <th style="text-align: center; width: 60px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="purchase-items-table">
                                    <tr>
                                        <td colspan="5" style="text-align: center; color: var(--text-muted);">Belum ada barang dipilih.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="cart-summary">
                            <div class="summary-row total">
                                <span>TOTAL BELI</span>
                                <span id="purchase-total-price">Rp 0</span>
                            </div>
                            <button class="btn btn-accent" onclick="submitPurchase()">Simpan Pembelian</button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ================= SECTION: LAPORAN BELI BARANG ================= -->
            <section id="section-purchase-report" class="page-section">
                <div class="table-card">
                    <div class="table-header-bar">
                        <div class="table-title">Laporan Barang Masuk (Pembelian)</div>
                        <div class="flex gap-10 align-center">
                            <input type="date" id="purchase-report-start" class="form-input">
                            <span>s/d</span>
                            <input type="date" id="purchase-report-end" class="form-input">
                            <button class="btn btn-primary" onclick="loadPurchaseReport()">Filter</button>
                        </div>
                    </div>
                    <div class="table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Waktu Rekam</th>
                                    <th>No Invoice</th>
                                    <th>Supplier</th>
                                    <th class="text-right">Total Transaksi</th>
                                    <th>Perekam</th>
                                    <th style="text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="purchase-report-list">
                                <!-- Dynamic rows -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- ================= SECTION: PROSES RETUR BARANG ================= -->
            <section id="section-return-process" class="page-section">
                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px;">
                    <div class="table-card" style="padding: 20px;">
                        <h3 class="mb-20" style="font-weight: 600;">Jenis Retur</h3>
                        <div class="form-group">
                            <label class="form-label">Tipe Retur</label>
                            <select id="return-type-select" class="form-input" onchange="toggleReturnType()">
                                <option value="to_supplier">Retur ke Supplier (Stok Berkurang)</option>
                                <option value="from_customer">Retur dari Pelanggan (Stok Bertambah)</option>
                            </select>
                        </div>
                        <div class="form-group" id="return-supplier-group">
                            <label class="form-label">Supplier Penerima</label>
                            <select id="return-supplier-select" class="form-input">
                                <!-- Loaded dynamically -->
                            </select>
                        </div>
                        <div class="form-group" id="return-sale-group" style="display: none;">
                            <label class="form-label">Invoice Penjualan Terkait</label>
                            <input type="text" id="return-sale-invoice" class="form-input" placeholder="Contoh: INV-20260804-0001">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Pilih Barang</label>
                            <select id="return-product-select" class="form-input" onchange="addReturnItem()">
                                <option value="">-- Pilih Barang --</option>
                            </select>
                        </div>
                    </div>

                    <div class="table-card">
                        <div class="table-header-bar">
                            <div class="table-title">Daftar Barang Retur</div>
                        </div>
                        <div class="table-wrapper">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Nama Barang</th>
                                        <th style="width: 120px;">Qty</th>
                                        <th style="width: 160px;">Nilai Barang (Rp)</th>
                                        <th class="text-right">Subtotal</th>
                                        <th style="text-align: center; width: 60px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="return-items-table">
                                    <tr>
                                        <td colspan="5" style="text-align: center; color: var(--text-muted);">Belum ada barang dipilih.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="cart-summary">
                            <div class="summary-row total">
                                <span>TOTAL RETUR</span>
                                <span id="return-total-price">Rp 0</span>
                            </div>
                            <button class="btn btn-accent" onclick="submitReturn()">Simpan Retur</button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ================= SECTION: LAPORAN RETUR BARANG ================= -->
            <section id="section-return-report" class="page-section">
                <div class="table-card">
                    <div class="table-header-bar">
                        <div class="table-title">Laporan Barang Retur</div>
                        <div class="flex gap-10 align-center">
                            <input type="date" id="return-report-start" class="form-input">
                            <span>s/d</span>
                            <input type="date" id="return-report-end" class="form-input">
                            <button class="btn btn-primary" onclick="loadReturnReport()">Filter</button>
                        </div>
                    </div>
                    <div class="table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Waktu Rekam</th>
                                    <th>No Retur</th>
                                    <th>Tipe</th>
                                    <th>Terkait</th>
                                    <th class="text-right">Total Nilai Retur</th>
                                    <th>Petugas</th>
                                    <th style="text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="return-report-list">
                                <!-- Dynamic rows -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- ================= SECTION: MASTER PRODUCTS & STOCKS ================= -->
            <section id="section-master-products" class="page-section">
                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px;">
                    <!-- Form Card -->
                    <div class="table-card" style="padding: 20px;">
                        <h3 id="product-form-title" class="mb-20" style="font-weight: 600;">Tambah Produk Baru</h3>
                        <form id="product-crud-form">
                            <input type="hidden" id="crud-product-id">
                            <div class="form-group">
                                <label class="form-label">Kode Produk (Max 8 karakter)</label>
                                <input type="text" id="crud-product-code" class="form-input" placeholder="PRD00001" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Barcode Barang</label>
                                <input type="text" id="crud-product-barcode" class="form-input" placeholder="899..." required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Nama Barang</label>
                                <input type="text" id="crud-product-name" class="form-input" placeholder="Biskuit Roma..." required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Supplier Utama</label>
                                <select id="crud-product-supplier" class="form-input">
                                    <!-- Options populated dynamically -->
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Harga Pokok (HPP)</label>
                                <input type="number" id="crud-product-hpp" class="form-input" placeholder="3000" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Harga Jual Ritel</label>
                                <input type="number" id="crud-product-price" class="form-input" placeholder="4000" required>
                            </div>
                            <div class="form-group" id="stock-input-container">
                                <label class="form-label">Stok Awal</label>
                                <input type="number" id="crud-product-stock" class="form-input" placeholder="100" value="0">
                            </div>
                            <div class="flex gap-10">
                                <button type="submit" class="btn btn-accent">Simpan</button>
                                <button type="button" class="btn btn-danger" onclick="resetProductForm()">Batal</button>
                            </div>
                        </form>
                    </div>

                    <!-- Table Card -->
                    <div class="table-card">
                        <div class="table-header-bar">
                            <div class="table-title">Daftar Barang (Master File)</div>
                            <div>
                                <input type="text" id="master-product-search" class="form-input" placeholder="Cari barang..." oninput="loadMasterProducts()">
                            </div>
                        </div>
                        <div class="table-wrapper">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Barcode</th>
                                        <th>Nama Barang</th>
                                        <th>HPP</th>
                                        <th>Harga Jual</th>
                                        <th>Stok</th>
                                        <th style="text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="master-products-list">
                                    <!-- Dynamic rows -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ================= SECTION: MASTER SUPPLIERS ================= -->
            <section id="section-master-suppliers" class="page-section">
                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px;">
                    <!-- Form Card -->
                    <div class="table-card" style="padding: 20px;">
                        <h3 id="supplier-form-title" class="mb-20" style="font-weight: 600;">Tambah Supplier</h3>
                        <form id="supplier-crud-form">
                            <input type="hidden" id="crud-supplier-id">
                            <div class="form-group">
                                <label class="form-label">Kode Supplier (5 Karakter)</label>
                                <input type="text" id="crud-supplier-code" class="form-input" placeholder="SUP01" maxlength="5" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Nama Supplier</label>
                                <input type="text" id="crud-supplier-name" class="form-input" placeholder="PT Indofood..." required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Nomor Telepon</label>
                                <input type="text" id="crud-supplier-phone" class="form-input" placeholder="021-...">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Alamat Lengkap</label>
                                <textarea id="crud-supplier-address" class="form-input" rows="3" placeholder="Jl. Raya Barat..."></textarea>
                            </div>
                            <div class="flex gap-10">
                                <button type="submit" class="btn btn-accent">Simpan</button>
                                <button type="button" class="btn btn-danger" onclick="resetSupplierForm()">Batal</button>
                            </div>
                        </form>
                    </div>

                    <!-- Table Card -->
                    <div class="table-card">
                        <div class="table-header-bar">
                            <div class="table-title">Daftar Rekanan Supplier</div>
                        </div>
                        <div class="table-wrapper">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama Supplier</th>
                                        <th>Telepon</th>
                                        <th>Alamat</th>
                                        <th style="text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="master-suppliers-list">
                                    <!-- Dynamic rows -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ================= SECTION: MASTER USERS ================= -->
            <section id="section-master-users" class="page-section">
                <div class="table-card" style="max-width: 800px; margin: 0 auto;">
                    <div class="table-header-bar">
                        <div class="table-title">Daftar Pengguna Aplikasi</div>
                    </div>
                    <div class="table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Nama Lengkap</th>
                                    <th>Username Login</th>
                                    <th>Email</th>
                                    <th>Peran (Role)</th>
                                </tr>
                            </thead>
                            <tbody id="master-users-list">
                                <!-- Filled by JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- ================= SECTION: SETTINGS ================= -->
            <section id="section-settings" class="page-section">
                <div class="table-card" style="max-width: 600px; margin: 0 auto; padding: 30px;">
                    <h3 class="mb-20" style="font-weight: 600;"><i class="fa-solid fa-store"></i> Atur Profil Struk & Toko</h3>
                    <div id="settings-success" class="badge badge-success w-full mb-20" style="display: none; padding: 10px; justify-content: center;"></div>
                    <form id="settings-form">
                        <div class="form-group">
                            <label class="form-label">Nama Toko</label>
                            <input type="text" id="settings-name" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Alamat Toko</label>
                            <textarea id="settings-address" class="form-input" rows="2" required></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nomor Telepon Toko</label>
                            <input type="text" id="settings-phone" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Header Struk Belanja</label>
                            <textarea id="settings-header" class="form-input" rows="3" placeholder="Informasi di bagian paling atas struk..."></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Footer Struk Belanja</label>
                            <textarea id="settings-footer" class="form-input" rows="3" placeholder="Informasi di bagian paling bawah struk..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-accent w-full">Simpan Konfigurasi</button>
                    </form>
                </div>
            </section>

        </main>
    </div>

    <!-- ================= CHECKOUT MODAL (POS) ================= -->
    <div id="checkout-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Selesaikan Pembayaran</h3>
                <span class="close-btn" onclick="closeCheckoutModal()">&times;</span>
            </div>
            <div class="form-group">
                <label class="form-label">Total Belanja</label>
                <div id="checkout-total-price-text" style="font-size: 24px; font-weight: 700; color: var(--accent);">Rp 0</div>
            </div>
            <div class="form-group">
                <label class="form-label">Jumlah Uang Pembayaran (Rp)</label>
                <input type="number" id="checkout-pay-input" class="form-input" style="font-size: 18px; font-weight: 700;" placeholder="Contoh: 50000" oninput="calculateCheckoutChange()" onkeydown="handleCheckoutKeydown(event)">
            </div>
            <div class="form-group">
                <label class="form-label">Uang Kembalian</label>
                <div id="checkout-change-text" style="font-size: 24px; font-weight: 700; color: var(--warning);">Rp 0</div>
            </div>
            <button class="btn btn-accent w-full" id="checkout-submit-btn" onclick="executeCheckout()">
                <i class="fa-solid fa-print"></i> Cetak Struk & Simpan (Enter)
            </button>
        </div>
    </div>

    <!-- ================= TRANSACTION DETAIL / REPRINT POPUP ================= -->
    <div id="reprint-modal" class="modal">
        <div class="modal-content" style="max-width: 400px; max-height: 90vh; overflow-y: auto;">
            <div class="modal-header" style="border-bottom: 1px solid var(--glass-border); padding-bottom: 10px;">
                <h3 class="modal-title">Struk Transaksi</h3>
                <span class="close-btn" onclick="closeReprintModal()">&times;</span>
            </div>
            <div id="receipt-print-area">
                <!-- Struk Paper -->
            </div>
            <div style="margin-top: 20px;" class="flex gap-10">
                <button class="btn btn-primary w-full" onclick="printReceiptContent()"><i class="fa-solid fa-print"></i> Cetak Struk (Physical)</button>
                <button class="btn btn-danger" onclick="closeReprintModal()">Tutup</button>
            </div>
        </div>
    </div>

    <!-- ================= DETAIL VIEW POPUP (BELI / RETUR) ================= -->
    <div id="process-detail-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="process-detail-title">Detail Transaksi</h3>
                <span class="close-btn" onclick="closeProcessDetailModal()">&times;</span>
            </div>
            <div style="font-size: 13px; color: var(--text-secondary); margin-bottom: 15px;" id="process-detail-meta">
                <!-- Meta data -->
            </div>
            <div class="table-wrapper mb-20">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th class="text-right">Qty</th>
                            <th class="text-right" id="process-detail-th-price">Harga</th>
                            <th class="text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody id="process-detail-items">
                        <!-- Filled by JS -->
                    </tbody>
                </table>
            </div>
            <button class="btn btn-danger w-full" onclick="closeProcessDetailModal()">Tutup</button>
        </div>
    </div>

    <!-- JAVASCRIPT STATE ENGINE -->
    <script>
        // Global State variables
        let currentUser = null;
        let masterProducts = [];
        let masterSuppliers = [];
        let posCart = [];
        let purchaseCart = [];
        let returnCart = [];

        // App initialization
        window.addEventListener('DOMContentLoaded', () => {
            // Check auth state
            const savedUser = localStorage.getItem('pos_user');
            if (savedUser) {
                currentUser = JSON.parse(savedUser);
                setupDashboard();
            } else {
                showLogin();
            }

            // Keyboard shortcut for POS (Ctrl + P / F8 for payment)
            window.addEventListener('keydown', (e) => {
                if (e.ctrlKey && e.key.toLowerCase() === 'p') {
                    e.preventDefault();
                    switchSection('pos');
                }
                if (e.key === 'F8') {
                    const posSection = document.getElementById('section-pos');
                    if (posSection && posSection.classList.contains('active')) {
                        e.preventDefault();
                        openCheckoutModal();
                    }
                }
            });
        });

        // ---------------- AUTH OPERATIONS ----------------
        function showLogin() {
            document.getElementById('auth-section').style.display = 'flex';
            document.getElementById('app-section').style.display = 'none';
        }

        function setupDashboard() {
            document.getElementById('auth-section').style.display = 'none';
            document.getElementById('app-section').style.display = 'flex';
            
            // Set User name display
            document.getElementById('user-display-name').innerText = currentUser.name;
            document.getElementById('user-display-role').innerText = currentUser.role.toUpperCase();
            
            // Load dashboard data
            loadDailyStats();
            loadLowStockProducts();

            // Set current date
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            const today = new Date();
            document.getElementById('current-date-text').innerText = `${days[today.getDay()]}, ${today.getDate()} ${months[today.getMonth()]} ${today.getFullYear()}`;
        }

        // Login Submit
        document.getElementById('login-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const usernameInput = document.getElementById('username').value;
            const passwordInput = document.getElementById('password').value;
            const errorDiv = document.getElementById('login-error');
            errorDiv.style.display = 'none';

            try {
                const response = await fetch('/api/auth/login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ username: usernameInput, password: passwordInput })
                });
                const result = await response.json();
                
                if (result.success) {
                    localStorage.setItem('pos_user', JSON.stringify(result.user));
                    currentUser = result.user;
                    setupDashboard();
                } else {
                    errorDiv.innerText = result.message;
                    errorDiv.style.display = 'flex';
                }
            } catch (err) {
                errorDiv.innerText = 'Koneksi ke backend Laravel gagal.';
                errorDiv.style.display = 'flex';
            }
        });

        function logout() {
            localStorage.removeItem('pos_user');
            currentUser = null;
            showLogin();
        }

        // ---------------- PAGE SWITCHER ----------------
        function switchSection(sectionId) {
            // Deactivate all sections & sidebar active states
            document.querySelectorAll('.page-section').forEach(sec => sec.classList.remove('active'));
            document.querySelectorAll('.menu-item').forEach(item => item.classList.remove('active'));

            // Activate chosen section
            const targetSection = document.getElementById(`section-${sectionId}`);
            if (targetSection) {
                targetSection.classList.add('active');
            }

            // Set title
            let pageTitle = 'Dashboard';
            switch (sectionId) {
                case 'dashboard': pageTitle = 'Dashboard / Rekap'; break;
                case 'pos': pageTitle = 'POS Kasir'; break;
                case 'reprint': pageTitle = 'Reprint Struk'; break;
                case 'sales-detail-report': pageTitle = 'Laporan Sales Detil per Tanggal'; break;
                case 'sales-total-report': pageTitle = 'Laporan Sales Total per Tanggal'; break;
                case 'purchase-process': pageTitle = 'Proses Beli Barang'; break;
                case 'purchase-report': pageTitle = 'Laporan Beli Barang'; break;
                case 'return-process': pageTitle = 'Proses Retur Barang'; break;
                case 'return-report': pageTitle = 'Laporan Retur Barang'; break;
                case 'master-products': pageTitle = 'Data Barang & Stok'; break;
                case 'master-suppliers': pageTitle = 'Data Rekanan Supplier'; break;
                case 'master-users': pageTitle = 'Data Pengguna'; break;
                case 'settings': pageTitle = 'Setting Profile Toko'; break;
            }
            document.getElementById('page-current-title').innerText = pageTitle;

            // Highlight sidebar item
            event.currentTarget.classList.add('active');

            // Hook data loading depending on section
            if (sectionId === 'dashboard') {
                loadDailyStats();
                loadLowStockProducts();
            } else if (sectionId === 'pos') {
                loadPOSProducts();
            } else if (sectionId === 'reprint') {
                document.getElementById('reprint-date-filter').value = new Date().toISOString().substring(0, 10);
                loadReprintSales();
            } else if (sectionId === 'sales-detail-report') {
                document.getElementById('report-detail-start').value = new Date().toISOString().substring(0, 10);
                document.getElementById('report-detail-end').value = new Date().toISOString().substring(0, 10);
            } else if (sectionId === 'sales-total-report') {
                const today = new Date();
                const pastMonth = new Date();
                pastMonth.setDate(today.getDate() - 30);
                document.getElementById('report-total-start').value = pastMonth.toISOString().substring(0, 10);
                document.getElementById('report-total-end').value = today.toISOString().substring(0, 10);
            } else if (sectionId === 'purchase-process') {
                loadPurchaseSetup();
            } else if (sectionId === 'purchase-report') {
                const today = new Date();
                document.getElementById('purchase-report-start').value = today.toISOString().substring(0, 10);
                document.getElementById('purchase-report-end').value = today.toISOString().substring(0, 10);
                loadPurchaseReport();
            } else if (sectionId === 'return-process') {
                loadReturnSetup();
            } else if (sectionId === 'return-report') {
                const today = new Date();
                document.getElementById('return-report-start').value = today.toISOString().substring(0, 10);
                document.getElementById('return-report-end').value = today.toISOString().substring(0, 10);
                loadReturnReport();
            } else if (sectionId === 'master-products') {
                loadMasterProducts();
                loadSuppliersDropdown('crud-product-supplier');
            } else if (sectionId === 'master-suppliers') {
                loadMasterSuppliers();
            } else if (sectionId === 'master-users') {
                loadMasterUsers();
            } else if (sectionId === 'settings') {
                loadShopSettings();
            }
        }

        // ---------------- HELPER UTILITIES ----------------
        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(number);
        }

        async function loadSuppliersDropdown(elementId) {
            try {
                const res = await fetch('/api/suppliers');
                const data = await res.json();
                const selectEl = document.getElementById(elementId);
                selectEl.innerHTML = '<option value="">-- Pilih Supplier --</option>';
                data.forEach(sup => {
                    selectEl.innerHTML += `<option value="${sup.id}">${sup.code} - ${sup.name}</option>`;
                });
            } catch (e) { console.error('Failed to load suppliers drop.', e); }
        }

        // ---------------- DASHBOARD OPERATIONS ----------------
        async function loadDailyStats() {
            try {
                const res = await fetch('/api/reports/daily-recap');
                const result = await res.json();
                if (result.success) {
                    const data = result.data;
                    document.getElementById('dash-sales-value').innerText = formatRupiah(data.total_sales);
                    document.getElementById('dash-sales-count').innerText = `${data.sales_count} Transaksi`;
                    document.getElementById('dash-purchases-value').innerText = formatRupiah(data.total_purchases);
                    document.getElementById('dash-purchases-count').innerText = `${data.purchases_count} Transaksi`;
                    document.getElementById('dash-returns-value').innerText = formatRupiah(data.returns_to_supplier + data.returns_from_customer);
                    document.getElementById('dash-returns-count').innerText = `${data.returns_count} Transaksi`;
                    document.getElementById('dash-profit-value').innerText = formatRupiah(data.gross_profit);
                }
            } catch(e) { console.error(e); }
        }

        async function loadLowStockProducts() {
            try {
                const res = await fetch('/api/products');
                const products = await res.json();
                const tbody = document.getElementById('dashboard-low-stock-list');
                tbody.innerHTML = '';
                
                const lowStock = products.filter(p => p.stock < 15);
                if (lowStock.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; color: var(--accent);">Semua stok barang aman (&ge; 15 unit).</td></tr>';
                    return;
                }

                lowStock.forEach(p => {
                    const statusClass = p.stock === 0 ? 'badge-danger' : 'badge-warning';
                    const statusText = p.stock === 0 ? 'Habis' : 'Menipis';
                    tbody.innerHTML += `
                        <tr>
                            <td><code>${p.code}</code></td>
                            <td>${p.barcode}</td>
                            <td>${p.name}</td>
                            <td>${formatRupiah(p.price)}</td>
                            <td style="font-weight: 700; color: ${p.stock === 0 ? 'var(--danger)' : 'var(--warning)'};">${p.stock}</td>
                            <td><span class="badge ${statusClass}">${statusText}</span></td>
                        </tr>
                    `;
                });
            } catch(e) { console.error(e); }
        }

        // ---------------- POS OPERATIONS ----------------
        async function loadPOSProducts() {
            try {
                const res = await fetch('/api/products');
                masterProducts = await res.json();
                filterPOSProducts();
            } catch (e) { console.error(e); }
        }

        function filterPOSProducts() {
            const searchVal = document.getElementById('pos-search-input').value.toLowerCase();
            const grid = document.getElementById('pos-product-grid');
            grid.innerHTML = '';

            const filtered = masterProducts.filter(p => {
                return p.name.toLowerCase().includes(searchVal) ||
                       p.code.toLowerCase().includes(searchVal) ||
                       p.barcode.toLowerCase().includes(searchVal);
            });

            if (filtered.length === 0) {
                grid.innerHTML = '<div style="grid-column: 1/-1; text-align: center; color: var(--text-muted); padding: 40px;">Barang tidak ditemukan.</div>';
                return;
            }

            filtered.forEach(p => {
                const stockColor = p.stock < 15 ? 'color: var(--warning); font-weight:700;' : '';
                grid.innerHTML += `
                    <div class="product-item" onclick="addToCart(${p.id})">
                        <div>
                            <div class="product-name">${p.name}</div>
                            <div class="product-barcode"><code>${p.code}</code> | ${p.barcode}</div>
                        </div>
                        <div class="product-footer">
                            <div class="product-price">${formatRupiah(p.price)}</div>
                            <div class="product-stock" style="${stockColor}">Stok: ${p.stock}</div>
                        </div>
                    </div>
                `;
            });
        }

        function addToCart(productId) {
            const product = masterProducts.find(p => p.id === productId);
            if (!product) return;

            if (product.stock <= 0) {
                alert(`Stok produk '${product.name}' habis!`);
                return;
            }

            const existing = posCart.find(item => item.product_id === productId);
            if (existing) {
                if (existing.quantity >= product.stock) {
                    alert(`Tidak dapat menambah kuantitas. Stok tersedia hanya ${product.stock} unit.`);
                    return;
                }
                existing.quantity += 1;
                existing.subtotal = existing.quantity * existing.price;
            } else {
                posCart.push({
                    product_id: product.id,
                    name: product.name,
                    price: product.price,
                    quantity: 1,
                    subtotal: product.price
                });
            }

            renderCart();
        }

        function updateCartQty(index, change) {
            const item = posCart[index];
            const product = masterProducts.find(p => p.id === item.product_id);
            const targetQty = item.quantity + change;

            if (targetQty <= 0) {
                posCart.splice(index, 1);
            } else {
                if (product && targetQty > product.stock) {
                    alert(`Stok hanya tersedia ${product.stock} unit.`);
                    return;
                }
                item.quantity = targetQty;
                item.subtotal = item.quantity * item.price;
            }

            renderCart();
        }

        function removeFromCart(index) {
            posCart.splice(index, 1);
            renderCart();
        }

        function renderCart() {
            const list = document.getElementById('cart-items-list');
            list.innerHTML = '';

            let totalQty = 0;
            let totalPrice = 0;

            if (posCart.length === 0) {
                list.innerHTML = `
                    <div style="text-align: center; color: var(--text-muted); margin-top: 100px;">
                        <i class="fa-solid fa-cart-flatbed-suitcase" style="font-size: 40px; margin-bottom: 10px;"></i>
                        <p>Keranjang kosong. Pilih barang di sebelah kiri.</p>
                    </div>
                `;
                document.getElementById('cart-item-count').innerText = `0 Barang`;
                document.getElementById('cart-subtotal').innerText = 'Rp 0';
                document.getElementById('cart-total-price').innerText = 'Rp 0';
                return;
            }

            posCart.forEach((item, index) => {
                totalQty += item.quantity;
                totalPrice += item.subtotal;

                list.innerHTML += `
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <div class="cart-item-name">${item.name}</div>
                            <div class="cart-item-price">${formatRupiah(item.price)}</div>
                        </div>
                        <div class="cart-item-qty">
                            <button class="qty-btn" onclick="updateCartQty(${index}, -1)">-</button>
                            <span class="qty-val">${item.quantity}</span>
                            <button class="qty-btn" onclick="updateCartQty(${index}, 1)">+</button>
                        </div>
                        <div class="cart-item-subtotal">${formatRupiah(item.subtotal)}</div>
                        <button class="cart-item-remove" onclick="removeFromCart(${index})"><i class="fa-regular fa-trash-can"></i></button>
                    </div>
                `;
            });

            document.getElementById('cart-item-count').innerText = `${totalQty} Barang`;
            document.getElementById('cart-subtotal').innerText = formatRupiah(totalPrice);
            document.getElementById('cart-total-price').innerText = formatRupiah(totalPrice);
        }

        // Checkout Modal & Execution
        let currentCheckoutTotal = 0;

        function openCheckoutModal() {
            if (posCart.length === 0) {
                alert('Keranjang belanja masih kosong!');
                return;
            }

            currentCheckoutTotal = posCart.reduce((sum, item) => sum + item.subtotal, 0);
            document.getElementById('checkout-total-price-text').innerText = formatRupiah(currentCheckoutTotal);
            document.getElementById('checkout-pay-input').value = '';
            document.getElementById('checkout-change-text').innerText = 'Rp 0';
            document.getElementById('checkout-modal').style.display = 'flex';
            
            // Focus on payment field
            setTimeout(() => {
                document.getElementById('checkout-pay-input').focus();
            }, 100);
        }

        function closeCheckoutModal() {
            document.getElementById('checkout-modal').style.display = 'none';
        }

        function calculateCheckoutChange() {
            const payVal = parseFloat(document.getElementById('checkout-pay-input').value) || 0;
            const change = payVal - currentCheckoutTotal;
            document.getElementById('checkout-change-text').innerText = change >= 0 ? formatRupiah(change) : 'Uang Kurang!';
        }

        function handleCheckoutKeydown(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                executeCheckout();
            }
        }

        async function executeCheckout() {
            const paymentAmount = parseFloat(document.getElementById('checkout-pay-input').value) || 0;
            if (paymentAmount < currentCheckoutTotal) {
                alert('Jumlah uang pembayaran tidak mencukupi!');
                return;
            }

            const payload = {
                cashier_id: currentUser.id,
                payment_amount: paymentAmount,
                items: posCart.map(item => ({
                    product_id: item.product_id,
                    quantity: item.quantity
                }))
            };

            const submitBtn = document.getElementById('checkout-submit-btn');
            submitBtn.disabled = true;
            submitBtn.innerText = 'Menyimpan...';

            try {
                const res = await fetch('/api/sales', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const result = await res.json();

                if (result.success) {
                    closeCheckoutModal();
                    // Clear cart
                    posCart = [];
                    renderCart();
                    // Show Reprint Receipt popup directly
                    showInvoiceReceipt(result.sale.invoice_number);
                } else {
                    alert(result.message);
                }
            } catch (err) {
                alert('Koneksi backend gagal. Transaksi tidak dapat disimpan.');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerText = 'Cetak Struk & Simpan (Enter)';
            }
        }

        // ---------------- REPRINT STRUK & DETAILS ----------------
        async function loadReprintSales() {
            const dateVal = document.getElementById('reprint-date-filter').value;
            if (!dateVal) return;

            try {
                const res = await fetch(`/api/sales?date=${dateVal}`);
                const data = await res.json();
                const tbody = document.getElementById('reprint-sales-list');
                tbody.innerHTML = '';

                if (data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="7" style="text-align: center; color: var(--text-muted);">Tidak ada transaksi pada tanggal ini.</td></tr>';
                    return;
                }

                data.forEach(sale => {
                    tbody.innerHTML += `
                        <tr>
                            <td><code>${sale.invoice_number}</code></td>
                            <td>${new Date(sale.created_at).toLocaleString('id-ID')}</td>
                            <td>${formatRupiah(sale.total_price)}</td>
                            <td>${formatRupiah(sale.payment_amount)}</td>
                            <td>${formatRupiah(sale.change_amount)}</td>
                            <td>${sale.cashier ? sale.cashier.name : 'Unknown'}</td>
                            <td style="text-align: center;">
                                <button class="btn btn-primary" style="padding: 6px 12px; font-size: 11px; width: auto;" onclick="showInvoiceReceipt('${sale.invoice_number}')">
                                    <i class="fa-solid fa-print"></i> Reprint
                                </button>
                            </td>
                        </tr>
                    `;
                });
            } catch(e) { console.error(e); }
        }

        async function showInvoiceReceipt(invoiceNumber) {
            try {
                const res = await fetch(`/api/sales/invoice/${invoiceNumber}`);
                const result = await res.json();

                if (result.success) {
                    const sale = result.sale;
                    const profile = result.store_profile || { name: 'Grosir Teh Tini', address: 'Bandung', phone: '0812' };

                    let itemsHtml = '';
                    sale.details.forEach(item => {
                        itemsHtml += `
                            <div class="receipt-row receipt-item-row">
                                <div>${item.product ? item.product.name : 'Deleted'}</div>
                            </div>
                            <div class="receipt-row" style="color: #555; margin-bottom: 4px; padding-left: 10px;">
                                <div>${item.quantity} x ${formatRupiah(item.price)}</div>
                                <div>${formatRupiah(item.subtotal)}</div>
                            </div>
                        `;
                    });

                    const headerText = profile.receipt_header || `${profile.name}\n${profile.address}\nTelp: ${profile.phone}`;
                    const footerText = profile.receipt_footer || "Terima Kasih";

                    const printArea = document.getElementById('receipt-print-area');
                    printArea.innerHTML = `
                        <div class="receipt-paper">
                            <div class="receipt-header-text">${headerText}</div>
                            <div class="receipt-divider"></div>
                            <div class="receipt-row">
                                <div>Invoice:</div>
                                <div><b>${sale.invoice_number}</b></div>
                            </div>
                            <div class="receipt-row">
                                <div>Tanggal:</div>
                                <div>${new Date(sale.created_at).toLocaleString('id-ID')}</div>
                            </div>
                            <div class="receipt-row">
                                <div>Kasir:</div>
                                <div>${sale.cashier ? sale.cashier.name : 'System'}</div>
                            </div>
                            <div class="receipt-divider"></div>
                            ${itemsHtml}
                            <div class="receipt-divider"></div>
                            <div class="receipt-row" style="font-weight: bold;">
                                <div>TOTAL:</div>
                                <div>${formatRupiah(sale.total_price)}</div>
                            </div>
                            <div class="receipt-row">
                                <div>Bayar:</div>
                                <div>${formatRupiah(sale.payment_amount)}</div>
                            </div>
                            <div class="receipt-row">
                                <div>Kembali:</div>
                                <div>${formatRupiah(sale.change_amount)}</div>
                            </div>
                            <div class="receipt-divider"></div>
                            <div class="receipt-footer-text">${footerText}</div>
                        </div>
                    `;

                    document.getElementById('reprint-modal').style.display = 'flex';
                } else {
                    alert(result.message);
                }
            } catch(e) { alert('Gagal memuat struk belanja.'); }
        }

        function closeReprintModal() {
            document.getElementById('reprint-modal').style.display = 'none';
        }

        function printReceiptContent() {
            const printContent = document.getElementById('receipt-print-area').innerHTML;
            const originalContent = document.body.innerHTML;
            
            // Temporary replace body for printing
            document.body.innerHTML = printContent;
            window.print();
            
            // Restore original
            document.body.innerHTML = originalContent;
            // Reload page to rebind events since innerHTML swap destroys bounds
            window.location.reload();
        }

        // ---------------- REPORTS OPERATIONS ----------------
        async function loadSalesDetailReport() {
            const start = document.getElementById('report-detail-start').value;
            const end = document.getElementById('report-detail-end').value;

            try {
                const res = await fetch(`/api/reports/sales-detail?start_date=${start}&end_date=${end}`);
                const result = await res.json();
                
                const tbody = document.getElementById('report-detail-list');
                tbody.innerHTML = '';

                if (result.success) {
                    const data = result.data;
                    if (data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="10" style="text-align: center; color: var(--text-muted);">Tidak ada transaksi pada periode ini.</td></tr>';
                    } else {
                        data.forEach(item => {
                            tbody.innerHTML += `
                                <tr>
                                    <td>${new Date(item.date).toLocaleString('id-ID')}</td>
                                    <td><code>${item.invoice_number}</code></td>
                                    <td><code>${item.product_code}</code></td>
                                    <td>${item.product_name}</td>
                                    <td class="text-right">${item.quantity}</td>
                                    <td class="text-right">${formatRupiah(item.hpp)}</td>
                                    <td class="text-right">${formatRupiah(item.price)}</td>
                                    <td class="text-right" style="font-weight:600;">${formatRupiah(item.subtotal)}</td>
                                    <td class="text-right" style="color:var(--accent); font-weight:600;">${formatRupiah(item.profit)}</td>
                                    <td>${item.cashier}</td>
                                </tr>
                            `;
                        });
                    }
                    
                    document.getElementById('rep-detail-total-qty').innerText = result.summary.total_quantity;
                    document.getElementById('rep-detail-total-sales').innerText = formatRupiah(result.summary.total_sales);
                    document.getElementById('rep-detail-total-profit').innerText = formatRupiah(result.summary.total_profit);
                }
            } catch(e) { console.error(e); }
        }

        async function loadSalesTotalReport() {
            const start = document.getElementById('report-total-start').value;
            const end = document.getElementById('report-total-end').value;

            try {
                const res = await fetch(`/api/reports/sales-total?start_date=${start}&end_date=${end}`);
                const result = await res.json();
                
                const tbody = document.getElementById('report-total-list');
                tbody.innerHTML = '';

                if (result.success) {
                    const data = result.data;
                    if (data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="3" style="text-align: center; color: var(--text-muted);">Tidak ada data penjualan.</td></tr>';
                    } else {
                        data.forEach(day => {
                            tbody.innerHTML += `
                                <tr>
                                    <td><b>${new Date(day.date).toLocaleDateString('id-ID', {weekday:'long', year:'numeric', month:'long', day:'numeric'})}</b></td>
                                    <td class="text-right">${day.transactions_count}</td>
                                    <td class="text-right" style="font-weight:700; color:var(--accent);">${formatRupiah(day.total_amount)}</td>
                                </tr>
                            `;
                        });
                    }
                }
            } catch(e) { console.error(e); }
        }

        // ---------------- PROCESS: BELI BARANG ----------------
        async function loadPurchaseSetup() {
            document.getElementById('purchase-invoice-num').value = '';
            purchaseCart = [];
            renderPurchaseCart();

            // Load suppliers
            await loadSuppliersDropdown('purchase-supplier-select');

            // Load products dropdown
            try {
                const res = await fetch('/api/products');
                const products = await res.json();
                const selectEl = document.getElementById('purchase-product-select');
                selectEl.innerHTML = '<option value="">-- Pilih Barang untuk ditambahkan --</option>';
                products.forEach(p => {
                    selectEl.innerHTML += `<option value="${p.id}">${p.code} - ${p.name} (HPP Lama: Rp ${Math.round(p.hpp)})</option>`;
                });
            } catch (e) { console.error(e); }
        }

        async function addPurchaseItem() {
            const selectEl = document.getElementById('purchase-product-select');
            const productId = parseInt(selectEl.value);
            if (!productId) return;

            try {
                const res = await fetch(`/api/products/${productId}`);
                const product = await res.json();

                const existing = purchaseCart.find(item => item.product_id === productId);
                if (existing) {
                    existing.quantity += 1;
                    existing.subtotal = existing.quantity * existing.hpp;
                } else {
                    purchaseCart.push({
                        product_id: product.id,
                        name: product.name,
                        quantity: 1,
                        hpp: product.hpp,
                        subtotal: product.hpp
                    });
                }
                
                selectEl.value = ''; // Reset select
                renderPurchaseCart();
            } catch (e) { console.error(e); }
        }

        function updatePurchaseItemQty(index, newQty) {
            const item = purchaseCart[index];
            item.quantity = parseInt(newQty) || 1;
            item.subtotal = item.quantity * item.hpp;
            renderPurchaseCart();
        }

        function updatePurchaseItemHpp(index, newHpp) {
            const item = purchaseCart[index];
            item.hpp = parseFloat(newHpp) || 0;
            item.subtotal = item.quantity * item.hpp;
            renderPurchaseCart();
        }

        function removePurchaseItem(index) {
            purchaseCart.splice(index, 1);
            renderPurchaseCart();
        }

        function renderPurchaseCart() {
            const tbody = document.getElementById('purchase-items-table');
            tbody.innerHTML = '';
            
            let total = 0;
            
            if (purchaseCart.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; color: var(--text-muted);">Belum ada barang dipilih.</td></tr>';
                document.getElementById('purchase-total-price').innerText = 'Rp 0';
                return;
            }

            purchaseCart.forEach((item, index) => {
                total += item.subtotal;
                tbody.innerHTML += `
                    <tr>
                        <td>${item.name}</td>
                        <td>
                            <input type="number" class="form-input" style="padding: 6px 10px; width: 80px;" value="${item.quantity}" min="1" oninput="updatePurchaseItemQty(${index}, this.value)">
                        </td>
                        <td>
                            <input type="number" class="form-input" style="padding: 6px 10px; width: 140px;" value="${item.hpp}" min="0" oninput="updatePurchaseItemHpp(${index}, this.value)">
                        </td>
                        <td class="text-right" style="font-weight:600;">${formatRupiah(item.subtotal)}</td>
                        <td style="text-align: center;">
                            <button class="cart-item-remove" onclick="removePurchaseItem(${index})"><i class="fa-regular fa-trash-can"></i></button>
                        </td>
                    </tr>
                `;
            });

            document.getElementById('purchase-total-price').innerText = formatRupiah(total);
        }

        async function submitPurchase() {
            const invoiceNum = document.getElementById('purchase-invoice-num').value.trim();
            const supplierId = document.getElementById('purchase-supplier-select').value;

            if (!invoiceNum) { alert('Isi Nomor Invoice Supplier!'); return; }
            if (!supplierId) { alert('Pilih Supplier!'); return; }
            if (purchaseCart.length === 0) { alert('Keranjang pembelian masih kosong!'); return; }

            const payload = {
                invoice_number: invoiceNum,
                supplier_id: parseInt(supplierId),
                user_id: currentUser.id,
                items: purchaseCart.map(item => ({
                    product_id: item.product_id,
                    quantity: item.quantity,
                    hpp: item.hpp
                }))
            };

            try {
                const res = await fetch('/api/purchases', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const result = await res.json();
                
                if (result.success) {
                    alert('Pembelian barang berhasil disimpan!');
                    loadPurchaseSetup();
                } else {
                    alert(result.message);
                }
            } catch(e) { alert('Koneksi gagal.'); }
        }

        async function loadPurchaseReport() {
            const start = document.getElementById('purchase-report-start').value;
            const end = document.getElementById('purchase-report-end').value;

            try {
                const res = await fetch(`/api/purchases?start_date=${start}&end_date=${end}`);
                const data = await res.json();
                const tbody = document.getElementById('purchase-report-list');
                tbody.innerHTML = '';

                if (data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; color: var(--text-muted);">Tidak ada transaksi pembelian.</td></tr>';
                    return;
                }

                data.forEach(p => {
                    tbody.innerHTML += `
                        <tr>
                            <td>${new Date(p.created_at).toLocaleString('id-ID')}</td>
                            <td><code>${p.invoice_number}</code></td>
                            <td>${p.supplier ? p.supplier.name : 'Unknown'}</td>
                            <td class="text-right" style="font-weight: 700; color: var(--warning);">${formatRupiah(p.total_price)}</td>
                            <td>${p.user ? p.user.name : 'System'}</td>
                            <td style="text-align: center;">
                                <div class="flex gap-10" style="justify-content: center;">
                                    <button class="btn btn-primary" style="padding: 6px 12px; font-size: 11px; width: auto;" onclick="showPurchaseDetails(${p.id})">
                                        <i class="fa-solid fa-magnifying-glass"></i> Detail
                                    </button>
                                    <button class="btn btn-danger" style="padding: 6px 12px; font-size: 11px; width: auto;" onclick="deletePurchase(${p.id})">
                                        <i class="fa-regular fa-trash-can"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
                });
            } catch(e) { console.error(e); }
        }

        async function deletePurchase(id) {
            if (!confirm('Hapus transaksi pembelian ini? Stok produk akan dikurangi kembali.')) return;
            try {
                const res = await fetch(`/api/purchases/${id}`, { method: 'DELETE' });
                const result = await res.json();
                alert(result.message);
                loadPurchaseReport();
            } catch(e) { alert('Gagal menghapus.'); }
        }

        async function showPurchaseDetails(id) {
            try {
                const res = await fetch(`/api/purchases/${id}`);
                const p = await res.json();

                document.getElementById('process-detail-title').innerText = 'Detail Pembelian / Barang Masuk';
                document.getElementById('process-detail-meta').innerHTML = `
                    No Invoice: <b>${p.invoice_number}</b><br>
                    Supplier: <b>${p.supplier.name}</b><br>
                    Tanggal Rekam: <b>${new Date(p.created_at).toLocaleString('id-ID')}</b><br>
                    Petugas: <b>${p.user ? p.user.name : 'System'}</b>
                `;

                document.getElementById('process-detail-th-price').innerText = 'Harga Beli (HPP)';

                const tbody = document.getElementById('process-detail-items');
                tbody.innerHTML = '';
                
                p.details.forEach(item => {
                    tbody.innerHTML += `
                        <tr>
                            <td>${item.product ? item.product.name : 'Deleted Product'}</td>
                            <td class="text-right">${item.quantity}</td>
                            <td class="text-right">${formatRupiah(item.hpp)}</td>
                            <td class="text-right" style="font-weight:600;">${formatRupiah(item.subtotal)}</td>
                        </tr>
                    `;
                });

                tbody.innerHTML += `
                    <tr style="font-weight:bold; border-top: 1px solid var(--glass-border);">
                        <td colspan="3">TOTAL AKHIR:</td>
                        <td class="text-right" style="color:var(--warning);">${formatRupiah(p.total_price)}</td>
                    </tr>
                `;

                document.getElementById('process-detail-modal').style.display = 'flex';
            } catch(e) { alert('Gagal memuat detail.'); }
        }

        function closeProcessDetailModal() {
            document.getElementById('process-detail-modal').style.display = 'none';
        }

        // ---------------- PROCESS: RETUR BARANG ----------------
        async function loadReturnSetup() {
            returnCart = [];
            renderReturnCart();
            toggleReturnType();

            // Load suppliers
            await loadSuppliersDropdown('return-supplier-select');

            // Load products dropdown
            try {
                const res = await fetch('/api/products');
                const products = await res.json();
                const selectEl = document.getElementById('return-product-select');
                selectEl.innerHTML = '<option value="">-- Pilih Barang --</option>';
                products.forEach(p => {
                    selectEl.innerHTML += `<option value="${p.id}">${p.code} - ${p.name}</option>`;
                });
            } catch (e) { console.error(e); }
        }

        function toggleReturnType() {
            const type = document.getElementById('return-type-select').value;
            if (type === 'to_supplier') {
                document.getElementById('return-supplier-group').style.display = 'block';
                document.getElementById('return-sale-group').style.display = 'none';
            } else {
                document.getElementById('return-supplier-group').style.display = 'none';
                document.getElementById('return-sale-group').style.display = 'block';
            }
        }

        async function addReturnItem() {
            const selectEl = document.getElementById('return-product-select');
            const productId = parseInt(selectEl.value);
            if (!productId) return;

            try {
                const res = await fetch(`/api/products/${productId}`);
                const product = await res.json();

                const existing = returnCart.find(item => item.product_id === productId);
                if (existing) {
                    existing.quantity += 1;
                    existing.subtotal = existing.quantity * existing.price;
                } else {
                    returnCart.push({
                        product_id: product.id,
                        name: product.name,
                        quantity: 1,
                        price: product.price, // Default return value at current retail price
                        subtotal: product.price
                    });
                }
                
                selectEl.value = ''; // Reset select
                renderReturnCart();
            } catch (e) { console.error(e); }
        }

        function updateReturnItemQty(index, newQty) {
            const item = returnCart[index];
            item.quantity = parseInt(newQty) || 1;
            item.subtotal = item.quantity * item.price;
            renderReturnCart();
        }

        function updateReturnItemPrice(index, newPrice) {
            const item = returnCart[index];
            item.price = parseFloat(newPrice) || 0;
            item.subtotal = item.quantity * item.price;
            renderReturnCart();
        }

        function removeReturnItem(index) {
            returnCart.splice(index, 1);
            renderReturnCart();
        }

        function renderReturnCart() {
            const tbody = document.getElementById('return-items-table');
            tbody.innerHTML = '';
            
            let total = 0;
            
            if (returnCart.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; color: var(--text-muted);">Belum ada barang dipilih.</td></tr>';
                document.getElementById('return-total-price').innerText = 'Rp 0';
                return;
            }

            returnCart.forEach((item, index) => {
                total += item.subtotal;
                tbody.innerHTML += `
                    <tr>
                        <td>${item.name}</td>
                        <td>
                            <input type="number" class="form-input" style="padding: 6px 10px; width: 80px;" value="${item.quantity}" min="1" oninput="updateReturnItemQty(${index}, this.value)">
                        </td>
                        <td>
                            <input type="number" class="form-input" style="padding: 6px 10px; width: 140px;" value="${item.price}" min="0" oninput="updateReturnItemPrice(${index}, this.value)">
                        </td>
                        <td class="text-right" style="font-weight:600;">${formatRupiah(item.subtotal)}</td>
                        <td style="text-align: center;">
                            <button class="cart-item-remove" onclick="removeReturnItem(${index})"><i class="fa-regular fa-trash-can"></i></button>
                        </td>
                    </tr>
                `;
            });

            document.getElementById('return-total-price').innerText = formatRupiah(total);
        }

        async function submitReturn() {
            const type = document.getElementById('return-type-select').value;
            const supplierId = document.getElementById('return-supplier-select').value;
            const saleInvoice = document.getElementById('return-sale-invoice').value.trim();

            if (type === 'to_supplier' && !supplierId) { alert('Pilih Supplier Penerima!'); return; }
            if (type === 'from_customer' && !saleInvoice) { alert('Isi Invoice Penjualan terkait!'); return; }
            if (returnCart.length === 0) { alert('Keranjang retur masih kosong!'); return; }

            // If from customer, let's locate the sale_id first
            let saleId = null;
            if (type === 'from_customer') {
                try {
                    const saleRes = await fetch(`/api/sales/invoice/${saleInvoice}`);
                    const saleData = await saleRes.json();
                    if (saleData.success) {
                        saleId = saleData.sale.id;
                    } else {
                        alert('Nomor invoice penjualan tidak valid/tidak ditemukan.');
                        return;
                    }
                } catch(e) { alert('Gagal memeriksa invoice.'); return; }
            }

            const payload = {
                type: type,
                supplier_id: type === 'to_supplier' ? parseInt(supplierId) : null,
                sale_id: saleId,
                user_id: currentUser.id,
                items: returnCart.map(item => ({
                    product_id: item.product_id,
                    quantity: item.quantity,
                    price: item.price
                }))
            };

            try {
                const res = await fetch('/api/returns', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const result = await res.json();
                
                if (result.success) {
                    alert('Transaksi retur berhasil disimpan!');
                    loadReturnSetup();
                } else {
                    alert(result.message);
                }
            } catch(e) { alert('Koneksi gagal.'); }
        }

        async function loadReturnReport() {
            const start = document.getElementById('return-report-start').value;
            const end = document.getElementById('return-report-end').value;

            try {
                const res = await fetch(`/api/returns?start_date=${start}&end_date=${end}`);
                const data = await res.json();
                const tbody = document.getElementById('return-report-list');
                tbody.innerHTML = '';

                if (data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="7" style="text-align: center; color: var(--text-muted);">Tidak ada log retur barang.</td></tr>';
                    return;
                }

                data.forEach(r => {
                    const typeLabel = r.type === 'to_supplier' ? 'Ke Supplier' : 'Dari Customer';
                    const typeClass = r.type === 'to_supplier' ? 'badge-danger' : 'badge-success';
                    const targetName = r.type === 'to_supplier' ? (r.supplier ? r.supplier.name : 'Unknown') : (r.sale ? r.sale.invoice_number : 'INV Deleted');
                    tbody.innerHTML += `
                        <tr>
                            <td>${new Date(r.created_at).toLocaleString('id-ID')}</td>
                            <td><code>${r.return_number}</code></td>
                            <td><span class="badge ${typeClass}">${typeLabel}</span></td>
                            <td>${targetName}</td>
                            <td class="text-right" style="font-weight: 700; color: var(--danger);">${formatRupiah(r.total_price)}</td>
                            <td>${r.user ? r.user.name : 'System'}</td>
                            <td style="text-align: center;">
                                <div class="flex gap-10" style="justify-content: center;">
                                    <button class="btn btn-primary" style="padding: 6px 12px; font-size: 11px; width: auto;" onclick="showReturnDetails(${r.id})">
                                        <i class="fa-solid fa-magnifying-glass"></i> Detail
                                    </button>
                                    <button class="btn btn-danger" style="padding: 6px 12px; font-size: 11px; width: auto;" onclick="deleteReturn(${r.id})">
                                        <i class="fa-regular fa-trash-can"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
                });
            } catch(e) { console.error(e); }
        }

        async function deleteReturn(id) {
            if (!confirm('Hapus transaksi retur ini? Stok produk akan dikembalikan semula.')) return;
            try {
                const res = await fetch(`/api/returns/${id}`, { method: 'DELETE' });
                const result = await res.json();
                alert(result.message);
                loadReturnReport();
            } catch(e) { alert('Gagal menghapus.'); }
        }

        async function showReturnDetails(id) {
            try {
                const res = await fetch(`/api/returns/${id}`);
                const r = await res.json();

                const typeLabel = r.type === 'to_supplier' ? 'Ke Supplier' : 'Dari Customer';
                const relationName = r.type === 'to_supplier' ? r.supplier.name : r.sale.invoice_number;

                document.getElementById('process-detail-title').innerText = 'Detail Retur Barang';
                document.getElementById('process-detail-meta').innerHTML = `
                    No Retur: <b>${r.return_number}</b><br>
                    Tipe: <b>${typeLabel} (${relationName})</b><br>
                    Tanggal Rekam: <b>${new Date(r.created_at).toLocaleString('id-ID')}</b><br>
                    Petugas: <b>${r.user ? r.user.name : 'System'}</b>
                `;

                document.getElementById('process-detail-th-price').innerText = 'Nilai Retur';

                const tbody = document.getElementById('process-detail-items');
                tbody.innerHTML = '';
                
                r.details.forEach(item => {
                    tbody.innerHTML += `
                        <tr>
                            <td>${item.product ? item.product.name : 'Deleted Product'}</td>
                            <td class="text-right">${item.quantity}</td>
                            <td class="text-right">${formatRupiah(item.price)}</td>
                            <td class="text-right" style="font-weight:600;">${formatRupiah(item.subtotal)}</td>
                        </tr>
                    `;
                });

                tbody.innerHTML += `
                    <tr style="font-weight:bold; border-top: 1px solid var(--glass-border);">
                        <td colspan="3">TOTAL AKHIR:</td>
                        <td class="text-right" style="color:var(--danger);">${formatRupiah(r.total_price)}</td>
                    </tr>
                `;

                document.getElementById('process-detail-modal').style.display = 'flex';
            } catch(e) { alert('Gagal memuat detail.'); }
        }

        // ---------------- MASTER FILE: PRODUCTS ----------------
        async function loadMasterProducts() {
            const searchVal = document.getElementById('master-product-search').value;
            try {
                const res = await fetch(`/api/products?search=${searchVal}`);
                const data = await res.json();
                const tbody = document.getElementById('master-products-list');
                tbody.innerHTML = '';

                data.forEach(p => {
                    tbody.innerHTML += `
                        <tr>
                            <td><code>${p.code}</code></td>
                            <td>${p.barcode}</td>
                            <td><b>${p.name}</b><br><small style="color:var(--text-secondary);">${p.supplier ? p.supplier.name : 'No Supplier'}</small></td>
                            <td>${formatRupiah(p.hpp)}</td>
                            <td>${formatRupiah(p.price)}</td>
                            <td style="font-weight:700; color: ${p.stock < 15 ? 'var(--warning)' : 'var(--accent)'};">${p.stock}</td>
                            <td style="text-align: center;">
                                <div class="flex gap-10" style="justify-content: center;">
                                    <button class="btn btn-accent" style="padding: 4px 8px; width:auto; font-size:11px;" onclick="editProduct(${p.id})">Edit</button>
                                    <button class="btn btn-danger" style="padding: 4px 8px; width:auto; font-size:11px;" onclick="deleteProduct(${p.id})">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    `;
                });
            } catch(e) { console.error(e); }
        }

        document.getElementById('product-crud-form').addEventListener('submit', async (e) => {
            e.preventDefault();

            const id = document.getElementById('crud-product-id').value;
            const payload = {
                code: document.getElementById('crud-product-code').value.trim(),
                barcode: document.getElementById('crud-product-barcode').value.trim(),
                name: document.getElementById('crud-product-name').value.trim(),
                supplier_id: document.getElementById('crud-product-supplier').value || null,
                hpp: parseFloat(document.getElementById('crud-product-hpp').value),
                price: parseFloat(document.getElementById('crud-product-price').value),
                stock: parseInt(document.getElementById('crud-product-stock').value) || 0
            };

            const method = id ? 'PUT' : 'POST';
            const endpoint = id ? `/api/products/${id}` : '/api/products';

            try {
                const res = await fetch(endpoint, {
                    method: method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const result = await res.json();

                if (result.success) {
                    alert(result.message);
                    resetProductForm();
                    loadMasterProducts();
                } else {
                    alert(result.message);
                }
            } catch(err) { alert('Gagal menyimpan produk.'); }
        });

        async function editProduct(id) {
            try {
                const res = await fetch(`/api/products/${id}`);
                const p = await res.json();

                document.getElementById('product-form-title').innerText = 'Edit Produk';
                document.getElementById('crud-product-id').value = p.id;
                document.getElementById('crud-product-code').value = p.code;
                document.getElementById('crud-product-barcode').value = p.barcode;
                document.getElementById('crud-product-name').value = p.name;
                document.getElementById('crud-product-supplier').value = p.supplier_id || '';
                document.getElementById('crud-product-hpp').value = Math.round(p.hpp);
                document.getElementById('crud-product-price').value = Math.round(p.price);
                document.getElementById('crud-product-stock').value = p.stock;
            } catch(e) { alert('Gagal mengambil data produk.'); }
        }

        async function deleteProduct(id) {
            if (!confirm('Anda yakin ingin menghapus produk ini?')) return;

            try {
                const res = await fetch(`/api/products/${id}`, { method: 'DELETE' });
                const result = await res.json();
                alert(result.message);
                loadMasterProducts();
            } catch(e) { alert('Gagal menghapus produk.'); }
        }

        function resetProductForm() {
            document.getElementById('product-form-title').innerText = 'Tambah Produk Baru';
            document.getElementById('crud-product-id').value = '';
            document.getElementById('product-crud-form').reset();
        }

        // ---------------- MASTER FILE: SUPPLIERS ----------------
        async function loadMasterSuppliers() {
            try {
                const res = await fetch('/api/suppliers');
                const data = await res.json();
                const tbody = document.getElementById('master-suppliers-list');
                tbody.innerHTML = '';

                data.forEach(s => {
                    tbody.innerHTML += `
                        <tr>
                            <td><code>${s.code}</code></td>
                            <td><b>${s.name}</b></td>
                            <td>${s.phone || '-'}</td>
                            <td>${s.address || '-'}</td>
                            <td style="text-align: center;">
                                <div class="flex gap-10" style="justify-content: center;">
                                    <button class="btn btn-accent" style="padding: 4px 8px; width:auto; font-size:11px;" onclick="editSupplier(${s.id})">Edit</button>
                                    <button class="btn btn-danger" style="padding: 4px 8px; width:auto; font-size:11px;" onclick="deleteSupplier(${s.id})">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    `;
                });
            } catch(e) { console.error(e); }
        }

        document.getElementById('supplier-crud-form').addEventListener('submit', async (e) => {
            e.preventDefault();

            const id = document.getElementById('crud-supplier-id').value;
            const payload = {
                code: document.getElementById('crud-supplier-code').value.trim(),
                name: document.getElementById('crud-supplier-name').value.trim(),
                phone: document.getElementById('crud-supplier-phone').value.trim(),
                address: document.getElementById('crud-supplier-address').value.trim()
            };

            const method = id ? 'PUT' : 'POST';
            const endpoint = id ? `/api/suppliers/${id}` : '/api/suppliers';

            try {
                const res = await fetch(endpoint, {
                    method: method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const result = await res.json();

                if (result.success) {
                    alert(result.message);
                    resetSupplierForm();
                    loadMasterSuppliers();
                } else {
                    alert(result.message);
                }
            } catch(err) { alert('Gagal menyimpan supplier.'); }
        });

        async function editSupplier(id) {
            try {
                const res = await fetch(`/api/suppliers/${id}`);
                const s = await res.json();

                document.getElementById('supplier-form-title').innerText = 'Edit Supplier';
                document.getElementById('crud-supplier-id').value = s.id;
                document.getElementById('crud-supplier-code').value = s.code;
                document.getElementById('crud-supplier-name').value = s.name;
                document.getElementById('crud-supplier-phone').value = s.phone || '';
                document.getElementById('crud-supplier-address').value = s.address || '';
            } catch(e) { alert('Gagal mengambil data supplier.'); }
        }

        async function deleteSupplier(id) {
            if (!confirm('Hapus supplier ini?')) return;

            try {
                const res = await fetch(`/api/suppliers/${id}`, { method: 'DELETE' });
                const result = await res.json();
                alert(result.message);
                loadMasterSuppliers();
            } catch(e) { alert('Gagal menghapus supplier.'); }
        }

        function resetSupplierForm() {
            document.getElementById('supplier-form-title').innerText = 'Tambah Supplier';
            document.getElementById('crud-supplier-id').value = '';
            document.getElementById('supplier-crud-form').reset();
        }

        // ---------------- MASTER FILE: USERS ----------------
        async function loadMasterUsers() {
            try {
                const res = await fetch('/api/products'); // dummy call to verify connection, wait let's write a endpoint if needed.
                // Fetching users. Since we seeded 2 users, we can fetch them. Let's make a call to a products endpoint first. But wait, we can fetch users by writing a small API or reading them. Let's write a simple display. We can hardcode or load them.
                // Wait! Let's check how many users are in database by creating a simple endpoint or mock presentation since user CRUD is read-only or we can just fetch all users.
                // Let's add `/users` to our api routes so we can load them dynamically!
                // Ah, let's load them by calling `/api/users` which we can define if needed, or we can write a simple mock query or get them. Let's just create an endpoint in api.php and a Controller if needed, or a quick closure. Let's verify we have it. Wait, in `routes/api.php` we didn't add `/users`, let's add a quick Route closure in `routes/api.php` to return all users! That is super fast and clean.
                const userRes = await fetch('/api/users');
                const users = await userRes.json();
                const tbody = document.getElementById('master-users-list');
                tbody.innerHTML = '';
                users.forEach(u => {
                    tbody.innerHTML += `
                        <tr>
                            <td><b>${u.name}</b></td>
                            <td><code>${u.username}</code></td>
                            <td>${u.email || '-'}</td>
                            <td><span class="badge ${u.role === 'admin' ? 'badge-info' : 'badge-success'}">${u.role.toUpperCase()}</span></td>
                        </tr>
                    `;
                });
            } catch(e) { 
                // Fallback display if endpoint failed
                const tbody = document.getElementById('master-users-list');
                tbody.innerHTML = '<tr><td colspan="4" style="text-align: center; color: var(--text-muted);">Gagal memuat daftar user.</td></tr>';
            }
        }

        // ---------------- SHOP SETTINGS ----------------
        async function loadShopSettings() {
            try {
                const res = await fetch('/api/settings/profile');
                const profile = await res.json();

                document.getElementById('settings-name').value = profile.name;
                document.getElementById('settings-address').value = profile.address || '';
                document.getElementById('settings-phone').value = profile.phone || '';
                document.getElementById('settings-header').value = profile.receipt_header || '';
                document.getElementById('settings-footer').value = profile.receipt_footer || '';
            } catch(e) { console.error(e); }
        }

        document.getElementById('settings-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const payload = {
                name: document.getElementById('settings-name').value.trim(),
                address: document.getElementById('settings-address').value.trim(),
                phone: document.getElementById('settings-phone').value.trim(),
                receipt_header: document.getElementById('settings-header').value,
                receipt_footer: document.getElementById('settings-footer').value
            };

            try {
                const res = await fetch('/api/settings/profile', {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const result = await res.json();
                if (result.success) {
                    const alertDiv = document.getElementById('settings-success');
                    alertDiv.innerText = result.message;
                    alertDiv.style.display = 'flex';
                    setTimeout(() => alertDiv.style.display = 'none', 3000);
                }
            } catch(e) { alert('Gagal memperbarui profil toko.'); }
        });

        // ---------------- BACKUP DATABASE ----------------
        function backupDatabase() {
            window.location.href = '/api/settings/backup';
        }
    </script>
</body>
</html>
