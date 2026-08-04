import React, { useState, useEffect, useRef } from 'react';
import axios from 'axios';

const API_URL = import.meta.env.VITE_API_URL || (typeof window !== 'undefined' && (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1') ? 'http://127.0.0.1:8000' : '');

// Setup axios defaults
axios.defaults.baseURL = API_URL;

function App() {
  // --- STATE SYSTEM ---
  const [currentUser, setCurrentUser] = useState(null);
  const [activeSection, setActiveSection] = useState('dashboard');
  const [loading, setLoading] = useState(false);

  // Authentication
  const [username, setUsername] = useState('');
  const [password, setPassword] = useState('');
  const [loginError, setLoginError] = useState('');

  // Daily Stats & Warnings
  const [dailyStats, setDailyStats] = useState({
    sales_count: 0,
    total_sales: 0,
    purchases_count: 0,
    total_purchases: 0,
    returns_count: 0,
    returns_to_supplier: 0,
    returns_from_customer: 0,
    gross_profit: 0
  });
  const [lowStockProducts, setLowStockProducts] = useState([]);

  // Products & Suppliers list
  const [products, setProducts] = useState([]);
  const [suppliers, setSuppliers] = useState([]);
  const [users, setUsers] = useState([]);

  // POS State
  const [posSearch, setPosSearch] = useState('');
  const [posCart, setPosCart] = useState([]);
  const [showCheckoutModal, setShowCheckoutModal] = useState(false);
  const [checkoutPayAmount, setCheckoutPayAmount] = useState('');
  const [checkoutChange, setCheckoutChange] = useState(0);

  // Reprint State
  const [reprintDate, setReprintDate] = useState(new Date().toISOString().substring(0, 10));
  const [reprintSales, setReprintSales] = useState([]);
  const [selectedReceipt, setSelectedReceipt] = useState(null);
  const [showReceiptModal, setShowReceiptModal] = useState(false);

  // Report State
  const [reportDetailStart, setReportDetailStart] = useState(new Date().toISOString().substring(0, 10));
  const [reportDetailEnd, setReportDetailEnd] = useState(new Date().toISOString().substring(0, 10));
  const [reportDetailData, setReportDetailData] = useState([]);
  const [reportDetailSummary, setReportDetailSummary] = useState({ total_quantity: 0, total_sales: 0, total_profit: 0 });

  const [reportTotalStart, setReportTotalStart] = useState(() => {
    const d = new Date();
    d.setDate(d.getDate() - 30);
    return d.toISOString().substring(0, 10);
  });
  const [reportTotalEnd, setReportTotalEnd] = useState(new Date().toISOString().substring(0, 10));
  const [reportTotalData, setReportTotalData] = useState([]);

  // Purchase Process State
  const [purchaseInvoice, setPurchaseInvoice] = useState('');
  const [purchaseSupplier, setPurchaseSupplier] = useState('');
  const [purchaseCart, setPurchaseCart] = useState([]);
  const [purchaseTotal, setPurchaseTotal] = useState(0);

  // Return Process State
  const [returnType, setReturnType] = useState('to_supplier');
  const [returnSupplier, setReturnSupplier] = useState('');
  const [returnSaleInvoice, setReturnSaleInvoice] = useState('');
  const [returnCart, setReturnCart] = useState([]);
  const [returnTotal, setReturnTotal] = useState(0);

  // Logs reports
  const [purchaseReportStart, setPurchaseReportStart] = useState(new Date().toISOString().substring(0, 10));
  const [purchaseReportEnd, setPurchaseReportEnd] = useState(new Date().toISOString().substring(0, 10));
  const [purchaseReports, setPurchaseReports] = useState([]);

  const [returnReportStart, setReturnReportStart] = useState(new Date().toISOString().substring(0, 10));
  const [returnReportEnd, setReturnReportEnd] = useState(new Date().toISOString().substring(0, 10));
  const [returnReports, setReturnReports] = useState([]);

  const [processDetail, setProcessDetail] = useState(null);
  const [showProcessDetailModal, setShowProcessDetailModal] = useState(false);
  const [processDetailType, setProcessDetailType] = useState('purchase'); // 'purchase' or 'return'

  // Master Product CRUD State
  const [productForm, setProductForm] = useState({ id: '', code: '', barcode: '', name: '', supplier_id: '', hpp: '', price: '', stock: 0 });
  // Master Supplier CRUD State
  const [supplierForm, setSupplierForm] = useState({ id: '', code: '', name: '', phone: '', address: '' });

  // Store profile configuration
  const [storeProfile, setStoreProfile] = useState({ name: '', address: '', phone: '', receipt_header: '', receipt_footer: '' });
  const [settingsSuccess, setSettingsSuccess] = useState('');

  // Receipt Printing layout reference
  const printAreaRef = useRef();

  // --- INITIAL CHECK & APP FLOWS ---
  useEffect(() => {
    const saved = localStorage.getItem('pos_user');
    if (saved) {
      const userObj = JSON.parse(saved);
      setCurrentUser(userObj);
      loadDashboardData();
    }
  }, []);

  const loadDashboardData = () => {
    fetchDailyRecap();
    fetchLowStocks();
  };

  // Switch view tabs
  const handleNav = (section) => {
    setActiveSection(section);
    if (section === 'dashboard') {
      loadDashboardData();
    } else if (section === 'pos') {
      fetchPOSProducts();
    } else if (section === 'reprint') {
      fetchReprintSales();
    } else if (section === 'purchase-process') {
      fetchPurchaseSetup();
    } else if (section === 'purchase-report') {
      fetchPurchaseReport();
    } else if (section === 'return-process') {
      fetchReturnSetup();
    } else if (section === 'return-report') {
      fetchReturnReport();
    } else if (section === 'master-products') {
      fetchMasterProducts();
      fetchMasterSuppliers();
    } else if (section === 'master-suppliers') {
      fetchMasterSuppliers();
    } else if (section === 'master-users') {
      fetchMasterUsers();
    } else if (section === 'settings') {
      fetchSettingsProfile();
    }
  };

  // --- REST API CALLS ---
  const handleLogin = async (e) => {
    e.preventDefault();
    setLoginError('');
    try {
      const res = await axios.post('/api/auth/login', { username, password });
      if (res.data.success) {
        localStorage.setItem('pos_user', JSON.stringify(res.data.user));
        setCurrentUser(res.data.user);
        loadDashboardData();
      }
    } catch (err) {
      setLoginError(err.response?.data?.message || 'Login gagal. Cek koneksi backend Laravel.');
    }
  };

  const handleLogout = () => {
    localStorage.removeItem('pos_user');
    setCurrentUser(null);
  };

  const fetchDailyRecap = async () => {
    try {
      const res = await axios.get('/api/reports/daily-recap');
      if (res.data.success) setDailyStats(res.data.data);
    } catch (e) { console.error(e); }
  };

  const fetchLowStocks = async () => {
    try {
      const res = await axios.get('/api/products');
      setLowStockProducts(res.data.filter(p => p.stock < 15));
    } catch (e) { console.error(e); }
  };

  const fetchPOSProducts = async () => {
    try {
      const res = await axios.get('/api/products');
      setProducts(res.data);
    } catch (e) { console.error(e); }
  };

  const fetchReprintSales = async () => {
    try {
      const res = await axios.get(`/api/sales?date=${reprintDate}`);
      setReprintSales(res.data);
    } catch (e) { console.error(e); }
  };

  const fetchSettingsProfile = async () => {
    try {
      const res = await axios.get('/api/settings/profile');
      setStoreProfile(res.data);
    } catch (e) { console.error(e); }
  };

  const fetchMasterSuppliers = async () => {
    try {
      const res = await axios.get('/api/suppliers');
      setSuppliers(res.data);
    } catch (e) { console.error(e); }
  };

  const fetchMasterProducts = async () => {
    try {
      const res = await axios.get('/api/products');
      setProducts(res.data);
    } catch (e) { console.error(e); }
  };

  const fetchMasterUsers = async () => {
    try {
      const res = await axios.get('/api/users');
      setUsers(res.data);
    } catch (e) { console.error(e); }
  };

  // --- POS CART OPERATIONS ---
  const addToCart = (product) => {
    if (product.stock <= 0) {
      alert(`Stok produk '${product.name}' habis!`);
      return;
    }

    const existing = posCart.find(item => item.product_id === product.id);
    if (existing) {
      if (existing.quantity >= product.stock) {
        alert(`Kuantitas melebihi stok yang tersedia (${product.stock} unit).`);
        return;
      }
      setPosCart(posCart.map(item =>
        item.product_id === product.id
          ? { ...item, quantity: item.quantity + 1, subtotal: (item.quantity + 1) * item.price }
          : item
      ));
    } else {
      setPosCart([...posCart, {
        product_id: product.id,
        name: product.name,
        price: product.price,
        quantity: 1,
        subtotal: product.price
      }]);
    }
  };

  const updateCartQty = (index, change) => {
    const item = posCart[index];
    const product = products.find(p => p.id === item.product_id);
    const nextQty = item.quantity + change;

    if (nextQty <= 0) {
      setPosCart(posCart.filter((_, idx) => idx !== index));
    } else {
      if (product && nextQty > product.stock) {
        alert(`Stok hanya tersedia ${product.stock} unit.`);
        return;
      }
      setPosCart(posCart.map((it, idx) =>
        idx === index ? { ...it, quantity: nextQty, subtotal: nextQty * it.price } : it
      ));
    }
  };

  const removeFromCart = (index) => {
    setPosCart(posCart.filter((_, idx) => idx !== index));
  };

  const cartTotal = posCart.reduce((sum, it) => sum + it.subtotal, 0);

  // --- CHECKOUT PROCESS ---
  const openCheckoutModal = () => {
    if (posCart.length === 0) return alert('Keranjang belanja kosong!');
    setCheckoutPayAmount('');
    setCheckoutChange(0);
    setShowCheckoutModal(true);
  };

  const handlePayAmountChange = (val) => {
    setCheckoutPayAmount(val);
    const numericPay = parseFloat(val) || 0;
    setCheckoutChange(numericPay - cartTotal);
  };

  const executeCheckout = async () => {
    const numericPay = parseFloat(checkoutPayAmount) || 0;
    if (numericPay < cartTotal) return alert('Uang pembayaran kurang!');

    const payload = {
      cashier_id: currentUser.id,
      payment_amount: numericPay,
      items: posCart.map(it => ({ product_id: it.product_id, quantity: it.quantity }))
    };

    setLoading(true);
    try {
      const res = await axios.post('/api/sales', payload);
      if (res.data.success) {
        setShowCheckoutModal(false);
        setPosCart([]);
        showReprintStruk(res.data.sale.invoice_number);
      }
    } catch (err) {
      alert(err.response?.data?.message || 'Gagal menyimpan transaksi POS.');
    } finally {
      setLoading(false);
    }
  };

  const showReprintStruk = async (invoiceNumber) => {
    try {
      const res = await axios.get(`/api/sales/invoice/${invoiceNumber}`);
      if (res.data.success) {
        setSelectedReceipt(res.data);
        setShowReceiptModal(true);
      }
    } catch (e) { alert('Gagal memuat struk penjualan.'); }
  };

  const printReceiptPhysical = () => {
    const content = printAreaRef.current.innerHTML;
    const orig = document.body.innerHTML;
    document.body.innerHTML = content;
    window.print();
    document.body.innerHTML = orig;
    window.location.reload(); // reload client state
  };

  // --- PROCESS: BELI BARANG (PURCHASES) ---
  const fetchPurchaseSetup = async () => {
    setPurchaseInvoice('');
    setPurchaseSupplier('');
    setPurchaseCart([]);
    setPurchaseTotal(0);
    fetchMasterSuppliers();
    fetchPOSProducts(); // Load products dropdown
  };

  const addPurchaseItem = (productId) => {
    if (!productId) return;
    const p = products.find(prod => prod.id === parseInt(productId));
    if (!p) return;

    const existing = purchaseCart.find(it => it.product_id === p.id);
    if (existing) {
      existing.quantity += 1;
      existing.subtotal = existing.quantity * existing.hpp;
      setPurchaseCart([...purchaseCart]);
    } else {
      setPurchaseCart([...purchaseCart, {
        product_id: p.id,
        name: p.name,
        quantity: 1,
        hpp: p.hpp,
        subtotal: p.hpp
      }]);
    }
  };

  const updatePurchaseItemQty = (index, val) => {
    const items = [...purchaseCart];
    items[index].quantity = parseInt(val) || 1;
    items[index].subtotal = items[index].quantity * items[index].hpp;
    setPurchaseCart(items);
  };

  const updatePurchaseItemHpp = (index, val) => {
    const items = [...purchaseCart];
    items[index].hpp = parseFloat(val) || 0;
    items[index].subtotal = items[index].quantity * items[index].hpp;
    setPurchaseCart(items);
  };

  const removePurchaseItem = (index) => {
    setPurchaseCart(purchaseCart.filter((_, idx) => idx !== index));
  };

  useEffect(() => {
    setPurchaseTotal(purchaseCart.reduce((sum, it) => sum + it.subtotal, 0));
  }, [purchaseCart]);

  const submitPurchase = async () => {
    if (!purchaseInvoice) return alert('Isi invoice pembelian!');
    if (!purchaseSupplier) return alert('Pilih supplier!');
    if (purchaseCart.length === 0) return alert('Barang pembelian kosong!');

    const payload = {
      invoice_number: purchaseInvoice,
      supplier_id: parseInt(purchaseSupplier),
      user_id: currentUser.id,
      items: purchaseCart.map(it => ({ product_id: it.product_id, quantity: it.quantity, hpp: it.hpp }))
    };

    try {
      const res = await axios.post('/api/purchases', payload);
      if (res.data.success) {
        alert('Pembelian berhasil disimpan!');
        fetchPurchaseSetup();
      }
    } catch(err) { alert(err.response?.data?.message || 'Gagal menyimpan pembelian.'); }
  };

  const fetchPurchaseReport = async () => {
    try {
      const res = await axios.get(`/api/purchases?start_date=${purchaseReportStart}&end_date=${purchaseReportEnd}`);
      setPurchaseReports(res.data);
    } catch (e) { console.error(e); }
  };

  const showPurchaseDetails = async (id) => {
    try {
      const res = await axios.get(`/api/purchases/${id}`);
      setProcessDetail(res.data);
      setProcessDetailType('purchase');
      setShowProcessDetailModal(true);
    } catch (e) { alert('Gagal memuat detail.'); }
  };

  const deletePurchase = async (id) => {
    if (!confirm('Hapus transaksi pembelian ini? Stok produk akan dikurangi kembali.')) return;
    try {
      await axios.delete(`/api/purchases/${id}`);
      alert('Pembelian berhasil dihapus.');
      fetchPurchaseReport();
    } catch (e) { alert('Gagal menghapus.'); }
  };

  const deleteReturn = async (id) => {
    if (!confirm('Hapus transaksi retur ini? Stok produk akan dikembalikan semula.')) return;
    try {
      await axios.delete(`/api/returns/${id}`);
      alert('Retur berhasil dihapus.');
      fetchReturnReport();
    } catch (e) { alert('Gagal menghapus.'); }
  };

  // --- PROCESS: RETUR BARANG (RETURNS) ---
  const fetchReturnSetup = async () => {
    setReturnSupplier('');
    setReturnSaleInvoice('');
    setReturnCart([]);
    setReturnTotal(0);
    fetchMasterSuppliers();
    fetchPOSProducts();
  };

  const addReturnItem = (productId) => {
    if (!productId) return;
    const p = products.find(prod => prod.id === parseInt(productId));
    if (!p) return;

    const existing = returnCart.find(it => it.product_id === p.id);
    if (existing) {
      existing.quantity += 1;
      existing.subtotal = existing.quantity * existing.price;
      setReturnCart([...returnCart]);
    } else {
      setReturnCart([...returnCart, {
        product_id: p.id,
        name: p.name,
        quantity: 1,
        price: p.price,
        subtotal: p.price
      }]);
    }
  };

  const updateReturnItemQty = (index, val) => {
    const items = [...returnCart];
    items[index].quantity = parseInt(val) || 1;
    items[index].subtotal = items[index].quantity * items[index].price;
    setReturnCart(items);
  };

  const updateReturnItemPrice = (index, val) => {
    const items = [...returnCart];
    items[index].price = parseFloat(val) || 0;
    items[index].subtotal = items[index].quantity * items[index].price;
    setReturnCart(items);
  };

  const removeReturnItem = (index) => {
    setReturnCart(returnCart.filter((_, idx) => idx !== index));
  };

  useEffect(() => {
    setReturnTotal(returnCart.reduce((sum, it) => sum + it.subtotal, 0));
  }, [returnCart]);

  const submitReturn = async () => {
    if (returnType === 'to_supplier' && !returnSupplier) return alert('Pilih supplier penerima!');
    if (returnType === 'from_customer' && !returnSaleInvoice) return alert('Isi invoice penjualan terkait!');
    if (returnCart.length === 0) return alert('Barang retur kosong!');

    let saleId = null;
    if (returnType === 'from_customer') {
      try {
        const saleRes = await axios.get(`/api/sales/invoice/${returnSaleInvoice}`);
        if (saleRes.data.success) {
          saleId = saleRes.data.sale.id;
        } else {
          return alert('Invoice penjualan tidak ditemukan.');
        }
      } catch (e) { return alert('Gagal memvalidasi invoice penjualan.'); }
    }

    const payload = {
      type: returnType,
      supplier_id: returnType === 'to_supplier' ? parseInt(returnSupplier) : null,
      sale_id: saleId,
      user_id: currentUser.id,
      items: returnCart.map(it => ({ product_id: it.product_id, quantity: it.quantity, price: it.price }))
    };

    try {
      const res = await axios.post('/api/returns', payload);
      if (res.data.success) {
        alert('Retur berhasil disimpan!');
        fetchReturnSetup();
      }
    } catch(err) { alert(err.response?.data?.message || 'Gagal menyimpan retur.'); }
  };

  const fetchReturnReport = async () => {
    try {
      const res = await axios.get(`/api/returns?start_date=${returnReportStart}&end_date=${returnReportEnd}`);
      setReturnReports(res.data);
    } catch(e) { console.error(e); }
  };

  const showReturnDetails = async (id) => {
    try {
      const res = await axios.get(`/api/returns/${id}`);
      setProcessDetail(res.data);
      setProcessDetailType('return');
      setShowProcessDetailModal(true);
    } catch(e) { alert('Gagal memuat detail retur.'); }
  };

  // --- REPORT GENERATION ---
  const loadSalesDetailReport = async () => {
    try {
      const res = await axios.get(`/api/reports/sales-detail?start_date=${reportDetailStart}&end_date=${reportDetailEnd}`);
      if (res.data.success) {
        setReportDetailData(res.data.data);
        setReportDetailSummary(res.data.summary);
      }
    } catch (e) { console.error(e); }
  };

  const loadSalesTotalReport = async () => {
    try {
      const res = await axios.get(`/api/reports/sales-total?start_date=${reportTotalStart}&end_date=${reportTotalEnd}`);
      if (res.data.success) setReportTotalData(res.data.data);
    } catch (e) { console.error(e); }
  };

  // --- MASTER FILE CRUD: PRODUCTS ---
  const handleProductCrudSubmit = async (e) => {
    e.preventDefault();
    const payload = {
      code: productForm.code,
      barcode: productForm.barcode,
      name: productForm.name,
      supplier_id: productForm.supplier_id ? parseInt(productForm.supplier_id) : null,
      hpp: parseFloat(productForm.hpp),
      price: parseFloat(productForm.price),
      stock: parseInt(productForm.stock) || 0
    };

    try {
      let res;
      if (productForm.id) {
        res = await axios.put(`/api/products/${productForm.id}`, payload);
      } else {
        res = await axios.post('/api/products', payload);
      }

      if (res.data.success) {
        alert(res.data.message);
        resetProductForm();
        fetchMasterProducts();
      }
    } catch (err) {
      alert(err.response?.data?.message || 'Validasi/Koneksi gagal.');
    }
  };

  const editProduct = (p) => {
    setProductForm({
      id: p.id,
      code: p.code,
      barcode: p.barcode,
      name: p.name,
      supplier_id: p.supplier_id || '',
      hpp: Math.round(p.hpp),
      price: Math.round(p.price),
      stock: p.stock
    });
  };

  const deleteProduct = async (id) => {
    if (!confirm('Hapus produk ini?')) return;
    try {
      const res = await axios.delete(`/api/products/${id}`);
      alert(res.data.message);
      fetchMasterProducts();
    } catch (e) { alert('Gagal menghapus produk.'); }
  };

  const resetProductForm = () => {
    setProductForm({ id: '', code: '', barcode: '', name: '', supplier_id: '', hpp: '', price: '', stock: 0 });
  };

  // --- MASTER FILE CRUD: SUPPLIERS ---
  const handleSupplierCrudSubmit = async (e) => {
    e.preventDefault();
    try {
      let res;
      if (supplierForm.id) {
        res = await axios.put(`/api/suppliers/${supplierForm.id}`, supplierForm);
      } else {
        res = await axios.post('/api/suppliers', supplierForm);
      }

      if (res.data.success) {
        alert(res.data.message);
        resetSupplierForm();
        fetchMasterSuppliers();
      }
    } catch(err) {
      alert(err.response?.data?.message || 'Gagal menyimpan supplier.');
    }
  };

  const editSupplier = (s) => {
    setSupplierForm({ id: s.id, code: s.code, name: s.name, phone: s.phone || '', address: s.address || '' });
  };

  const deleteSupplier = async (id) => {
    if (!confirm('Hapus supplier ini?')) return;
    try {
      const res = await axios.delete(`/api/suppliers/${id}`);
      alert(res.data.message);
      fetchMasterSuppliers();
    } catch (err) { alert(err.response?.data?.message || 'Gagal menghapus supplier.'); }
  };

  const resetSupplierForm = () => {
    setSupplierForm({ id: '', code: '', name: '', phone: '', address: '' });
  };

  // --- SETTINGS CONFIG ---
  const handleSettingsSubmit = async (e) => {
    e.preventDefault();
    try {
      const res = await axios.put('/api/settings/profile', storeProfile);
      if (res.data.success) {
        setSettingsSuccess(res.data.message);
        setTimeout(() => setSettingsSuccess(''), 3000);
      }
    } catch (e) { alert('Gagal menyimpan profil.'); }
  };

  const backupDatabase = () => {
    window.location.href = `${API_URL}/api/settings/backup`;
  };

  // --- RENDER SCREEN CONTROLLER ---
  if (!currentUser) {
    return (
      <div id="auth-section" class="auth-wrapper">
        <div class="auth-card">
          <div class="auth-header">
            <div class="auth-logo"><i class="fa-solid fa-cart-shopping"></i> Grosir Teh Tini</div>
            <div class="auth-subtitle">POS & Inventory Management (Vite React)</div>
          </div>
          {loginError && (
            <div class="badge badge-danger w-full mb-20" style={{ padding: '10px', justifyContent: 'center' }}>
              {loginError}
            </div>
          )}
          <form onSubmit={handleLogin}>
            <div class="form-group">
              <label class="form-label">Username</label>
              <input
                type="text"
                class="form-input"
                placeholder="Masukkan username..."
                value={username}
                onChange={e => setUsername(e.target.value)}
                required
              />
            </div>
            <div class="form-group">
              <label class="form-label">Password</label>
              <input
                type="password"
                class="form-input"
                placeholder="Masukkan password..."
                value={password}
                onChange={e => setPassword(e.target.value)}
                required
              />
            </div>
            <button type="submit" class="btn btn-primary w-full" style={{ marginTop: '10px' }}>
              <i class="fa-solid fa-right-to-bracket" style={{ marginRight: '8px' }}></i> Masuk ke Sistem
            </button>
          </form>
        </div>
      </div>
    );
  }

  const formatCurrency = (val) => formatRupiah(val);

  return (
    <div id="app-section" class="app-container">
      {/* SIDEBAR */}
      <aside class="sidebar">
        <div class="sidebar-header">
          <div class="sidebar-brand"><i class="fa-solid fa-store"></i> Grosir Teh Tini</div>
        </div>
        <nav class="sidebar-menu">
          <div class={`menu-item ${activeSection === 'dashboard' ? 'active' : ''}`} onClick={() => handleNav('dashboard')}>
            <i class="fa-solid fa-chart-pie"></i>
            <span>Dashboard / Rekap</span>
          </div>

          <div class="menu-category">Menu Penjualan</div>
          <div class={`menu-item ${activeSection === 'pos' ? 'active' : ''}`} onClick={() => handleNav('pos')}>
            <i class="fa-solid fa-cash-register"></i>
            <span>POS Kasir (Ctrl+P)</span>
          </div>
          <div class={`menu-item ${activeSection === 'reprint' ? 'active' : ''}`} onClick={() => handleNav('reprint')}>
            <i class="fa-solid fa-receipt"></i>
            <span>Reprint Struk</span>
          </div>
          <div class={`menu-item ${activeSection === 'sales-detail-report' ? 'active' : ''}`} onClick={() => handleNav('sales-detail-report')}>
            <i class="fa-solid fa-list-check"></i>
            <span>Lap Sales Detil per Tgl</span>
          </div>
          <div class={`menu-item ${activeSection === 'sales-total-report' ? 'active' : ''}`} onClick={() => handleNav('sales-total-report')}>
            <i class="fa-solid fa-chart-line"></i>
            <span>Lap Sales Total per Tgl</span>
          </div>

          <div class="menu-category">Menu Proses</div>
          <div class={`menu-item ${activeSection === 'purchase-process' ? 'active' : ''}`} onClick={() => handleNav('purchase-process')}>
            <i class="fa-solid fa-truck-ramp-box"></i>
            <span>Proses Beli Barang</span>
          </div>
          <div class={`menu-item ${activeSection === 'purchase-report' ? 'active' : ''}`} onClick={() => handleNav('purchase-report')}>
            <i class="fa-solid fa-clipboard-list"></i>
            <span>Laporan Beli Barang</span>
          </div>
          <div class={`menu-item ${activeSection === 'return-process' ? 'active' : ''}`} onClick={() => handleNav('return-process')}>
            <i class="fa-solid fa-arrow-rotate-left"></i>
            <span>Proses Retur Barang</span>
          </div>
          <div class={`menu-item ${activeSection === 'return-report' ? 'active' : ''}`} onClick={() => handleNav('return-report')}>
            <i class="fa-solid fa-clock-rotate-left"></i>
            <span>Laporan Retur Barang</span>
          </div>

          <div class="menu-category">Menu Master Data</div>
          <div class={`menu-item ${activeSection === 'master-products' ? 'active' : ''}`} onClick={() => handleNav('master-products')}>
            <i class="fa-solid fa-box"></i>
            <span>Data Stock & Barang</span>
          </div>
          <div class={`menu-item ${activeSection === 'master-suppliers' ? 'active' : ''}`} onClick={() => handleNav('master-suppliers')}>
            <i class="fa-solid fa-truck-field"></i>
            <span>Data Supplier</span>
          </div>
          <div class={`menu-item ${activeSection === 'master-users' ? 'active' : ''}`} onClick={() => handleNav('master-users')}>
            <i class="fa-solid fa-users"></i>
            <span>Data User</span>
          </div>

          <div class="menu-category">Menu Setting</div>
          <div class={`menu-item ${activeSection === 'settings' ? 'active' : ''}`} onClick={() => handleNav('settings')}>
            <i class="fa-solid fa-gears"></i>
            <span>Setting Profile Toko</span>
          </div>
          <div class="menu-item" onClick={backupDatabase}>
            <i class="fa-solid fa-database"></i>
            <span>Backup Database</span>
          </div>
        </nav>
        <div class="sidebar-footer">
          <div class="user-info">
            <span class="user-name">{currentUser.name}</span>
            <span class="user-role">{currentUser.role.toUpperCase()}</span>
          </div>
          <button class="logout-btn" onClick={handleLogout} title="Keluar"><i class="fa-solid fa-power-off"></i></button>
        </div>
      </aside>

      {/* MAIN CONTAINER */}
      <main class="main-content">
        <header class="top-header">
          <h1 class="page-title">{activeSection.replace(/-/g, ' ').toUpperCase()}</h1>
          <div class="date-indicator">
            <i class="fa-regular fa-calendar-days"></i> {new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}
          </div>
        </header>

        {/* --- TABS RENDERS --- */}
        {activeSection === 'dashboard' && (
          <section id="section-dashboard" class="page-section active">
            <div class="grid-container">
              <div class="recap-card sales">
                <span class="recap-title">Penjualan Hari Ini</span>
                <span class="recap-value">{formatCurrency(dailyStats.total_sales)}</span>
                <span class="recap-desc">{dailyStats.sales_count} Transaksi</span>
              </div>
              <div class="recap-card purchases">
                <span class="recap-title">Pembelian Hari Ini</span>
                <span class="recap-value">{formatCurrency(dailyStats.total_purchases)}</span>
                <span class="recap-desc">{dailyStats.purchases_count} Transaksi</span>
              </div>
              <div class="recap-card returns">
                <span class="recap-title">Retur Hari Ini</span>
                <span class="recap-value">{formatCurrency(dailyStats.returns_to_supplier + dailyStats.returns_from_customer)}</span>
                <span class="recap-desc">{dailyStats.returns_count} Transaksi</span>
              </div>
              <div class="recap-card profit">
                <span class="recap-title">Estimasi Laba Kotor</span>
                <span class="recap-value">{formatCurrency(dailyStats.gross_profit)}</span>
                <span class="recap-desc">Berdasarkan HPP Penjualan</span>
              </div>
            </div>

            <div class="table-card">
              <div class="table-header-bar">
                <div class="table-title">
                  <i class="fa-solid fa-triangle-exclamation" style={{ color: 'var(--warning)' }}></i> Peringatan Stok Rendah (&lt; 15 unit)
                </div>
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
                  <tbody>
                    {lowStockProducts.length === 0 ? (
                      <tr><td colspan="6" style={{ textAlign: 'center', color: 'var(--text-muted)' }}>Semua stok barang aman (&ge; 15 unit).</td></tr>
                    ) : (
                      lowStockProducts.map(p => (
                        <tr key={p.id}>
                          <td><code>{p.code}</code></td>
                          <td>{p.barcode}</td>
                          <td>{p.name}</td>
                          <td>{formatCurrency(p.price)}</td>
                          <td style={{ fontWeight: 700, color: p.stock === 0 ? 'var(--danger)' : 'var(--warning)' }}>{p.stock}</td>
                          <td>
                            <span class={`badge ${p.stock === 0 ? 'badge-danger' : 'badge-warning'}`}>
                              {p.stock === 0 ? 'Habis' : 'Menipis'}
                            </span>
                          </td>
                        </tr>
                      ))
                    )}
                  </tbody>
                </table>
              </div>
            </div>
          </section>
        )}

        {activeSection === 'pos' && (
          <section id="section-pos" class="page-section active">
            <div class="pos-layout">
              {/* Product list */}
              <div class="pos-products">
                <div class="pos-search-box">
                  <input
                    type="text"
                    class="form-input"
                    placeholder="Cari Barang dengan nama, kode, atau barcode..."
                    value={posSearch}
                    onChange={e => setPosSearch(e.target.value)}
                  />
                </div>
                <div class="product-grid">
                  {products.filter(p =>
                    p.name.toLowerCase().includes(posSearch.toLowerCase()) ||
                    p.code.toLowerCase().includes(posSearch.toLowerCase()) ||
                    p.barcode.toLowerCase().includes(posSearch.toLowerCase())
                  ).map(p => (
                    <div class="product-item" key={p.id} onClick={() => addToCart(p)}>
                      <div>
                        <div class="product-name">{p.name}</div>
                        <div class="product-barcode"><code>{p.code}</code> | {p.barcode}</div>
                      </div>
                      <div class="product-footer">
                        <div class="product-price">{formatCurrency(p.price)}</div>
                        <div class="product-stock" style={{ color: p.stock < 15 ? 'var(--warning)' : '', fontWeight: p.stock < 15 ? 700 : 400 }}>
                          Stok: {p.stock}
                        </div>
                      </div>
                    </div>
                  ))}
                </div>
              </div>

              {/* Cart */}
              <div class="pos-cart">
                <div class="pos-header">
                  <span style={{ fontWeight: 600 }}><i class="fa-solid fa-basket-shopping"></i> Keranjang Belanja</span>
                  <span class="badge badge-info">{posCart.reduce((s, it) => s + it.quantity, 0)} Barang</span>
                </div>
                <div class="cart-items">
                  {posCart.length === 0 ? (
                    <div style={{ textAlign: 'center', color: 'var(--text-muted)', marginTop: '100px' }}>
                      <i class="fa-solid fa-cart-flatbed-suitcase" style={{ fontSize: '40px', marginBottom: '10px' }}></i>
                      <p>Keranjang kosong. Pilih barang di sebelah kiri.</p>
                    </div>
                  ) : (
                    posCart.map((item, index) => (
                      <div class="cart-item" key={item.product_id}>
                        <div class="cart-item-info">
                          <div class="cart-item-name">{item.name}</div>
                          <div class="cart-item-price">{formatCurrency(item.price)}</div>
                        </div>
                        <div class="cart-item-qty">
                          <button class="qty-btn" onClick={() => updateCartQty(index, -1)}>-</button>
                          <span class="qty-val">{item.quantity}</span>
                          <button class="qty-btn" onClick={() => updateCartQty(index, 1)}>+</button>
                        </div>
                        <div class="cart-item-subtotal">{formatCurrency(item.subtotal)}</div>
                        <button class="cart-item-remove" onClick={() => removeFromCart(index)}>
                          <i class="fa-regular fa-trash-can"></i>
                        </button>
                      </div>
                    ))
                  )}
                </div>
                <div class="cart-summary">
                  <div class="summary-row">
                    <span>Subtotal</span>
                    <span>{formatCurrency(cartTotal)}</span>
                  </div>
                  <div class="summary-row total">
                    <span>TOTAL AKHIR</span>
                    <span>{formatCurrency(cartTotal)}</span>
                  </div>
                  <button class="btn btn-accent w-full" onClick={openCheckoutModal}>
                    <i class="fa-solid fa-money-bill-wave" style={{ marginRight: '8px' }}></i> Bayar Sekarang (F8)
                  </button>
                </div>
              </div>
            </div>
          </section>
        )}

        {activeSection === 'reprint' && (
          <section id="section-reprint" class="page-section active">
            <div class="table-card">
              <div class="table-header-bar">
                <div class="table-title">Daftar Transaksi Penjualan</div>
                <div>
                  <input
                    type="date"
                    class="form-input"
                    style={{ width: '200px' }}
                    value={reprintDate}
                    onChange={e => { setReprintDate(e.target.value); }}
                  />
                  <button class="btn btn-primary" style={{ display: 'inline-block', width: 'auto', marginLeft: '10px' }} onClick={fetchReprintSales}>Cari</button>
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
                      <th style={{ textAlign: 'center' }}>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    {reprintSales.length === 0 ? (
                      <tr><td colspan="7" style={{ textAlign: 'center', color: 'var(--text-muted)' }}>Tidak ada transaksi pada tanggal ini.</td></tr>
                    ) : (
                      reprintSales.map(sale => (
                        <tr key={sale.id}>
                          <td><code>{sale.invoice_number}</code></td>
                          <td>{new Date(sale.created_at).toLocaleString('id-ID')}</td>
                          <td>{formatCurrency(sale.total_price)}</td>
                          <td>{formatCurrency(sale.payment_amount)}</td>
                          <td>{formatCurrency(sale.change_amount)}</td>
                          <td>{sale.cashier?.name}</td>
                          <td style={{ textAlign: 'center' }}>
                            <button class="btn btn-primary" style={{ padding: '6px 12px', fontSize: '11px', width: 'auto' }} onClick={() => showReprintStruk(sale.invoice_number)}>
                              <i class="fa-solid fa-print"></i> Reprint
                            </button>
                          </td>
                        </tr>
                      ))
                    )}
                  </tbody>
                </table>
              </div>
            </div>
          </section>
        )}

        {activeSection === 'sales-detail-report' && (
          <section id="section-sales-detail-report" class="page-section active">
            <div class="table-card">
              <div class="table-header-bar">
                <div class="table-title">Laporan Penjualan Detail</div>
                <div class="flex gap-10 align-center">
                  <input type="date" class="form-input" value={reportDetailStart} onChange={e => setReportDetailStart(e.target.value)} />
                  <span>s/d</span>
                  <input type="date" class="form-input" value={reportDetailEnd} onChange={e => setReportDetailEnd(e.target.value)} />
                  <button class="btn btn-primary" onClick={loadSalesDetailReport}>Filter</button>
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
                  <tbody>
                    {reportDetailData.length === 0 ? (
                      <tr><td colspan="10" style={{ textAlign: 'center', color: 'var(--text-muted)' }}>Pilih rentang tanggal dan klik Filter.</td></tr>
                    ) : (
                      reportDetailData.map((item, idx) => (
                        <tr key={idx}>
                          <td>{new Date(item.date).toLocaleString('id-ID')}</td>
                          <td><code>{item.invoice_number}</code></td>
                          <td><code>{item.product_code}</code></td>
                          <td>{item.product_name}</td>
                          <td class="text-right">{item.quantity}</td>
                          <td class="text-right">{formatCurrency(item.hpp)}</td>
                          <td class="text-right">{formatCurrency(item.price)}</td>
                          <td class="text-right" style={{ fontWeight: 600 }}>{formatCurrency(item.subtotal)}</td>
                          <td class="text-right" style={{ color: 'var(--accent)', fontWeight: 600 }}>{formatCurrency(item.profit)}</td>
                          <td>{item.cashier}</td>
                        </tr>
                      ))
                    )}
                  </tbody>
                </table>
              </div>
              <div class="cart-summary" style={{ background: 'rgba(19, 26, 38, 0.4)' }}>
                <div class="grid-container" style={{ marginBottom: 0 }}>
                  <div class="recap-card sales" style={{ padding: '15px' }}>
                    <span class="recap-title">Total Kuantitas</span>
                    <span class="recap-value" style={{ fontSize: '18px' }}>{reportDetailSummary.total_quantity}</span>
                  </div>
                  <div class="recap-card profit" style={{ padding: '15px' }}>
                    <span class="recap-title">Total Penjualan</span>
                    <span class="recap-value" style={{ fontSize: '18px' }}>{formatCurrency(reportDetailSummary.total_sales)}</span>
                  </div>
                  <div class="recap-card" style={{ padding: '15px', background: 'rgba(16,185,129,0.1)' }}>
                    <span class="recap-title">Total Profit Kotor</span>
                    <span class="recap-value" style={{ fontSize: '18px', color: 'var(--accent)' }}>{formatCurrency(reportDetailSummary.total_profit)}</span>
                  </div>
                </div>
              </div>
            </div>
          </section>
        )}

        {activeSection === 'sales-total-report' && (
          <section id="section-sales-total-report" class="page-section active">
            <div class="table-card">
              <div class="table-header-bar">
                <div class="table-title">Laporan Penjualan Harian (Total)</div>
                <div class="flex gap-10 align-center">
                  <input type="date" class="form-input" value={reportTotalStart} onChange={e => setReportTotalStart(e.target.value)} />
                  <span>s/d</span>
                  <input type="date" class="form-input" value={reportTotalEnd} onChange={e => setReportTotalEnd(e.target.value)} />
                  <button class="btn btn-primary" onClick={loadSalesTotalReport}>Filter</button>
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
                  <tbody>
                    {reportTotalData.length === 0 ? (
                      <tr><td colspan="3" style={{ textAlign: 'center', color: 'var(--text-muted)' }}>Pilih rentang tanggal dan klik Filter.</td></tr>
                    ) : (
                      reportTotalData.map((day, idx) => (
                        <tr key={idx}>
                          <td><b>{new Date(day.date).toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}</b></td>
                          <td class="text-right">{day.transactions_count}</td>
                          <td class="text-right" style={{ fontWeight: 700, color: 'var(--accent)' }}>{formatCurrency(day.total_amount)}</td>
                        </tr>
                      ))
                    )}
                  </tbody>
                </table>
              </div>
            </div>
          </section>
        )}

        {activeSection === 'purchase-process' && (
          <section id="section-purchase-process" class="page-section active">
            <div style={{ display: 'grid', gridTemplateColumns: '1fr 2fr', gap: '20px' }}>
              <div class="table-card" style={{ padding: '20px' }}>
                <h3 class="mb-20" style={{ fontWeight: 600 }}>Data Transaksi Pembelian</h3>
                <div class="form-group">
                  <label class="form-label">Nomor Invoice Supplier</label>
                  <input type="text" class="form-input" placeholder="INV-SUP-..." value={purchaseInvoice} onChange={e => setPurchaseInvoice(e.target.value)} />
                </div>
                <div class="form-group">
                  <label class="form-label">Pilih Supplier</label>
                  <select class="form-input" value={purchaseSupplier} onChange={e => setPurchaseSupplier(e.target.value)}>
                    <option value="">-- Pilih Supplier --</option>
                    {suppliers.map(sup => (
                      <option key={sup.id} value={sup.id}>{sup.code} - {sup.name}</option>
                    ))}
                  </select>
                </div>
                <div class="form-group">
                  <label class="form-label">Cari Barang</label>
                  <select class="form-input" value="" onChange={e => addPurchaseItem(e.target.value)}>
                    <option value="">-- Tambah Barang ke list --</option>
                    {products.map(p => (
                      <option key={p.id} value={p.id}>{p.code} - {p.name}</option>
                    ))}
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
                        <th style={{ width: '120px' }}>Qty</th>
                        <th style={{ width: '160px' }}>HPP Beli (Rp)</th>
                        <th class="text-right">Subtotal</th>
                        <th style={{ textAlign: 'center', width: '60px' }}>Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      {purchaseCart.length === 0 ? (
                        <tr><td colspan="5" style={{ textAlign: 'center', color: 'var(--text-muted)' }}>Belum ada barang dipilih.</td></tr>
                      ) : (
                        purchaseCart.map((item, index) => (
                          <tr key={index}>
                            <td>{item.name}</td>
                            <td>
                              <input type="number" class="form-input" style={{ padding: '6px 10px', width: '80px' }} value={item.quantity} min="1" onChange={e => updatePurchaseItemQty(index, e.target.value)} />
                            </td>
                            <td>
                              <input type="number" class="form-input" style={{ padding: '6px 10px', width: '140px' }} value={item.hpp} min="0" onChange={e => updatePurchaseItemHpp(index, e.target.value)} />
                            </td>
                            <td class="text-right" style={{ fontWeight: 600 }}>{formatCurrency(item.subtotal)}</td>
                            <td style={{ textAlign: 'center' }}>
                              <button class="cart-item-remove" onClick={() => removePurchaseItem(index)}><i class="fa-regular fa-trash-can"></i></button>
                            </td>
                          </tr>
                        ))
                      )}
                    </tbody>
                  </table>
                </div>
                <div class="cart-summary">
                  <div class="summary-row total">
                    <span>TOTAL BELI</span>
                    <span>{formatCurrency(purchaseTotal)}</span>
                  </div>
                  <button class="btn btn-accent" onClick={submitPurchase}>Simpan Pembelian</button>
                </div>
              </div>
            </div>
          </section>
        )}

        {activeSection === 'purchase-report' && (
          <section id="section-purchase-report" class="page-section active">
            <div class="table-card">
              <div class="table-header-bar">
                <div class="table-title">Laporan Barang Masuk (Pembelian)</div>
                <div class="flex gap-10 align-center">
                  <input type="date" class="form-input" value={purchaseReportStart} onChange={e => setPurchaseReportStart(e.target.value)} />
                  <span>s/d</span>
                  <input type="date" class="form-input" value={purchaseReportEnd} onChange={e => setPurchaseReportEnd(e.target.value)} />
                  <button class="btn btn-primary" onClick={fetchPurchaseReport}>Filter</button>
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
                      <th style={{ textAlign: 'center' }}>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    {purchaseReports.length === 0 ? (
                      <tr><td colspan="6" style={{ textAlign: 'center', color: 'var(--text-muted)' }}>Tidak ada data pembelian.</td></tr>
                    ) : (
                      purchaseReports.map(p => (
                        <tr key={p.id}>
                          <td>{new Date(p.created_at).toLocaleString('id-ID')}</td>
                          <td><code>{p.invoice_number}</code></td>
                          <td>{p.supplier?.name}</td>
                          <td class="text-right" style={{ fontWeight: 700, color: 'var(--warning)' }}>{formatCurrency(p.total_price)}</td>
                          <td>{p.user?.name}</td>
                          <td style={{ textAlign: 'center' }}>
                            <div class="flex gap-10" style={{ justifyContent: 'center' }}>
                              <button class="btn btn-primary" style={{ padding: '6px 12px', fontSize: '11px', width: 'auto' }} onClick={() => showPurchaseDetails(p.id)}>
                                <i class="fa-solid fa-magnifying-glass"></i> Detail
                              </button>
                              <button class="btn btn-danger" style={{ padding: '6px 12px', fontSize: '11px', width: 'auto' }} onClick={() => deletePurchase(p.id)}>
                                <i class="fa-regular fa-trash-can"></i> Hapus
                              </button>
                            </div>
                          </td>
                        </tr>
                      ))
                    )}
                  </tbody>
                </table>
              </div>
            </div>
          </section>
        )}

        {activeSection === 'return-process' && (
          <section id="section-return-process" class="page-section active">
            <div style={{ display: 'grid', gridTemplateColumns: '1fr 2fr', gap: '20px' }}>
              <div class="table-card" style={{ padding: '20px' }}>
                <h3 class="mb-20" style={{ fontWeight: 600 }}>Jenis Retur</h3>
                <div class="form-group">
                  <label class="form-label">Tipe Retur</label>
                  <select class="form-input" value={returnType} onChange={e => setReturnType(e.target.value)}>
                    <option value="to_supplier">Retur ke Supplier (Stok Berkurang)</option>
                    <option value="from_customer">Retur dari Pelanggan (Stok Bertambah)</option>
                  </select>
                </div>
                {returnType === 'to_supplier' ? (
                  <div class="form-group">
                    <label class="form-label">Supplier Penerima</label>
                    <select class="form-input" value={returnSupplier} onChange={e => setReturnSupplier(e.target.value)}>
                      <option value="">-- Pilih Supplier --</option>
                      {suppliers.map(sup => (
                        <option key={sup.id} value={sup.id}>{sup.code} - {sup.name}</option>
                      ))}
                    </select>
                  </div>
                ) : (
                  <div class="form-group">
                    <label class="form-label">Invoice Penjualan Terkait</label>
                    <input type="text" class="form-input" placeholder="INV-..." value={returnSaleInvoice} onChange={e => setReturnSaleInvoice(e.target.value)} />
                  </div>
                )}
                <div class="form-group">
                  <label class="form-label">Pilih Barang</label>
                  <select class="form-input" value="" onChange={e => addReturnItem(e.target.value)}>
                    <option value="">-- Pilih Barang --</option>
                    {products.map(p => (
                      <option key={p.id} value={p.id}>{p.code} - {p.name}</option>
                    ))}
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
                        <th style={{ width: '120px' }}>Qty</th>
                        <th style={{ width: '160px' }}>Nilai Barang (Rp)</th>
                        <th class="text-right">Subtotal</th>
                        <th style={{ textAlign: 'center', width: '60px' }}>Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      {returnCart.length === 0 ? (
                        <tr><td colspan="5" style={{ textAlign: 'center', color: 'var(--text-muted)' }}>Belum ada barang dipilih.</td></tr>
                      ) : (
                        returnCart.map((item, index) => (
                          <tr key={index}>
                            <td>{item.name}</td>
                            <td>
                              <input type="number" class="form-input" style={{ padding: '6px 10px', width: '80px' }} value={item.quantity} min="1" onChange={e => updateReturnItemQty(index, e.target.value)} />
                            </td>
                            <td>
                              <input type="number" class="form-input" style={{ padding: '6px 10px', width: '140px' }} value={item.price} min="0" onChange={e => updateReturnItemPrice(index, e.target.value)} />
                            </td>
                            <td class="text-right" style={{ fontWeight: 600 }}>{formatCurrency(item.subtotal)}</td>
                            <td style={{ textAlign: 'center' }}>
                              <button class="cart-item-remove" onClick={() => removeReturnItem(index)}><i class="fa-regular fa-trash-can"></i></button>
                            </td>
                          </tr>
                        ))
                      )}
                    </tbody>
                  </table>
                </div>
                <div class="cart-summary">
                  <div class="summary-row total">
                    <span>TOTAL RETUR</span>
                    <span>{formatCurrency(returnTotal)}</span>
                  </div>
                  <button class="btn btn-accent" onClick={submitReturn}>Simpan Retur</button>
                </div>
              </div>
            </div>
          </section>
        )}

        {activeSection === 'return-report' && (
          <section id="section-return-report" class="page-section active">
            <div class="table-card">
              <div class="table-header-bar">
                <div class="table-title">Laporan Barang Retur</div>
                <div class="flex gap-10 align-center">
                  <input type="date" class="form-input" value={returnReportStart} onChange={e => setReturnReportStart(e.target.value)} />
                  <span>s/d</span>
                  <input type="date" class="form-input" value={returnReportEnd} onChange={e => setReturnReportEnd(e.target.value)} />
                  <button class="btn btn-primary" onClick={fetchReturnReport}>Filter</button>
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
                      <th style={{ textAlign: 'center' }}>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    {returnReports.length === 0 ? (
                      <tr><td colspan="7" style={{ textAlign: 'center', color: 'var(--text-muted)' }}>Tidak ada data retur.</td></tr>
                    ) : (
                      returnReports.map(r => (
                        <tr key={r.id}>
                          <td>{new Date(r.created_at).toLocaleString('id-ID')}</td>
                          <td><code>{r.return_number}</code></td>
                          <td>
                            <span class={`badge ${r.type === 'to_supplier' ? 'badge-danger' : 'badge-success'}`}>
                              {r.type === 'to_supplier' ? 'Ke Supplier' : 'Dari Customer'}
                            </span>
                          </td>
                          <td>{r.type === 'to_supplier' ? r.supplier?.name : r.sale?.invoice_number}</td>
                          <td class="text-right" style={{ fontWeight: 700, color: 'var(--danger)' }}>{formatCurrency(r.total_price)}</td>
                          <td>{r.user?.name}</td>
                          <td style={{ textAlign: 'center' }}>
                            <div class="flex gap-10" style={{ justifyContent: 'center' }}>
                              <button class="btn btn-primary" style={{ padding: '6px 12px', fontSize: '11px', width: 'auto' }} onClick={() => showReturnDetails(r.id)}>
                                <i class="fa-solid fa-magnifying-glass"></i> Detail
                              </button>
                              <button class="btn btn-danger" style={{ padding: '6px 12px', fontSize: '11px', width: 'auto' }} onClick={() => deleteReturn(r.id)}>
                                <i class="fa-regular fa-trash-can"></i> Hapus
                              </button>
                            </div>
                          </td>
                        </tr>
                      ))
                    )}
                  </tbody>
                </table>
              </div>
            </div>
          </section>
        )}

        {activeSection === 'master-products' && (
          <section id="section-master-products" class="page-section active">
            <div style={{ display: 'grid', gridTemplateColumns: '1fr 2fr', gap: '20px' }}>
              <div class="table-card" style={{ padding: '20px' }}>
                <h3 class="mb-20" style={{ fontWeight: 600 }}>{productForm.id ? 'Edit Produk' : 'Tambah Produk Baru'}</h3>
                <form onSubmit={handleProductCrudSubmit}>
                  <div class="form-group">
                    <label class="form-label">Kode Produk</label>
                    <input type="text" class="form-input" placeholder="PRD00001" value={productForm.code} onChange={e => setProductForm({ ...productForm, code: e.target.value })} required />
                  </div>
                  <div class="form-group">
                    <label class="form-label">Barcode Barang</label>
                    <input type="text" class="form-input" placeholder="899..." value={productForm.barcode} onChange={e => setProductForm({ ...productForm, barcode: e.target.value })} required />
                  </div>
                  <div class="form-group">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" class="form-input" placeholder="Nama..." value={productForm.name} onChange={e => setProductForm({ ...productForm, name: e.target.value })} required />
                  </div>
                  <div class="form-group">
                    <label class="form-label">Supplier Utama</label>
                    <select class="form-input" value={productForm.supplier_id} onChange={e => setProductForm({ ...productForm, supplier_id: e.target.value })}>
                      <option value="">-- Pilih Supplier --</option>
                      {suppliers.map(sup => (
                        <option key={sup.id} value={sup.id}>{sup.code} - {sup.name}</option>
                      ))}
                    </select>
                  </div>
                  <div class="form-group">
                    <label class="form-label">Harga Pokok (HPP)</label>
                    <input type="number" class="form-input" placeholder="3000" value={productForm.hpp} onChange={e => setProductForm({ ...productForm, hpp: e.target.value })} required />
                  </div>
                  <div class="form-group">
                    <label class="form-label">Harga Jual Ritel</label>
                    <input type="number" class="form-input" placeholder="4000" value={productForm.price} onChange={e => setProductForm({ ...productForm, price: e.target.value })} required />
                  </div>
                  <div class="form-group">
                    <label class="form-label">{productForm.id ? 'Stok Sekarang' : 'Stok Awal'}</label>
                    <input type="number" class="form-input" placeholder="100" value={productForm.stock} onChange={e => setProductForm({ ...productForm, stock: e.target.value })} />
                  </div>
                  <div class="flex gap-10">
                    <button type="submit" class="btn btn-accent">Simpan</button>
                    <button type="button" class="btn btn-danger" onClick={resetProductForm}>Batal</button>
                  </div>
                </form>
              </div>

              <div class="table-card">
                <div class="table-header-bar">
                  <div class="table-title">Daftar Barang (Master File)</div>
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
                        <th style={{ textAlign: 'center' }}>Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      {products.map(p => (
                        <tr key={p.id}>
                          <td><code>{p.code}</code></td>
                          <td>{p.barcode}</td>
                          <td><b>{p.name}</b><br/><small style={{ color: 'var(--text-secondary)' }}>{p.supplier?.name || 'No Supplier'}</small></td>
                          <td>{formatCurrency(p.hpp)}</td>
                          <td>{formatCurrency(p.price)}</td>
                          <td style={{ fontWeight: 700, color: p.stock < 15 ? 'var(--warning)' : 'var(--accent)' }}>{p.stock}</td>
                          <td style={{ textAlign: 'center' }}>
                            <div class="flex gap-10" style={{ justifyContent: 'center' }}>
                              <button class="btn btn-accent" style={{ padding: '4px 8px', width: 'auto', fontSize: '11px' }} onClick={() => editProduct(p)}>Edit</button>
                              <button class="btn btn-danger" style={{ padding: '4px 8px', width: 'auto', fontSize: '11px' }} onClick={() => deleteProduct(p.id)}>Hapus</button>
                            </div>
                          </td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </section>
        )}

        {activeSection === 'master-suppliers' && (
          <section id="section-master-suppliers" class="page-section active">
            <div style={{ display: 'grid', gridTemplateColumns: '1fr 2fr', gap: '20px' }}>
              <div class="table-card" style={{ padding: '20px' }}>
                <h3 class="mb-20" style={{ fontWeight: 600 }}>{supplierForm.id ? 'Edit Supplier' : 'Tambah Supplier'}</h3>
                <form onSubmit={handleSupplierCrudSubmit}>
                  <div class="form-group">
                    <label class="form-label">Kode Supplier (5 Karakter)</label>
                    <input type="text" class="form-input" placeholder="SUP01" maxLength={5} value={supplierForm.code} onChange={e => setSupplierForm({ ...supplierForm, code: e.target.value })} required />
                  </div>
                  <div class="form-group">
                    <label class="form-label">Nama Supplier</label>
                    <input type="text" class="form-input" placeholder="PT..." value={supplierForm.name} onChange={e => setSupplierForm({ ...supplierForm, name: e.target.value })} required />
                  </div>
                  <div class="form-group">
                    <label class="form-label">Telepon</label>
                    <input type="text" class="form-input" placeholder="021-..." value={supplierForm.phone} onChange={e => setSupplierForm({ ...supplierForm, phone: e.target.value })} />
                  </div>
                  <div class="form-group">
                    <label class="form-label">Alamat</label>
                    <textarea class="form-input" rows="3" placeholder="Alamat..." value={supplierForm.address} onChange={e => setSupplierForm({ ...supplierForm, address: e.target.value })}></textarea>
                  </div>
                  <div class="flex gap-10">
                    <button type="submit" class="btn btn-accent">Simpan</button>
                    <button type="button" class="btn btn-danger" onClick={resetSupplierForm}>Batal</button>
                  </div>
                </form>
              </div>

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
                        <th style={{ textAlign: 'center' }}>Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      {suppliers.map(s => (
                        <tr key={s.id}>
                          <td><code>{s.code}</code></td>
                          <td><b>{s.name}</b></td>
                          <td>{s.phone || '-'}</td>
                          <td>{s.address || '-'}</td>
                          <td style={{ textAlign: 'center' }}>
                            <div class="flex gap-10" style={{ justifyContent: 'center' }}>
                              <button class="btn btn-accent" style={{ padding: '4px 8px', width: 'auto', fontSize: '11px' }} onClick={() => editSupplier(s)}>Edit</button>
                              <button class="btn btn-danger" style={{ padding: '4px 8px', width: 'auto', fontSize: '11px' }} onClick={() => deleteSupplier(s.id)}>Hapus</button>
                            </div>
                          </td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </section>
        )}

        {activeSection === 'master-users' && (
          <section id="section-master-users" class="page-section active">
            <div class="table-card" style={{ maxWidth: '800px', margin: '0 auto' }}>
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
                  <tbody>
                    {users.map(u => (
                      <tr key={u.id}>
                        <td><b>{u.name}</b></td>
                        <td><code>{u.username}</code></td>
                        <td>{u.email || '-'}</td>
                        <td><span class={`badge ${u.role === 'admin' ? 'badge-info' : 'badge-success'}`}>{u.role.toUpperCase()}</span></td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            </div>
          </section>
        )}

        {activeSection === 'settings' && (
          <section id="section-settings" class="page-section active">
            <div class="table-card" style={{ maxWidth: '600px', margin: '0 auto', padding: '30px' }}>
              <h3 class="mb-20" style={{ fontWeight: 600 }}><i class="fa-solid fa-store"></i> Atur Profil Struk & Toko</h3>
              {settingsSuccess && (
                <div class="badge badge-success w-full mb-20" style={{ padding: '10px', justifyContent: 'center' }}>
                  {settingsSuccess}
                </div>
              )}
              <form onSubmit={handleSettingsSubmit}>
                <div class="form-group">
                  <label class="form-label">Nama Toko</label>
                  <input type="text" class="form-input" value={storeProfile.name} onChange={e => setStoreProfile({ ...storeProfile, name: e.target.value })} required />
                </div>
                <div class="form-group">
                  <label class="form-label">Alamat Toko</label>
                  <textarea class="form-input" rows="2" value={storeProfile.address} onChange={e => setStoreProfile({ ...storeProfile, address: e.target.value })} required></textarea>
                </div>
                <div class="form-group">
                  <label class="form-label">Nomor Telepon Toko</label>
                  <input type="text" class="form-input" value={storeProfile.phone} onChange={e => setStoreProfile({ ...storeProfile, phone: e.target.value })} required />
                </div>
                <div class="form-group">
                  <label class="form-label">Header Struk Belanja</label>
                  <textarea class="form-input" rows="3" value={storeProfile.receipt_header} onChange={e => setStoreProfile({ ...storeProfile, receipt_header: e.target.value })}></textarea>
                </div>
                <div class="form-group">
                  <label class="form-label">Footer Struk Belanja</label>
                  <textarea class="form-input" rows="3" value={storeProfile.receipt_footer} onChange={e => setStoreProfile({ ...storeProfile, receipt_footer: e.target.value })}></textarea>
                </div>
                <button type="submit" class="btn btn-accent w-full">Simpan Konfigurasi</button>
              </form>
            </div>
          </section>
        )}
      </main>

      {/* --- CHECKOUT MODAL --- */}
      {showCheckoutModal && (
        <div class="modal" style={{ display: 'flex' }}>
          <div class="modal-content">
            <div class="modal-header">
              <h3 class="modal-title">Selesaikan Pembayaran</h3>
              <span class="close-btn" onClick={() => setShowCheckoutModal(false)}>&times;</span>
            </div>
            <div class="form-group">
              <label class="form-label">Total Belanja</label>
              <div style={{ fontSize: '24px', fontWeight: 700, color: 'var(--accent)' }}>{formatCurrency(cartTotal)}</div>
            </div>
            <div class="form-group">
              <label class="form-label">Jumlah Uang Pembayaran (Rp)</label>
              <input
                type="number"
                class="form-input"
                style={{ fontSize: '18px', fontWeight: 700 }}
                placeholder="50000"
                value={checkoutPayAmount}
                onChange={e => handlePayAmountChange(e.target.value)}
                onKeyDown={e => e.key === 'Enter' && executeCheckout()}
                autoFocus
              />
            </div>
            <div class="form-group">
              <label class="form-label">Uang Kembalian</label>
              <div style={{ fontSize: '24px', fontWeight: 700, color: 'var(--warning)' }}>
                {checkoutChange >= 0 ? formatCurrency(checkoutChange) : 'Uang Kurang!'}
              </div>
            </div>
            <button class="btn btn-accent w-full" onClick={executeCheckout} disabled={loading}>
              {loading ? 'Menyimpan...' : 'Cetak Struk & Simpan (Enter)'}
            </button>
          </div>
        </div>
      )}

      {/* --- REPRINT / RECEIPT MODAL --- */}
      {showReceiptModal && selectedReceipt && (
        <div class="modal" style={{ display: 'flex' }}>
          <div class="modal-content" style={{ maxWidth: '400px', maxHeight: '90vh', overflowY: 'auto' }}>
            <div class="modal-header" style={{ borderBottom: '1px solid var(--glass-border)', paddingBottom: '10px' }}>
              <h3 class="modal-title">Struk Transaksi</h3>
              <span class="close-btn" onClick={() => setShowReceiptModal(false)}>&times;</span>
            </div>
            <div ref={printAreaRef}>
              <div class="receipt-paper">
                <div class="receipt-header-text">
                  {selectedReceipt.store_profile?.receipt_header || `${selectedReceipt.store_profile?.name}\n${selectedReceipt.store_profile?.address}\nTelp: ${selectedReceipt.store_profile?.phone}`}
                </div>
                <div class="receipt-divider"></div>
                <div class="receipt-row">
                  <div>Invoice:</div>
                  <div><b>{selectedReceipt.sale.invoice_number}</b></div>
                </div>
                <div class="receipt-row">
                  <div>Tanggal:</div>
                  <div>{new Date(selectedReceipt.sale.created_at).toLocaleString('id-ID')}</div>
                </div>
                <div class="receipt-row">
                  <div>Kasir:</div>
                  <div>{selectedReceipt.sale.cashier?.name || 'System'}</div>
                </div>
                <div class="receipt-divider"></div>
                {selectedReceipt.sale.details.map(item => (
                  <div key={item.id}>
                    <div class="receipt-row receipt-item-row">
                      <div>{item.product?.name || 'Deleted'}</div>
                    </div>
                    <div class="receipt-row" style={{ color: '#555', marginBottom: '4px', paddingLeft: '10px' }}>
                      <div>{item.quantity} x {formatCurrency(item.price)}</div>
                      <div>{formatCurrency(item.subtotal)}</div>
                    </div>
                  </div>
                ))}
                <div class="receipt-divider"></div>
                <div class="receipt-row" style={{ fontWeight: 'bold' }}>
                  <div>TOTAL:</div>
                  <div>{formatCurrency(selectedReceipt.sale.total_price)}</div>
                </div>
                <div class="receipt-row">
                  <div>Bayar:</div>
                  <div>{formatCurrency(selectedReceipt.sale.payment_amount)}</div>
                </div>
                <div class="receipt-row">
                  <div>Kembali:</div>
                  <div>{formatCurrency(selectedReceipt.sale.change_amount)}</div>
                </div>
                <div class="receipt-divider"></div>
                <div class="receipt-footer-text">
                  {selectedReceipt.store_profile?.receipt_footer || 'Terima Kasih'}
                </div>
              </div>
            </div>
            <div style={{ marginTop: '20px' }} class="flex gap-10">
              <button class="btn btn-primary w-full" onClick={printReceiptPhysical}><i class="fa-solid fa-print"></i> Cetak Struk</button>
              <button class="btn btn-danger" onClick={() => setShowReceiptModal(false)}>Tutup</button>
            </div>
          </div>
        </div>
      )}

      {/* --- PROCESS DETAIL MODAL (BELI / RETUR DETAIL) --- */}
      {showProcessDetailModal && processDetail && (
        <div class="modal" style={{ display: 'flex' }}>
          <div class="modal-content">
            <div class="modal-header">
              <h3 class="modal-title">
                {processDetailType === 'purchase' ? 'Detail Pembelian / Barang Masuk' : 'Detail Retur Barang'}
              </h3>
              <span class="close-btn" onClick={() => setShowProcessDetailModal(false)}>&times;</span>
            </div>
            <div style={{ fontSize: '13px', color: 'var(--text-secondary)', marginBottom: '15px' }}>
              {processDetailType === 'purchase' ? (
                <>
                  No Invoice: <b>{processDetail.invoice_number}</b><br />
                  Supplier: <b>{processDetail.supplier?.name}</b><br />
                  Tanggal Rekam: <b>{new Date(processDetail.created_at).toLocaleString('id-ID')}</b><br />
                  Petugas: <b>{processDetail.user?.name || 'System'}</b>
                </>
              ) : (
                <>
                  No Retur: <b>{processDetail.return_number}</b><br />
                  Tipe: <b>{processDetail.type === 'to_supplier' ? `Ke Supplier (${processDetail.supplier?.name})` : `Dari Customer (${processDetail.sale?.invoice_number})`}</b><br />
                  Tanggal Rekam: <b>{new Date(processDetail.created_at).toLocaleString('id-ID')}</b><br />
                  Petugas: <b>{processDetail.user?.name || 'System'}</b>
                </>
              )}
            </div>
            <div class="table-wrapper mb-20">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Barang</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">
                      {processDetailType === 'purchase' ? 'Harga Beli (HPP)' : 'Nilai Retur'}
                    </th>
                    <th class="text-right">Subtotal</th>
                  </tr>
                </thead>
                <tbody>
                  {processDetail.details.map(item => (
                    <tr key={item.id}>
                      <td>{item.product?.name || 'Deleted Product'}</td>
                      <td class="text-right">{item.quantity}</td>
                      <td class="text-right">
                        {formatCurrency(processDetailType === 'purchase' ? item.hpp : item.price)}
                      </td>
                      <td class="text-right" style={{ fontWeight: 600 }}>{formatCurrency(item.subtotal)}</td>
                    </tr>
                  ))}
                  <tr style={{ fontWeight: 'bold', borderTop: '1px solid var(--glass-border)' }}>
                    <td colspan="3">TOTAL AKHIR:</td>
                    <td class="text-right" style={{ color: processDetailType === 'purchase' ? 'var(--warning)' : 'var(--danger)' }}>
                      {formatCurrency(processDetail.total_price)}
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <button class="btn btn-danger w-full" onClick={() => setShowProcessDetailModal(false)}>Tutup</button>
          </div>
        </div>
      )}
    </div>
  );
}

export default App;
