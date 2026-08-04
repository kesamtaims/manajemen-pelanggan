<?php
require_once 'includes/config.php';
requireLogin();
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= APP_NAME ?></title>
<style>
  :root {
    --primary: #7c3aed;
    --primary-dark: #5b21b6;
    --primary-light: #ede9fe;
    --success: #059669;
    --danger: #dc2626;
    --warning: #d97706;
    --info: #0284c7;
    --bg: #f5f3ff;
    --card: #ffffff;
    --text: #1e1b4b;
    --muted: #6b7280;
    --border: #e5e7eb;
    --sidebar-w: 250px;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Segoe UI', sans-serif; background: var(--bg); color: var(--text); display: flex; min-height: 100vh; }

  /* SIDEBAR */
  .sidebar {
    width: var(--sidebar-w); background: linear-gradient(160deg, #1e1b4b 0%, #312e81 100%);
    color: #fff; position: fixed; top: 0; left: 0; height: 100vh; overflow-y: auto;
    display: flex; flex-direction: column; z-index: 100;
  }
  .sidebar-logo { padding: 20px 16px; border-bottom: 1px solid rgba(255,255,255,.1); }
  .sidebar-logo h2 { font-size: 14px; font-weight: 800; color: #a78bfa; }
  .sidebar-logo p { font-size: 11px; color: rgba(255,255,255,.5); margin-top: 2px; }
  .nav-section { padding: 14px 16px 4px; font-size: 10px; color: rgba(255,255,255,.4); text-transform: uppercase; letter-spacing: 1.2px; }
  .nav-item {
    display: flex; align-items: center; gap: 10px; padding: 10px 16px;
    color: rgba(255,255,255,.7); cursor: pointer; transition: all .2s; font-size: 14px;
    border-left: 3px solid transparent; border-radius: 0;
  }
  .nav-item:hover { background: rgba(255,255,255,.08); color: #fff; }
  .nav-item.active { background: rgba(167,139,250,.2); color: #a78bfa; border-left-color: #a78bfa; }
  .nav-icon { font-size: 16px; width: 20px; text-align: center; }

  /* MAIN */
  .main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; }
  .topbar { background: var(--card); border-bottom: 1px solid var(--border); padding: 12px 24px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 50; }
  .topbar h1 { font-size: 18px; font-weight: 700; color: var(--text); }
  .badge-user { background: var(--primary); color: #fff; border-radius: 50%; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; }
  .content { padding: 24px; flex: 1; }
  .page { display: none; }
  .page.active { display: block; }

  /* STATS */
  .grid-5 { display: grid; grid-template-columns: repeat(5,1fr); gap: 14px; margin-bottom: 24px; }
  .stat-card { background: var(--card); border-radius: 12px; padding: 16px 18px; border: 1px solid var(--border); position: relative; overflow: hidden; }
  .stat-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; }
  .stat-purple::before { background: var(--primary); }
  .stat-green::before { background: var(--success); }
  .stat-blue::before { background: var(--info); }
  .stat-orange::before { background: var(--warning); }
  .stat-red::before { background: var(--danger); }
  .stat-icon { font-size: 24px; margin-bottom: 8px; }
  .stat-label { font-size: 11px; color: var(--muted); text-transform: uppercase; letter-spacing: .5px; }
  .stat-value { font-size: 20px; font-weight: 800; margin: 4px 0 2px; }
  .stat-sub { font-size: 11px; color: var(--muted); }

  /* TABLE */
  .card { background: var(--card); border-radius: 12px; border: 1px solid var(--border); padding: 20px; }
  .table-wrap { overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; font-size: 13px; }
  th { background: #f9fafb; padding: 10px 14px; text-align: left; font-weight: 600; color: var(--muted); border-bottom: 2px solid var(--border); font-size: 11px; text-transform: uppercase; letter-spacing: .5px; }
  td { padding: 11px 14px; border-bottom: 1px solid #f3f4f6; vertical-align: middle; }
  tr:last-child td { border-bottom: none; }
  tr:hover td { background: #faf5ff; }

  /* BADGES */
  .badge { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }
  .badge-purple { background: var(--primary-light); color: var(--primary-dark); }
  .badge-green { background: #d1fae5; color: #065f46; }
  .badge-red { background: #fee2e2; color: #991b1b; }
  .badge-yellow { background: #fef3c7; color: #92400e; }
  .badge-blue { background: #dbeafe; color: #1e40af; }
  .badge-gray { background: #f3f4f6; color: #374151; }
  .badge-gold { background: #fef9c3; color: #a16207; border: 1px solid #fde047; }

  /* BUTTONS */
  .btn { padding: 8px 16px; border-radius: 8px; border: none; cursor: pointer; font-size: 13px; font-weight: 600; transition: .2s; display: inline-flex; align-items: center; gap: 6px; }
  .btn-primary { background: var(--primary); color: #fff; }
  .btn-primary:hover { background: var(--primary-dark); }
  .btn-success { background: var(--success); color: #fff; }
  .btn-danger { background: var(--danger); color: #fff; }
  .btn-info { background: var(--info); color: #fff; }
  .btn-sm { padding: 4px 10px; font-size: 12px; border-radius: 6px; }
  .btn-outline { background: transparent; border: 1px solid var(--border); color: var(--text); }
  .btn-outline:hover { background: var(--bg); }

  /* FORM */
  .form-group { margin-bottom: 14px; }
  label { display: block; font-size: 12px; font-weight: 700; margin-bottom: 5px; color: var(--text); text-transform: uppercase; letter-spacing: .4px; }
  input, select, textarea { width: 100%; padding: 9px 12px; border: 1.5px solid var(--border); border-radius: 8px; font-size: 14px; transition: .2s; background: #fff; color: var(--text); }
  input:focus, select:focus, textarea:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(124,58,237,.15); }
  .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
  .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; }

  /* MODAL */
  .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.5); z-index: 200; align-items: center; justify-content: center; }
  .modal-overlay.open { display: flex; }
  .modal { background: #fff; border-radius: 14px; width: 90%; max-width: 680px; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,.2); }
  .modal-lg { max-width: 820px; }
  .modal-header { padding: 18px 22px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; background: linear-gradient(135deg,#ede9fe,#fff); }
  .modal-header h3 { font-size: 16px; font-weight: 800; color: var(--primary-dark); }
  .modal-close { background: none; border: none; font-size: 20px; cursor: pointer; color: var(--muted); }
  .modal-body { padding: 22px; }
  .modal-footer { padding: 16px 22px; border-top: 1px solid var(--border); display: flex; justify-content: flex-end; gap: 10px; background: #fafafa; }

  /* TOOLBAR */
  .toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 10px; }
  .toolbar-left { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
  .search-input { padding: 8px 12px; border: 1.5px solid var(--border); border-radius: 8px; font-size: 13px; width: 220px; }
  .search-input:focus { outline: none; border-color: var(--primary); }

  .section-title { font-size: 14px; font-weight: 800; margin-bottom: 14px; padding-bottom: 8px; border-bottom: 2px solid var(--primary-light); color: var(--primary-dark); }
  .empty-state { text-align: center; padding: 40px; color: var(--muted); }
  .empty-icon { font-size: 48px; margin-bottom: 12px; }

  /* ITEM ROW */
  .item-row-trx { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr auto; gap: 8px; align-items: center; margin-bottom: 8px; background: #faf5ff; padding: 10px; border-radius: 8px; }
  .item-subtotal { font-weight: 800; color: var(--primary); font-size: 13px; text-align: right; }

  /* AVATAR */
  .avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--primary); color: #fff; display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px; }
  .avatar-sm { width: 28px; height: 28px; font-size: 11px; }

  /* POIN */
  .poin-badge { display: inline-flex; align-items: center; gap: 4px; background: linear-gradient(135deg,#fbbf24,#f59e0b); color: #fff; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }

  /* TIER COLORS */
  .tier-vip { background: linear-gradient(135deg,#fef9c3,#fde047); color: #a16207; border: 1px solid #fde047; }
  .tier-premium { background: linear-gradient(135deg,#e0e7ff,#c7d2fe); color: #3730a3; border: 1px solid #a5b4fc; }
  .tier-reguler { background: #f3f4f6; color: #374151; border: 1px solid #d1d5db; }

  .info-row { display: flex; gap: 8px; margin-bottom: 8px; font-size: 13px; }
  .info-label { color: var(--muted); width: 120px; flex-shrink: 0; }
  .info-value { font-weight: 600; }

  /* HAMBURGER (mobile only) */
  .hamburger-btn {
    display: none; background: none; border: none; cursor: pointer; padding: 6px;
    color: var(--text); font-size: 20px; line-height: 1; margin-right: 6px;
  }
  .sidebar-overlay {
    display: none; position: fixed; inset: 0; background: rgba(0,0,0,.5); z-index: 90;
  }
  .sidebar-overlay.open { display: block; }
  .sidebar-close { display: none; background: none; border: none; color: #fff; font-size: 20px; cursor: pointer; }

  /* ===================== RESPONSIVE / MOBILE ===================== */
  @media (max-width: 900px) {
    .grid-5 { grid-template-columns: repeat(2, 1fr); }
    .grid-3 { grid-template-columns: 1fr; }
    .grid-2 { grid-template-columns: 1fr; }
  }

  @media (max-width: 768px) {
    .hamburger-btn { display: inline-block; }

    .sidebar {
      transform: translateX(-100%);
      transition: transform .25s ease;
      width: 240px;
    }
    .sidebar.open { transform: translateX(0); box-shadow: 0 0 30px rgba(0,0,0,.3); }
    .sidebar-close { display: block; }
    .sidebar-logo { display: flex; align-items: center; justify-content: space-between; }

    .main { margin-left: 0; }

    .topbar { padding: 10px 14px; flex-wrap: wrap; gap: 8px; }
    .topbar h1 { font-size: 16px; }
    .topbar > div[style] { gap: 8px !important; }
    .topbar .badge-user + div { display: none; } /* sembunyikan nama/role, sisakan avatar */
    .topbar span[style*="color:var(--muted)"] { display: none; } /* sembunyikan tanggal di layar sempit */

    .content { padding: 14px; }

    .grid-5 { grid-template-columns: repeat(2, 1fr); gap: 10px; }
    .stat-card { padding: 12px 14px; }
    .stat-value { font-size: 17px; }

    div[style*="grid-template-columns:1.4fr 1fr"],
    div[style*="grid-template-columns:1fr 1fr"] { grid-template-columns: 1fr !important; }

    #lap-summary { grid-template-columns: repeat(2, 1fr) !important; }

    .toolbar { flex-direction: column; align-items: stretch; }
    .toolbar-left { flex-direction: column; align-items: stretch; }
    .search-input { width: 100%; }

    .card { padding: 14px; }
    table { font-size: 12px; }
    th, td { padding: 8px 10px; }

    .modal { width: 94%; max-width: 94%; }
    .modal-body { padding: 16px; }
    .modal-header { padding: 14px 16px; }
    .modal-footer { padding: 12px 16px; flex-wrap: wrap; }
    .modal-footer .btn { flex: 1; justify-content: center; }

    .item-row-trx { grid-template-columns: 1fr 1fr; grid-template-areas: "produk produk" "jumlah harga" "diskon subtotal" "hapus hapus"; }

    .grid-2, .grid-3 { gap: 10px; }

    /* ===== TABEL -> KARTU DI MOBILE ===== */
    .table-wrap { overflow-x: visible; }
    .table-wrap table thead { display: none; }
    .table-wrap table, .table-wrap table tbody, .table-wrap table tr, .table-wrap table td { display: block; width: 100%; }
    .table-wrap table tr {
      background: #fff; border: 1px solid var(--border); border-radius: 10px;
      margin-bottom: 12px; padding: 6px 12px; overflow: hidden;
    }
    .table-wrap table tr:hover td { background: transparent; }
    .table-wrap table td {
      display: flex; justify-content: space-between; align-items: center; gap: 12px;
      padding: 9px 0; border-bottom: 1px dashed var(--border); text-align: right;
    }
    .table-wrap table td:last-child { border-bottom: none; }
    .table-wrap table td::before {
      content: attr(data-label); font-weight: 700; font-size: 10.5px; color: var(--muted);
      text-transform: uppercase; letter-spacing: .4px; text-align: left; flex-shrink: 0;
    }
    .table-wrap table td[data-label="Aksi"] { justify-content: flex-end; flex-wrap: wrap; gap: 6px; }
    .table-wrap table td[data-label="Aksi"]::before { display: none; }
  }

  @media (max-width: 480px) {
    .grid-5 { grid-template-columns: 1fr; }
    #lap-summary { grid-template-columns: 1fr !important; }
    .btn { padding: 8px 12px; font-size: 12px; }
    .section-title button.btn { float: none !important; display: block; margin-top: 8px; width: 100%; }
  }
</style>
</head>
<body>

<!-- OVERLAY (mobile) -->
<div class="sidebar-overlay" id="sidebar-overlay" onclick="toggleSidebar(false)"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <div>
      <h2>👥 <?= APP_NAME ?></h2>
      <p>v<?= APP_VERSION ?></p>
    </div>
    <button class="sidebar-close" onclick="toggleSidebar(false)">✕</button>
  </div>
  <div class="nav-section">Menu Utama</div>
  <div class="nav-item active" onclick="showPage('dashboard',this)"><span class="nav-icon">📊</span> Dashboard</div>
  <div class="nav-item" onclick="showPage('pelanggan',this)"><span class="nav-icon">👤</span> Pelanggan</div>
  <div class="nav-item" onclick="showPage('transaksi',this)"><span class="nav-icon">🧾</span> Transaksi</div>
  <div class="nav-item" onclick="showPage('produk',this)"><span class="nav-icon">📦</span> Produk</div>
  <div class="nav-section">Laporan</div>
  <div class="nav-item" onclick="showPage('laporan',this)"><span class="nav-icon">📈</span> Laporan</div>
</aside>

<!-- MAIN -->
<main class="main">
  <div class="topbar">
    <div style="display:flex;align-items:center">
      <button class="hamburger-btn" onclick="toggleSidebar(true)">☰</button>
      <h1 id="page-title">Dashboard</h1>
    </div>
    <div style="display:flex;align-items:center;gap:12px">
      <span style="font-size:12px;color:var(--muted)"><?= date('l, d M Y') ?></span>
      <div style="display:flex;align-items:center;gap:8px">
        <div class="badge-user"><?= strtoupper(substr($user['nama'], 0, 1)) ?></div>
        <div style="font-size:13px">
          <div style="font-weight:700"><?= htmlspecialchars($user['nama']) ?></div>
          <div style="font-size:11px;color:var(--muted);text-transform:capitalize"><?= htmlspecialchars($user['role']) ?></div>
        </div>
      </div>
      <button class="btn btn-outline btn-sm" onclick="doLogout()">🚪 Logout</button>
    </div>
  </div>

  <div class="content">

    <!-- ======================== DASHBOARD ======================== -->
    <div id="page-dashboard" class="page active">
      <div class="grid-5" id="stat-cards">
        <div class="stat-card stat-purple"><div class="stat-icon">👥</div><div class="stat-label">Total Pelanggan</div><div class="stat-value" id="s-pelanggan">-</div></div>
        <div class="stat-card stat-green"><div class="stat-icon">💰</div><div class="stat-label">Omzet Bulan Ini</div><div class="stat-value" id="s-omzet" style="font-size:14px">-</div></div>
        <div class="stat-card stat-blue"><div class="stat-icon">🧾</div><div class="stat-label">Transaksi Bulan Ini</div><div class="stat-value" id="s-trx">-</div></div>
        <div class="stat-card stat-orange"><div class="stat-icon">⏳</div><div class="stat-label">Transaksi Piutang</div><div class="stat-value" id="s-piutang">-</div><div class="stat-sub" id="s-nom-piutang">-</div></div>
        <div class="stat-card stat-red"><div class="stat-icon">⭐</div><div class="stat-label">Sistem Poin</div><div class="stat-value" style="font-size:13px;color:var(--primary)">Aktif</div><div class="stat-sub">1 poin/Rp10.000</div></div>
      </div>

      <div style="display:grid;grid-template-columns:1.4fr 1fr;gap:16px;margin-bottom:16px">
        <div class="card">
          <div class="section-title">📈 Omzet 7 Hari Terakhir</div>
          <div style="display:flex;align-items:flex-end;gap:6px;height:100px" id="dash-chart"></div>
          <div style="display:flex;gap:6px;margin-top:4px" id="dash-chart-labels"></div>
        </div>
        <div class="card">
          <div class="section-title">💳 Sebaran Metode Bayar</div>
          <div id="metode-list"></div>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <div class="card">
          <div class="section-title">🏆 Top Pelanggan</div>
          <div id="top-pelanggan"></div>
        </div>
        <div class="card">
          <div class="section-title">🕐 Transaksi Terbaru</div>
          <div id="recent-trx"></div>
        </div>
      </div>
    </div>

    <!-- ======================== PELANGGAN ======================== -->
    <div id="page-pelanggan" class="page">
      <div class="toolbar">
        <div class="toolbar-left">
          <input class="search-input" type="text" placeholder="🔍 Cari pelanggan..." oninput="filterPelanggan(this.value)">
          <select onchange="filterTierPelanggan(this.value)" style="padding:8px 12px;border:1.5px solid var(--border);border-radius:8px;font-size:13px">
            <option value="">Semua Tier</option>
            <option value="reguler">Reguler</option>
            <option value="premium">Premium</option>
            <option value="vip">VIP</option>
          </select>
        </div>
        <button class="btn btn-primary" onclick="openModalPelanggan()">+ Tambah Pelanggan</button>
      </div>
      <div class="card">
        <div class="table-wrap">
          <table>
            <thead><tr><th>Pelanggan</th><th>Kontak</th><th>Kota</th><th>Tier</th><th>Total Belanja</th><th>Poin</th><th>Aksi</th></tr></thead>
            <tbody id="tbody-pelanggan"><tr><td colspan="7" class="empty-state" style="display:block">Memuat...</td></tr></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ======================== TRANSAKSI ======================== -->
    <div id="page-transaksi" class="page">
      <div class="toolbar">
        <div class="toolbar-left">
          <input class="search-input" type="text" placeholder="🔍 Cari faktur / nama..." oninput="cariTransaksi(this.value)">
          <select onchange="filterStatusTrx(this.value)" style="padding:8px 12px;border:1.5px solid var(--border);border-radius:8px;font-size:13px">
            <option value="">Semua Status</option>
            <option value="lunas">Lunas</option>
            <option value="piutang">Piutang</option>
            <option value="batal">Batal</option>
          </select>
        </div>
        <button class="btn btn-primary" onclick="openModalTransaksi()">+ Buat Transaksi</button>
      </div>
      <div class="card">
        <div class="table-wrap">
          <table>
            <thead><tr><th>No. Faktur</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Metode</th><th>Poin</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody id="tbody-transaksi"><tr><td colspan="8" class="empty-state" style="display:block">Memuat...</td></tr></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ======================== PRODUK ======================== -->
    <div id="page-produk" class="page">
      <div class="toolbar">
        <div class="toolbar-left">
          <input class="search-input" type="text" placeholder="🔍 Cari produk..." oninput="filterProdukList(this.value)">
        </div>
        <button class="btn btn-primary" onclick="openModalProduk()">+ Tambah Produk</button>
      </div>
      <div class="card">
        <div class="table-wrap">
          <table>
            <thead><tr><th>Kode</th><th>Nama Produk</th><th>Harga</th><th>Diskon</th><th>Stok</th><th>Satuan</th><th>Aksi</th></tr></thead>
            <tbody id="tbody-produk"><tr><td colspan="7" class="empty-state" style="display:block">Memuat...</td></tr></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ======================== LAPORAN ======================== -->
    <div id="page-laporan" class="page">
      <div class="card" style="margin-bottom:16px">
        <div style="display:flex;gap:16px;align-items:flex-end;flex-wrap:wrap">
          <div class="form-group" style="margin:0">
            <label>Bulan</label>
            <select id="lap-bulan" style="min-width:140px">
              <?php for($i=1;$i<=12;$i++) echo "<option value='$i'" . (date('m')==$i?' selected':'') . ">" . date('F', mktime(0,0,0,$i,1)) . "</option>"; ?>
            </select>
          </div>
          <div class="form-group" style="margin:0">
            <label>Tahun</label>
            <input type="number" id="lap-tahun" value="<?= date('Y') ?>" style="width:100px">
          </div>
          <button class="btn btn-primary" onclick="loadLaporan()">Tampilkan</button>
        </div>
      </div>
      <div id="lap-summary" style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:16px"></div>
      <div class="card">
        <div class="section-title">Detail Transaksi</div>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Faktur</th><th>Pelanggan</th><th>Tier</th><th>Tanggal</th><th>Total</th><th>Metode</th><th>Poin</th><th>Status</th></tr></thead>
            <tbody id="tbody-laporan"><tr><td colspan="8" style="display:block;text-align:center;padding:30px;color:var(--muted)">Pilih periode lalu klik Tampilkan</td></tr></tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</main>

<!-- MODAL PELANGGAN -->
<div id="modal-pelanggan" class="modal-overlay">
  <div class="modal">
    <div class="modal-header"><h3>👤 <span id="plg-modal-title">Tambah Pelanggan</span></h3><button class="modal-close" onclick="closeModal('modal-pelanggan')">✕</button></div>
    <div class="modal-body">
      <input type="hidden" id="plg-id">
      <div class="grid-2">
        <div class="form-group"><label>Nama Lengkap *</label><input type="text" id="plg-nama" placeholder="Nama pelanggan"></div>
        <div class="form-group"><label>Tier</label><select id="plg-jenis"><option value="reguler">Reguler</option><option value="premium">Premium</option><option value="vip">VIP</option></select></div>
      </div>
      <div class="grid-2">
        <div class="form-group"><label>Email</label><input type="email" id="plg-email" placeholder="email@contoh.com"></div>
        <div class="form-group"><label>Telepon</label><input type="text" id="plg-telp" placeholder="08xxx"></div>
      </div>
      <div class="form-group"><label>Alamat</label><textarea id="plg-alamat" rows="2" placeholder="Alamat lengkap"></textarea></div>
      <div class="form-group"><label>Kota</label><input type="text" id="plg-kota" placeholder="Kota"></div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('modal-pelanggan')">Batal</button>
      <button class="btn btn-primary" onclick="simpanPelanggan()">💾 Simpan</button>
    </div>
  </div>
</div>

<!-- MODAL DETAIL PELANGGAN -->
<div id="modal-detail-plg" class="modal-overlay">
  <div class="modal modal-lg">
    <div class="modal-header"><h3 id="detail-plg-title">Detail Pelanggan</h3><button class="modal-close" onclick="closeModal('modal-detail-plg')">✕</button></div>
    <div class="modal-body" id="detail-plg-body"></div>
    <div class="modal-footer"><button class="btn btn-outline" onclick="closeModal('modal-detail-plg')">Tutup</button></div>
  </div>
</div>

<!-- MODAL TRANSAKSI -->
<div id="modal-transaksi" class="modal-overlay">
  <div class="modal modal-lg">
    <div class="modal-header"><h3>🧾 Buat Transaksi Baru</h3><button class="modal-close" onclick="closeModal('modal-transaksi')">✕</button></div>
    <div class="modal-body">
      <div class="grid-3">
        <div class="form-group"><label>Pelanggan *</label>
          <select id="trx-pelanggan"><option value="">-- Pilih Pelanggan --</option></select>
        </div>
        <div class="form-group"><label>Tanggal *</label><input type="date" id="trx-tanggal" value="<?= date('Y-m-d') ?>"></div>
        <div class="form-group"><label>Metode Bayar</label>
          <select id="trx-metode"><option value="tunai">Tunai</option><option value="transfer">Transfer</option><option value="kartu_kredit">Kartu Kredit</option><option value="dompet_digital">Dompet Digital</option></select>
        </div>
      </div>
      <div class="grid-2">
        <div class="form-group"><label>Diskon Transaksi (%)</label><input type="number" id="trx-diskon" value="0" min="0" max="100" oninput="hitungTotal()"></div>
        <div class="form-group"><label>Status</label><select id="trx-status"><option value="lunas">Lunas</option><option value="piutang">Piutang</option></select></div>
      </div>
      <div class="form-group"><label>Catatan</label><textarea id="trx-catatan" rows="2" placeholder="Catatan opsional..."></textarea></div>

      <div class="section-title">🛒 Item Produk <button class="btn btn-sm btn-outline" onclick="tambahItemTrx()" style="float:right">+ Item</button></div>
      <div id="trx-item-container"></div>

      <div style="background:var(--primary-light);border-radius:10px;padding:14px;margin-top:12px">
        <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px"><span>Subtotal:</span><span id="trx-subtotal">Rp 0</span></div>
        <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px"><span>Diskon:</span><span id="trx-diskon-amt" style="color:var(--danger)">- Rp 0</span></div>
        <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px"><span>PPN 11%:</span><span id="trx-pajak">Rp 0</span></div>
        <div style="display:flex;justify-content:space-between;font-size:16px;font-weight:800;border-top:1px solid var(--primary);padding-top:8px;margin-top:4px"><span>TOTAL:</span><span id="trx-total" style="color:var(--primary-dark)">Rp 0</span></div>
        <div style="text-align:right;font-size:12px;color:var(--warning);margin-top:4px">⭐ Poin didapat: <strong id="trx-poin">0</strong> poin</div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('modal-transaksi')">Batal</button>
      <button class="btn btn-primary" onclick="simpanTransaksi()">💾 Proses Transaksi</button>
    </div>
  </div>
</div>

<!-- MODAL PRODUK -->
<div id="modal-produk" class="modal-overlay">
  <div class="modal">
    <div class="modal-header"><h3>📦 <span id="prod-modal-title">Tambah Produk</span></h3><button class="modal-close" onclick="closeModal('modal-produk')">✕</button></div>
    <div class="modal-body">
      <input type="hidden" id="prod-id">
      <div class="form-group"><label>Nama Produk *</label><input type="text" id="prod-nama" placeholder="Nama produk"></div>
      <div class="grid-2">
        <div class="form-group"><label>Harga (Rp) *</label><input type="number" id="prod-harga" placeholder="0" min="0"></div>
        <div class="form-group"><label>Stok *</label><input type="number" id="prod-stok" placeholder="0" min="0"></div>
      </div>
      <div class="grid-2">
        <div class="form-group"><label>Satuan</label><input type="text" id="prod-satuan" value="pcs"></div>
        <div class="form-group"><label>Diskon Default (%)</label><input type="number" id="prod-diskon" value="0" min="0" max="100"></div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('modal-produk')">Batal</button>
      <button class="btn btn-primary" onclick="simpanProduk()">💾 Simpan</button>
    </div>
  </div>
</div>

<script>
const API = 'api.php?action=';
let allPelanggan = [], allProduk = [], allTransaksi = [];

// ======================== AUTH ========================
async function doLogout() {
  if (!confirm('Yakin ingin logout?')) return;
  try {
    await fetch(API + 'logout', { method: 'POST' });
  } catch (e) { /* abaikan, tetap redirect */ }
  window.location.href = 'login.php';
}
let filterTierVal = '', filterStatusVal = '', filterCariVal = '', filterCariTrxVal = '';
let trxItems = [];

// ======================== NAVIGATION ========================
function showPage(page, el) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  document.getElementById('page-' + page).classList.add('active');
  el.classList.add('active');
  document.getElementById('page-title').textContent = el.textContent.trim();
  if (page === 'dashboard') loadDashboard();
  if (page === 'pelanggan') loadPelanggan();
  if (page === 'transaksi') loadTransaksi();
  if (page === 'produk') loadProdukList();
  if (window.innerWidth <= 768) toggleSidebar(false);
}

// ======================== SIDEBAR (MOBILE) ========================
function toggleSidebar(open) {
  document.getElementById('sidebar').classList.toggle('open', open);
  document.getElementById('sidebar-overlay').classList.toggle('open', open);
}

// ======================== DASHBOARD ========================
async function loadDashboard() {
  const res = await fetch(API + 'dashboard');
  const j = await res.json();
  if (!j.success) return;
  const d = j.data;
  document.getElementById('s-pelanggan').textContent = d.total_pelanggan;
  document.getElementById('s-omzet').textContent = formatRp(d.omzet_bulan);
  document.getElementById('s-trx').textContent = d.transaksi_bulan;
  document.getElementById('s-piutang').textContent = d.piutang + ' faktur';
  document.getElementById('s-nom-piutang').textContent = formatRp(d.nominal_piutang);

  // Grafik
  const max = Math.max(...(d.grafik||[]).map(g => +g.total), 1);
  document.getElementById('dash-chart').innerHTML = (d.grafik||[]).map(g => {
    const h = Math.max(Math.round((+g.total/max)*90), 3);
    return `<div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:3px">
      <div style="width:100%;background:${+g.total>0?'var(--primary)':'#e5e7eb'};border-radius:4px 4px 0 0;height:${h}px" title="${formatRp(g.total)}"></div>
    </div>`;
  }).join('');
  document.getElementById('dash-chart-labels').innerHTML = (d.grafik||[]).map(g => `<div style="flex:1;text-align:center;font-size:10px;color:var(--muted)">${g.tgl}</div>`).join('');

  // Metode bayar
  const metodeIcon = { tunai:'💵', transfer:'🏦', kartu_kredit:'💳', dompet_digital:'📱' };
  document.getElementById('metode-list').innerHTML = (d.metode_bayar||[]).map(m =>
    `<div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid var(--border)">
      <span>${metodeIcon[m.metode_bayar]||'💰'} ${m.metode_bayar.replace('_',' ')}</span>
      <span style="font-weight:700">${m.jml}x · ${formatRp(m.total)}</span>
    </div>`).join('') || '<p style="color:var(--muted);font-size:13px;padding:20px;text-align:center">Belum ada data</p>';

  // Top pelanggan
  const tierBadge = { vip:'badge-gold tier-vip', premium:'badge-purple tier-premium', reguler:'badge-gray tier-reguler' };
  document.getElementById('top-pelanggan').innerHTML = (d.top_pelanggan||[]).map((p,i) =>
    `<div style="display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid var(--border)">
      <div style="font-weight:800;color:var(--muted);width:20px">${i+1}</div>
      <div class="avatar avatar-sm">${p.nama[0]}</div>
      <div style="flex:1"><div style="font-size:13px;font-weight:700">${p.nama}</div><div style="font-size:11px;color:var(--muted)">${p.jml_transaksi} transaksi</div></div>
      <div style="text-align:right"><div style="font-weight:700;font-size:13px">${formatRp(p.total_belanja)}</div><span class="badge ${tierBadge[p.jenis]||'badge-gray'}">${p.jenis.toUpperCase()}</span></div>
    </div>`).join('') || '<p style="color:var(--muted);text-align:center;padding:20px">Belum ada data</p>';

  // Transaksi terbaru
  document.getElementById('recent-trx').innerHTML = (d.transaksi_terbaru||[]).map(t =>
    `<div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid var(--border)">
      <div><div style="font-size:12px;font-weight:700">${t.nomor_faktur}</div><div style="font-size:11px;color:var(--muted)">${t.nama_pelanggan}</div></div>
      <div style="text-align:right"><div style="font-weight:700;font-size:13px">${formatRp(t.total_bayar)}</div><span class="badge badge-${t.status==='lunas'?'green':t.status==='piutang'?'yellow':'red'}">${t.status}</span></div>
    </div>`).join('') || '<p style="color:var(--muted);text-align:center;padding:20px">Belum ada data</p>';
}

// ======================== PELANGGAN ========================
async function loadPelanggan() {
  const res = await fetch(API + 'get_pelanggan');
  const j = await res.json();
  allPelanggan = j.data || [];
  renderPelanggan();
}

function renderPelanggan() {
  let data = allPelanggan;
  if (filterTierVal) data = data.filter(p => p.jenis === filterTierVal);
  if (filterCariVal) data = data.filter(p => p.nama.toLowerCase().includes(filterCariVal) || p.kode_pelanggan.toLowerCase().includes(filterCariVal) || (p.email||'').toLowerCase().includes(filterCariVal));
  const tbody = document.getElementById('tbody-pelanggan');
  if (!data.length) { tbody.innerHTML = '<tr><td colspan="7" style="display:block"><div class="empty-state"><div class="empty-icon">👤</div>Tidak ada data pelanggan</div></td></tr>'; return; }
  const tierBadge = { vip:'tier-vip', premium:'tier-premium', reguler:'tier-reguler' };
  tbody.innerHTML = data.map(p => `
    <tr>
      <td data-label="Pelanggan"><div style="display:flex;align-items:center;gap:10px"><div class="avatar">${p.nama[0]}</div><div><div style="font-weight:700">${p.nama}</div><div style="font-size:11px;color:var(--muted)">${p.kode_pelanggan} · ${p.email||'-'}</div></div></div></td>
      <td data-label="Kontak"><div style="font-size:13px">${p.telepon||'-'}</div></td>
      <td data-label="Kota">${p.kota||'-'}</td>
      <td data-label="Tier"><span class="badge ${tierBadge[p.jenis]||'badge-gray'}">${p.jenis.toUpperCase()}</span></td>
      <td data-label="Total Belanja"><strong>${formatRp(p.total_belanja)}</strong></td>
      <td data-label="Poin"><span class="poin-badge">⭐ ${parseInt(p.poin).toLocaleString()}</span></td>
      <td data-label="Aksi">
        <button class="btn btn-sm btn-info" onclick="lihatDetailPelanggan(${p.id})">👁</button>
        <button class="btn btn-sm btn-outline" onclick="editPelanggan(${p.id})">✏️</button>
        <button class="btn btn-sm btn-danger" onclick="hapusPelanggan(${p.id},'${p.nama}')">🗑</button>
      </td>
    </tr>`).join('');
}

function filterPelanggan(v) { filterCariVal = v.toLowerCase(); renderPelanggan(); }
function filterTierPelanggan(v) { filterTierVal = v; renderPelanggan(); }

async function lihatDetailPelanggan(id) {
  const res = await fetch(`${API}get_pelanggan_detail&id=${id}`);
  const j = await res.json();
  const p = j.pelanggan;
  const tierBadge = { vip:'tier-vip', premium:'tier-premium', reguler:'tier-reguler' };
  document.getElementById('detail-plg-title').textContent = '👤 ' + p.nama;
  document.getElementById('detail-plg-body').innerHTML = `
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px">
      <div>
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">
          <div class="avatar" style="width:52px;height:52px;font-size:20px">${p.nama[0]}</div>
          <div><div style="font-weight:800;font-size:16px">${p.nama}</div><span class="badge ${tierBadge[p.jenis]||'badge-gray'}">${p.jenis.toUpperCase()}</span></div>
        </div>
        <div class="info-row"><span class="info-label">Kode</span><span class="info-value">${p.kode_pelanggan}</span></div>
        <div class="info-row"><span class="info-label">Email</span><span class="info-value">${p.email||'-'}</span></div>
        <div class="info-row"><span class="info-label">Telepon</span><span class="info-value">${p.telepon||'-'}</span></div>
        <div class="info-row"><span class="info-label">Kota</span><span class="info-value">${p.kota||'-'}</span></div>
        <div class="info-row"><span class="info-label">Alamat</span><span class="info-value">${p.alamat||'-'}</span></div>
      </div>
      <div style="background:var(--primary-light);border-radius:10px;padding:16px">
        <div style="font-weight:800;margin-bottom:12px;color:var(--primary-dark)">Statistik Belanja</div>
        <div class="info-row"><span class="info-label">Total Belanja</span><span class="info-value" style="color:var(--success)">${formatRp(p.total_belanja)}</span></div>
        <div class="info-row"><span class="info-label">Poin Terkumpul</span><span class="info-value"><span class="poin-badge">⭐ ${parseInt(p.poin).toLocaleString()}</span></span></div>
        <div class="info-row"><span class="info-label">Bergabung</span><span class="info-value">${new Date(p.created_at).toLocaleDateString('id-ID')}</span></div>
      </div>
    </div>
    <div class="section-title">🧾 Riwayat Transaksi (10 terakhir)</div>
    <div class="table-wrap"><table>
      <thead><tr><th>Faktur</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead>
      <tbody>${(j.riwayat||[]).map(r => `<tr>
        <td><strong>${r.nomor_faktur}</strong></td>
        <td>${r.tanggal}</td>
        <td>${formatRp(r.total_bayar)}</td>
        <td><span class="badge badge-${r.status==='lunas'?'green':r.status==='piutang'?'yellow':'red'}">${r.status}</span></td>
      </tr>`).join('') || '<tr><td colspan="4" style="text-align:center;padding:20px;color:var(--muted)">Belum ada transaksi</td></tr>'}
      </tbody>
    </table></div>`;
  document.getElementById('modal-detail-plg').classList.add('open');
}

function openModalPelanggan() {
  ['plg-id','plg-nama','plg-email','plg-telp','plg-alamat','plg-kota'].forEach(id => document.getElementById(id).value = '');
  document.getElementById('plg-jenis').value = 'reguler';
  document.getElementById('plg-modal-title').textContent = 'Tambah Pelanggan';
  document.getElementById('modal-pelanggan').classList.add('open');
}

function editPelanggan(id) {
  const p = allPelanggan.find(x => x.id == id);
  if (!p) return;
  document.getElementById('plg-id').value = p.id;
  document.getElementById('plg-nama').value = p.nama;
  document.getElementById('plg-email').value = p.email||'';
  document.getElementById('plg-telp').value = p.telepon||'';
  document.getElementById('plg-alamat').value = p.alamat||'';
  document.getElementById('plg-kota').value = p.kota||'';
  document.getElementById('plg-jenis').value = p.jenis;
  document.getElementById('plg-modal-title').textContent = 'Edit Pelanggan';
  document.getElementById('modal-pelanggan').classList.add('open');
}

async function simpanPelanggan() {
  const body = { id:document.getElementById('plg-id').value, nama:document.getElementById('plg-nama').value, email:document.getElementById('plg-email').value, telepon:document.getElementById('plg-telp').value, alamat:document.getElementById('plg-alamat').value, kota:document.getElementById('plg-kota').value, jenis:document.getElementById('plg-jenis').value };
  if (!body.nama) { alert('Nama wajib diisi!'); return; }
  const res = await fetch(API + 'simpan_pelanggan', { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(body) });
  const j = await res.json();
  if (j.success) { closeModal('modal-pelanggan'); loadPelanggan(); }
  else alert('❌ ' + j.message);
}

async function hapusPelanggan(id, nama) {
  if (!confirm(`Nonaktifkan pelanggan "${nama}"?`)) return;
  await fetch(API + 'hapus_pelanggan', { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({id}) });
  loadPelanggan();
}

// ======================== TRANSAKSI ========================
async function loadTransaksi() {
  const res = await fetch(API + 'get_transaksi');
  const j = await res.json();
  allTransaksi = j.data || [];
  renderTransaksi();
}

function renderTransaksi() {
  let data = allTransaksi;
  if (filterStatusVal) data = data.filter(t => t.status === filterStatusVal);
  if (filterCariTrxVal) data = data.filter(t => t.nomor_faktur.toLowerCase().includes(filterCariTrxVal) || t.nama_pelanggan.toLowerCase().includes(filterCariTrxVal));
  const tbody = document.getElementById('tbody-transaksi');
  if (!data.length) { tbody.innerHTML = '<tr><td colspan="8" style="display:block"><div class="empty-state"><div class="empty-icon">🧾</div>Tidak ada transaksi</div></td></tr>'; return; }
  const metodeIcon = { tunai:'💵', transfer:'🏦', kartu_kredit:'💳', dompet_digital:'📱' };
  const tierBadge = { vip:'tier-vip', premium:'tier-premium', reguler:'tier-reguler' };
  tbody.innerHTML = data.map(t => `
    <tr>
      <td data-label="No. Faktur"><strong style="color:var(--primary-dark)">${t.nomor_faktur}</strong></td>
      <td data-label="Pelanggan"><div style="display:flex;align-items:center;gap:8px"><div class="avatar avatar-sm">${t.nama_pelanggan[0]}</div><div><div style="font-weight:600">${t.nama_pelanggan}</div><span class="badge ${tierBadge[t.jenis_pelanggan]||'badge-gray'}" style="font-size:10px">${t.jenis_pelanggan.toUpperCase()}</span></div></div></td>
      <td data-label="Tanggal">${t.tanggal}</td>
      <td data-label="Total"><strong>${formatRp(t.total_bayar)}</strong></td>
      <td data-label="Metode">${metodeIcon[t.metode_bayar]||''} ${t.metode_bayar.replace('_',' ')}</td>
      <td data-label="Poin"><span class="poin-badge">⭐ ${t.poin_didapat}</span></td>
      <td data-label="Status"><span class="badge badge-${t.status==='lunas'?'green':t.status==='piutang'?'yellow':'red'}">${t.status}</span></td>
      <td data-label="Aksi">
        ${t.status==='piutang'?`<button class="btn btn-sm btn-success" onclick="bayarPiutang(${t.id})">Bayar</button> `:''}
        <button class="btn btn-sm btn-danger" onclick="batalkanTrx(${t.id})">✕</button>
      </td>
    </tr>`).join('');
}

function cariTransaksi(v) { filterCariTrxVal = v.toLowerCase(); renderTransaksi(); }
function filterStatusTrx(v) { filterStatusVal = v; renderTransaksi(); }
async function bayarPiutang(id) { if(!confirm('Tandai sebagai lunas?')) return; await fetch(API+'update_status',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({id,status:'lunas'})}); loadTransaksi(); }
async function batalkanTrx(id) { if(!confirm('Batalkan transaksi ini?')) return; await fetch(API+'update_status',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({id,status:'batal'})}); loadTransaksi(); }

// ======================== MODAL TRANSAKSI ========================
async function openModalTransaksi() {
  trxItems = [];
  document.getElementById('trx-item-container').innerHTML = '';
  ['trx-diskon','trx-catatan'].forEach(id => document.getElementById(id).value = id==='trx-diskon'?'0':'');
  document.getElementById('trx-tanggal').value = '<?= date('Y-m-d') ?>';
  if (!allPelanggan.length) await loadPelanggan();
  if (!allProduk.length) await loadProdukList(true);
  const sel = document.getElementById('trx-pelanggan');
  sel.innerHTML = '<option value="">-- Pilih Pelanggan --</option>' + allPelanggan.map(p => `<option value="${p.id}">${p.nama} (${p.jenis.toUpperCase()})</option>`).join('');
  tambahItemTrx();
  hitungTotal();
  document.getElementById('modal-transaksi').classList.add('open');
}

function tambahItemTrx() {
  const idx = trxItems.length;
  trxItems.push({ produk_id:'', jumlah:1, harga:0, diskon_persen:0 });
  const opts = allProduk.map(p => `<option value="${p.id}" data-harga="${p.harga}" data-diskon="${p.diskon_persen}">${p.nama_produk} (${formatRp(p.harga)})</option>`).join('');
  const row = document.createElement('div');
  row.className = 'item-row-trx'; row.id = 'itrx-' + idx;
  row.innerHTML = `
    <select onchange="pilihProdukTrx(${idx},this)"><option value="">-- Produk --</option>${opts}</select>
    <input type="number" min="1" value="1" placeholder="Qty" oninput="updateQtyTrx(${idx},this.value)">
    <input type="number" min="0" max="100" value="0" placeholder="Diskon%" oninput="updateDiskonTrx(${idx},this.value)">
    <div class="item-subtotal" id="itrxsub-${idx}">Rp 0</div>
    <button class="btn btn-sm btn-danger" onclick="hapusItemTrx(${idx})">✕</button>`;
  document.getElementById('trx-item-container').appendChild(row);
}

function pilihProdukTrx(idx, sel) {
  const opt = sel.options[sel.selectedIndex];
  trxItems[idx].produk_id = sel.value;
  trxItems[idx].harga = parseFloat(opt.dataset.harga||0);
  trxItems[idx].diskon_persen = parseFloat(opt.dataset.diskon||0);
  const row = document.getElementById('itrx-' + idx);
  if (row) row.querySelectorAll('input')[1].value = trxItems[idx].diskon_persen;
  hitungTotal();
}

function updateQtyTrx(idx, v) { trxItems[idx].jumlah = parseInt(v)||0; hitungTotal(); }
function updateDiskonTrx(idx, v) { trxItems[idx].diskon_persen = parseFloat(v)||0; hitungTotal(); }

function hapusItemTrx(idx) {
  const el = document.getElementById('itrx-' + idx);
  if (el) el.remove();
  trxItems[idx] = { produk_id:'', jumlah:0, harga:0, diskon_persen:0 };
  hitungTotal();
}

function hitungTotal() {
  let subtotal = 0;
  trxItems.forEach((item, idx) => {
    const d = item.harga * (item.diskon_persen/100);
    const sub = (item.harga - d) * item.jumlah;
    subtotal += sub;
    const el = document.getElementById('itrxsub-' + idx);
    if (el) el.textContent = formatRp(sub);
  });
  const diskonPct = parseFloat(document.getElementById('trx-diskon').value)||0;
  const diskonAmt = subtotal * (diskonPct/100);
  const afterDiskon = subtotal - diskonAmt;
  const pajak = afterDiskon * 0.11;
  const total = afterDiskon + pajak;
  const poin = Math.floor(total / 10000);
  document.getElementById('trx-subtotal').textContent = formatRp(subtotal);
  document.getElementById('trx-diskon-amt').textContent = '- ' + formatRp(diskonAmt);
  document.getElementById('trx-pajak').textContent = formatRp(pajak);
  document.getElementById('trx-total').textContent = formatRp(total);
  document.getElementById('trx-poin').textContent = poin.toLocaleString();
}

async function simpanTransaksi() {
  const items = trxItems.filter(r => r.produk_id && r.jumlah > 0);
  if (!document.getElementById('trx-pelanggan').value) { alert('Pilih pelanggan!'); return; }
  if (!items.length) { alert('Tambahkan minimal 1 produk!'); return; }
  const body = {
    pelanggan_id: document.getElementById('trx-pelanggan').value,
    tanggal: document.getElementById('trx-tanggal').value,
    metode_bayar: document.getElementById('trx-metode').value,
    diskon_persen: document.getElementById('trx-diskon').value||0,
    status: document.getElementById('trx-status').value,
    catatan: document.getElementById('trx-catatan').value,
    items
  };
  const res = await fetch(API + 'simpan_transaksi', { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(body) });
  const j = await res.json();
  if (j.success) { closeModal('modal-transaksi'); loadTransaksi(); alert(`✅ Transaksi berhasil!\nFaktur: ${j.faktur}\nTotal: ${formatRp(j.total)}\nPoin: ⭐ ${j.poin}`); }
  else alert('❌ ' + j.message);
}

// ======================== PRODUK ========================
async function loadProdukList(silent = false) {
  const res = await fetch(API + 'get_produk');
  const j = await res.json();
  allProduk = j.data || [];
  if (!silent) renderProdukList(allProduk);
}

function renderProdukList(data) {
  const tbody = document.getElementById('tbody-produk');
  if (!data.length) { tbody.innerHTML = '<tr><td colspan="7" style="display:block"><div class="empty-state"><div class="empty-icon">📦</div>Belum ada produk</div></td></tr>'; return; }
  tbody.innerHTML = data.map(p => `
    <tr>
      <td data-label="Kode"><code>${p.kode_produk}</code></td>
      <td data-label="Nama Produk"><strong>${p.nama_produk}</strong></td>
      <td data-label="Harga">${formatRp(p.harga)}</td>
      <td data-label="Diskon">${p.diskon_persen > 0 ? `<span class="badge badge-red">${p.diskon_persen}%</span>` : '-'}</td>
      <td data-label="Stok"><span class="badge ${p.stok < 5 ? 'badge-red' : p.stok < 10 ? 'badge-yellow' : 'badge-green'}">${p.stok}</span></td>
      <td data-label="Satuan">${p.satuan}</td>
      <td data-label="Aksi">
        <button class="btn btn-sm btn-outline" onclick="editProduk(${p.id})">✏️</button>
        <button class="btn btn-sm btn-danger" onclick="hapusProduk(${p.id},'${p.nama_produk}')">🗑</button>
      </td>
    </tr>`).join('');
}

function filterProdukList(v) { renderProdukList(allProduk.filter(p => p.nama_produk.toLowerCase().includes(v.toLowerCase()) || p.kode_produk.toLowerCase().includes(v.toLowerCase()))); }

function openModalProduk() {
  ['prod-id','prod-nama','prod-harga','prod-stok'].forEach(id => document.getElementById(id).value = '');
  document.getElementById('prod-satuan').value = 'pcs';
  document.getElementById('prod-diskon').value = '0';
  document.getElementById('prod-modal-title').textContent = 'Tambah Produk';
  document.getElementById('modal-produk').classList.add('open');
}

function editProduk(id) {
  const p = allProduk.find(x => x.id == id);
  if (!p) return;
  document.getElementById('prod-id').value = p.id;
  document.getElementById('prod-nama').value = p.nama_produk;
  document.getElementById('prod-harga').value = p.harga;
  document.getElementById('prod-stok').value = p.stok;
  document.getElementById('prod-satuan').value = p.satuan;
  document.getElementById('prod-diskon').value = p.diskon_persen;
  document.getElementById('prod-modal-title').textContent = 'Edit Produk';
  document.getElementById('modal-produk').classList.add('open');
}

async function simpanProduk() {
  const body = { id:document.getElementById('prod-id').value, nama:document.getElementById('prod-nama').value, harga:document.getElementById('prod-harga').value, stok:document.getElementById('prod-stok').value, satuan:document.getElementById('prod-satuan').value, diskon:document.getElementById('prod-diskon').value };
  if (!body.nama || !body.harga) { alert('Nama dan Harga wajib!'); return; }
  const res = await fetch(API + 'simpan_produk', { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(body) });
  const j = await res.json();
  if (j.success) { closeModal('modal-produk'); loadProdukList(); }
  else alert('❌ ' + j.message);
}

async function hapusProduk(id, nama) {
  if (!confirm(`Hapus produk "${nama}"?`)) return;
  await fetch(API + 'hapus_produk', { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({id}) });
  loadProdukList();
}

// ======================== LAPORAN ========================
async function loadLaporan() {
  const bulan = document.getElementById('lap-bulan').value;
  const tahun = document.getElementById('lap-tahun').value;
  const res = await fetch(`${API}laporan&bulan=${bulan}&tahun=${tahun}`);
  const j = await res.json();
  const s = j.summary;
  document.getElementById('lap-summary').innerHTML = `
    <div class="stat-card stat-green"><div class="stat-label">Transaksi Lunas</div><div class="stat-value">${s.lunas||0}</div></div>
    <div class="stat-card stat-green"><div class="stat-label">Total Omzet</div><div class="stat-value" style="font-size:14px">${formatRp(s.total_lunas||0)}</div></div>
    <div class="stat-card stat-orange"><div class="stat-label">Piutang</div><div class="stat-value">${s.piutang||0}</div></div>
    <div class="stat-card stat-purple"><div class="stat-label">Total Poin Didapat</div><div class="stat-value">⭐ ${parseInt(s.total_poin||0).toLocaleString()}</div></div>`;
  const tierBadge = { vip:'tier-vip', premium:'tier-premium', reguler:'tier-reguler' };
  const metodeIcon = { tunai:'💵', transfer:'🏦', kartu_kredit:'💳', dompet_digital:'📱' };
  document.getElementById('tbody-laporan').innerHTML = (j.data||[]).map(t => `
    <tr>
      <td data-label="Faktur"><strong>${t.nomor_faktur}</strong></td>
      <td data-label="Pelanggan">${t.nama_pelanggan}</td>
      <td data-label="Tier"><span class="badge ${tierBadge[t.jenis_pelanggan]||'badge-gray'}">${t.jenis_pelanggan.toUpperCase()}</span></td>
      <td data-label="Tanggal">${t.tanggal}</td>
      <td data-label="Total"><strong>${formatRp(t.total_bayar)}</strong></td>
      <td data-label="Metode">${metodeIcon[t.metode_bayar]||''} ${t.metode_bayar.replace('_',' ')}</td>
      <td data-label="Poin"><span class="poin-badge">⭐ ${t.poin_didapat}</span></td>
      <td data-label="Status"><span class="badge badge-${t.status==='lunas'?'green':t.status==='piutang'?'yellow':'red'}">${t.status}</span></td>
    </tr>`).join('') || '<tr><td colspan="8" style="display:block;text-align:center;padding:30px;color:var(--muted)">Tidak ada data untuk periode ini</td></tr>';
}

// ======================== UTILS ========================
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
function formatRp(n) { return 'Rp ' + parseInt(n||0).toLocaleString('id-ID'); }
document.querySelectorAll('.modal-overlay').forEach(m => m.addEventListener('click', e => { if (e.target === m) m.classList.remove('open'); }));

// Init
loadDashboard();
loadProdukList(true);
</script>
</body>
</html>
