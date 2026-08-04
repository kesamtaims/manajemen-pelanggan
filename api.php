<?php
// ============================================
// API HANDLER - Transaksi Pelanggan
// File: api.php
// ============================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'includes/config.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// Aksi yang boleh diakses tanpa login
$publicActions = ['login'];
if (!in_array($action, $publicActions)) {
    requireLoginApi();
}

try {
    switch ($action) {

        // ---- AUTENTIKASI ----
        case 'login':
            $body = json_decode(file_get_contents('php://input'), true) ?? [];
            $username = trim($body['username'] ?? '');
            $password = $body['password'] ?? '';

            if ($username === '' || $password === '') {
                echo json_encode(['success' => false, 'error' => 'Username dan password wajib diisi.']);
                break;
            }

            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND aktif = 1");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['password'])) {
                echo json_encode(['success' => false, 'error' => 'Username atau password salah.']);
                break;
            }

            session_regenerate_id(true);
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama']     = $user['nama'];
            $_SESSION['role']     = $user['role'];

            echo json_encode(['success' => true, 'data' => currentUser()]);
            break;

        case 'logout':
            $_SESSION = [];
            session_destroy();
            echo json_encode(['success' => true]);
            break;

        case 'me':
            echo json_encode(['success' => true, 'data' => currentUser()]);
            break;

        // ---- DASHBOARD ----
        case 'dashboard':
            $data = [];

            $stmt = $pdo->query("SELECT COUNT(*) as total FROM pelanggan WHERE aktif=1");
            $data['total_pelanggan'] = $stmt->fetch()['total'];

            $stmt = $pdo->query("SELECT COUNT(*) as total FROM transaksi WHERE MONTH(tanggal)=MONTH(CURDATE()) AND status='lunas'");
            $data['transaksi_bulan'] = $stmt->fetch()['total'];

            $stmt = $pdo->query("SELECT COALESCE(SUM(total_bayar),0) as total FROM transaksi WHERE MONTH(tanggal)=MONTH(CURDATE()) AND status='lunas'");
            $data['omzet_bulan'] = $stmt->fetch()['total'];

            $stmt = $pdo->query("SELECT COUNT(*) as total FROM transaksi WHERE status='piutang'");
            $data['piutang'] = $stmt->fetch()['total'];

            $stmt = $pdo->query("SELECT COALESCE(SUM(total_bayar),0) as total FROM transaksi WHERE status='piutang'");
            $data['nominal_piutang'] = $stmt->fetch()['total'];

            // Top 5 pelanggan
            $stmt = $pdo->query("SELECT p.nama, p.jenis, p.total_belanja, p.poin, COUNT(t.id) as jml_transaksi
                FROM pelanggan p LEFT JOIN transaksi t ON p.id=t.pelanggan_id
                GROUP BY p.id ORDER BY p.total_belanja DESC LIMIT 5");
            $data['top_pelanggan'] = $stmt->fetchAll();

            // Transaksi terbaru
            $stmt = $pdo->query("SELECT t.*, p.nama as nama_pelanggan FROM transaksi t
                JOIN pelanggan p ON t.pelanggan_id=p.id ORDER BY t.created_at DESC LIMIT 5");
            $data['transaksi_terbaru'] = $stmt->fetchAll();

            // Grafik omzet 7 hari (selalu 7 hari, termasuk hari tanpa transaksi = 0)
            $stmt = $pdo->query("SELECT tanggal, SUM(total_bayar) as total, COUNT(*) as jml
                FROM transaksi WHERE tanggal >= DATE_SUB(CURDATE(),INTERVAL 6 DAY) AND status='lunas'
                GROUP BY tanggal");
            $rows = $stmt->fetchAll();
            $byDate = [];
            foreach ($rows as $r) { $byDate[$r['tanggal']] = $r; }

            $grafik = [];
            for ($i = 6; $i >= 0; $i--) {
                $tgl = date('Y-m-d', strtotime("-$i day"));
                $grafik[] = [
                    'tgl'   => date('d M', strtotime($tgl)),
                    'total' => $byDate[$tgl]['total'] ?? 0,
                    'jml'   => $byDate[$tgl]['jml'] ?? 0,
                ];
            }
            $data['grafik'] = $grafik;

            // Sebaran metode bayar
            $stmt = $pdo->query("SELECT metode_bayar, COUNT(*) as jml, SUM(total_bayar) as total FROM transaksi WHERE status='lunas' GROUP BY metode_bayar");
            $data['metode_bayar'] = $stmt->fetchAll();

            echo json_encode(['success' => true, 'data' => $data]);
            break;

        // ---- LIST PELANGGAN ----
        case 'get_pelanggan':
            $cari = $_GET['cari'] ?? '';
            $jenis = $_GET['jenis'] ?? '';
            $where = "WHERE aktif=1";
            $params = [];
            if ($cari) { $where .= " AND (nama LIKE ? OR kode_pelanggan LIKE ? OR email LIKE ? OR telepon LIKE ?)"; $params = array_fill(0,4,"%$cari%"); }
            if ($jenis) { $where .= " AND jenis=?"; $params[] = $jenis; }
            $stmt = $pdo->prepare("SELECT * FROM pelanggan $where ORDER BY nama ASC");
            $stmt->execute($params);
            echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
            break;

        // ---- DETAIL PELANGGAN ----
        case 'get_pelanggan_detail':
            $id = intval($_GET['id']);
            $stmt = $pdo->prepare("SELECT * FROM pelanggan WHERE id=?");
            $stmt->execute([$id]);
            $pelanggan = $stmt->fetch();

            $stmt2 = $pdo->prepare("SELECT t.*, GROUP_CONCAT(p.nama_produk SEPARATOR ', ') as produk_list
                FROM transaksi t LEFT JOIN detail_transaksi dt ON t.id=dt.transaksi_id
                LEFT JOIN produk p ON dt.produk_id=p.id WHERE t.pelanggan_id=?
                GROUP BY t.id ORDER BY t.tanggal DESC LIMIT 10");
            $stmt2->execute([$id]);
            $riwayat = $stmt2->fetchAll();

            echo json_encode(['success' => true, 'pelanggan' => $pelanggan, 'riwayat' => $riwayat]);
            break;

        // ---- SIMPAN PELANGGAN ----
        case 'simpan_pelanggan':
            if ($method !== 'POST') break;
            $body = json_decode(file_get_contents('php://input'), true);
            if (!empty($body['id'])) {
                $stmt = $pdo->prepare("UPDATE pelanggan SET nama=?,email=?,telepon=?,alamat=?,kota=?,jenis=? WHERE id=?");
                $stmt->execute([$body['nama'],$body['email'],$body['telepon'],$body['alamat'],$body['kota'],$body['jenis'],$body['id']]);
                echo json_encode(['success' => true, 'message' => 'Pelanggan diperbarui']);
            } else {
                $kode = generateKodePelanggan($pdo);
                $stmt = $pdo->prepare("INSERT INTO pelanggan (kode_pelanggan,nama,email,telepon,alamat,kota,jenis) VALUES (?,?,?,?,?,?,?)");
                $stmt->execute([$kode,$body['nama'],$body['email'],$body['telepon'],$body['alamat'],$body['kota'],$body['jenis']??'reguler']);
                echo json_encode(['success' => true, 'message' => 'Pelanggan ditambahkan', 'kode' => $kode]);
            }
            break;

        // ---- HAPUS PELANGGAN (soft delete) ----
        case 'hapus_pelanggan':
            if ($method !== 'POST') break;
            $body = json_decode(file_get_contents('php://input'), true);
            $pdo->prepare("UPDATE pelanggan SET aktif=0 WHERE id=?")->execute([$body['id']]);
            echo json_encode(['success' => true, 'message' => 'Pelanggan dinonaktifkan']);
            break;

        // ---- LIST TRANSAKSI ----
        case 'get_transaksi':
            $cari = $_GET['cari'] ?? '';
            $status = $_GET['status'] ?? '';
            $pelanggan_id = $_GET['pelanggan_id'] ?? '';
            $where = "WHERE 1=1";
            $params = [];
            if ($cari) { $where .= " AND (t.nomor_faktur LIKE ? OR p.nama LIKE ?)"; $params[] = "%$cari%"; $params[] = "%$cari%"; }
            if ($status) { $where .= " AND t.status=?"; $params[] = $status; }
            if ($pelanggan_id) { $where .= " AND t.pelanggan_id=?"; $params[] = $pelanggan_id; }
            $stmt = $pdo->prepare("SELECT t.*, p.nama as nama_pelanggan, p.jenis as jenis_pelanggan
                FROM transaksi t JOIN pelanggan p ON t.pelanggan_id=p.id $where ORDER BY t.created_at DESC LIMIT 100");
            $stmt->execute($params);
            echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
            break;

        // ---- DETAIL TRANSAKSI ----
        case 'get_transaksi_detail':
            $id = intval($_GET['id']);
            $stmt = $pdo->prepare("SELECT t.*, p.nama as nama_pelanggan, p.kode_pelanggan, p.telepon, p.email, p.jenis as jenis_pelanggan
                FROM transaksi t JOIN pelanggan p ON t.pelanggan_id=p.id WHERE t.id=?");
            $stmt->execute([$id]);
            $trx = $stmt->fetch();
            $stmt2 = $pdo->prepare("SELECT dt.*, pr.nama_produk, pr.kode_produk, pr.satuan FROM detail_transaksi dt JOIN produk pr ON dt.produk_id=pr.id WHERE dt.transaksi_id=?");
            $stmt2->execute([$id]);
            echo json_encode(['success' => true, 'transaksi' => $trx, 'detail' => $stmt2->fetchAll()]);
            break;

        // ---- SIMPAN TRANSAKSI ----
        case 'simpan_transaksi':
            if ($method !== 'POST') break;
            $body = json_decode(file_get_contents('php://input'), true);
            $pdo->beginTransaction();

            // Hitung total
            $subtotal = 0;
            foreach ($body['items'] as $item) {
                $diskon = $item['harga'] * ($item['diskon_persen']/100);
                $subtotal += ($item['harga'] - $diskon) * $item['jumlah'];
            }
            $diskon_trx = $subtotal * ($body['diskon_persen']/100);
            $after_diskon = $subtotal - $diskon_trx;
            $pajak = $after_diskon * (PAJAK_PERSEN/100);
            $total = $after_diskon + $pajak;
            $poin = floor($total / POIN_PER_RUPIAH);

            $faktur = generateNomorFaktur($pdo);
            $stmt = $pdo->prepare("INSERT INTO transaksi (nomor_faktur,pelanggan_id,tanggal,subtotal,diskon_amount,pajak_amount,total_bayar,metode_bayar,catatan,status,poin_didapat) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->execute([$faktur,$body['pelanggan_id'],$body['tanggal'],$subtotal,$diskon_trx,$pajak,$total,$body['metode_bayar'],$body['catatan']??'',$body['status']??'lunas',$poin]);
            $trx_id = $pdo->lastInsertId();

            $stmtD = $pdo->prepare("INSERT INTO detail_transaksi (transaksi_id,produk_id,jumlah,harga_satuan,diskon_persen,subtotal) VALUES (?,?,?,?,?,?)");
            foreach ($body['items'] as $item) {
                $diskon = $item['harga'] * ($item['diskon_persen']/100);
                $sub = ($item['harga'] - $diskon) * $item['jumlah'];
                $stmtD->execute([$trx_id,$item['produk_id'],$item['jumlah'],$item['harga'],$item['diskon_persen'],$sub]);
                $pdo->prepare("UPDATE produk SET stok=stok-? WHERE id=?")->execute([$item['jumlah'],$item['produk_id']]);
            }

            if ($body['status'] === 'lunas') {
                $pdo->prepare("UPDATE pelanggan SET total_belanja=total_belanja+?, poin=poin+? WHERE id=?")->execute([$total,$poin,$body['pelanggan_id']]);
                // Update tier
                $stmt3 = $pdo->prepare("SELECT total_belanja FROM pelanggan WHERE id=?");
                $stmt3->execute([$body['pelanggan_id']]);
                $tb = $stmt3->fetch()['total_belanja'];
                $jenis = $tb >= 10000000 ? 'vip' : ($tb >= 5000000 ? 'premium' : 'reguler');
                $pdo->prepare("UPDATE pelanggan SET jenis=? WHERE id=?")->execute([$jenis,$body['pelanggan_id']]);
            }

            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Transaksi berhasil', 'faktur' => $faktur, 'poin' => $poin, 'total' => $total]);
            break;

        // ---- UPDATE STATUS ----
        case 'update_status':
            if ($method !== 'POST') break;
            $body = json_decode(file_get_contents('php://input'), true);
            $pdo->prepare("UPDATE transaksi SET status=? WHERE id=?")->execute([$body['status'],$body['id']]);
            // Jika lunas, update pelanggan
            if ($body['status'] === 'lunas') {
                $stmt = $pdo->prepare("SELECT * FROM transaksi WHERE id=?");
                $stmt->execute([$body['id']]);
                $t = $stmt->fetch();
                $poin = $t['poin_didapat'];
                $pdo->prepare("UPDATE pelanggan SET total_belanja=total_belanja+?, poin=poin+? WHERE id=?")->execute([$t['total_bayar'],$poin,$t['pelanggan_id']]);
            }
            echo json_encode(['success' => true, 'message' => 'Status diperbarui']);
            break;

        // ---- GET PRODUK ----
        case 'get_produk':
            $stmt = $pdo->query("SELECT * FROM produk ORDER BY nama_produk ASC");
            echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
            break;

        // ---- SIMPAN PRODUK ----
        case 'simpan_produk':
            if ($method !== 'POST') break;
            $body = json_decode(file_get_contents('php://input'), true);
            if (!empty($body['id'])) {
                $stmt = $pdo->prepare("UPDATE produk SET nama_produk=?,harga=?,stok=?,satuan=?,diskon_persen=? WHERE id=?");
                $stmt->execute([$body['nama'],$body['harga'],$body['stok'],$body['satuan'],$body['diskon']??0,$body['id']]);
            } else {
                $kode = 'PRD' . str_pad(rand(100,999),3,'0');
                $stmt = $pdo->prepare("INSERT INTO produk (kode_produk,nama_produk,harga,stok,satuan,diskon_persen) VALUES (?,?,?,?,?,?)");
                $stmt->execute([$kode,$body['nama'],$body['harga'],$body['stok'],$body['satuan'],$body['diskon']??0]);
            }
            echo json_encode(['success' => true, 'message' => 'Produk disimpan']);
            break;

        // ---- HAPUS PRODUK ----
        case 'hapus_produk':
            if ($method !== 'POST') break;
            $body = json_decode(file_get_contents('php://input'), true);
            $pdo->prepare("DELETE FROM produk WHERE id=?")->execute([$body['id']]);
            echo json_encode(['success' => true]);
            break;

        // ---- LAPORAN ----
        case 'laporan':
            $bulan = $_GET['bulan'] ?? date('m');
            $tahun = $_GET['tahun'] ?? date('Y');
            $stmt = $pdo->prepare("SELECT t.*, p.nama as nama_pelanggan, p.jenis as jenis_pelanggan
                FROM transaksi t JOIN pelanggan p ON t.pelanggan_id=p.id
                WHERE MONTH(t.tanggal)=? AND YEAR(t.tanggal)=? ORDER BY t.tanggal ASC");
            $stmt->execute([$bulan, $tahun]);
            $rows = $stmt->fetchAll();

            $summary = ['lunas'=>0,'piutang'=>0,'batal'=>0,'total_lunas'=>0,'total_poin'=>0];
            foreach ($rows as $r) {
                $summary[$r['status']] = ($summary[$r['status']]??0) + 1;
                if ($r['status']==='lunas') { $summary['total_lunas'] += $r['total_bayar']; $summary['total_poin'] += $r['poin_didapat']; }
            }
            echo json_encode(['success' => true, 'data' => $rows, 'summary' => $summary]);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Action tidak dikenal']);
    }
} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
