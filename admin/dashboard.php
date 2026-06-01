<?php
// admin/dashboard.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../auth/cek_admin.php';
require_once '../config/koneksi.php';

$nama_admin = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Admin';
$view = $_GET['view'] ?? '';
$success_admin = $_SESSION['success_admin'] ?? null;
$error_admin = $_SESSION['error_admin'] ?? null;
unset($_SESSION['success_admin'], $_SESSION['error_admin']);

$stmt_user = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'");
$total_user = (int) $stmt_user->fetchColumn();

$stmt_order = $pdo->query("SELECT COUNT(*) FROM orders");
$total_order = (int) $stmt_order->fetchColumn();

$stmt_pendapatan = $pdo->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status = 'paid'");
$total_pendapatan = (int) $stmt_pendapatan->fetchColumn();

$stmt_status = $pdo->query("SELECT status, COUNT(*) AS total FROM orders GROUP BY status");
$statusCounts = ['pending' => 0, 'paid' => 0, 'cancel' => 0];
foreach ($stmt_status->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $key = strtolower((string) $row['status']);
    if (isset($statusCounts[$key])) {
        $statusCounts[$key] = (int) $row['total'];
    }
}

$stmt_transaksi = $pdo->query("
    SELECT
        o.id_order,
        o.tanggal_order,
        o.total,
        o.status,
        o.bukti_bayar,
        u.nama,
        e.nama_event
    FROM orders o
    JOIN users u ON u.id_user = o.id_user
    LEFT JOIN order_detail od ON od.id_order = o.id_order
    LEFT JOIN tiket t ON t.id_tiket = od.id_tiket
    LEFT JOIN event e ON e.id_event = t.id_event
    ORDER BY o.tanggal_order DESC
    LIMIT 200
");
$data_transaksi = $stmt_transaksi->fetchAll(PDO::FETCH_ASSOC);

$stmt_tiket_terjual = $pdo->query("
    SELECT
        e.nama_event,
        t.nama_tiket,
        SUM(od.qty) AS total_tiket_terjual,
        SUM(od.subtotal) AS total_nilai
    FROM order_detail od
    JOIN orders o ON o.id_order = od.id_order
    JOIN tiket t ON t.id_tiket = od.id_tiket
    JOIN event e ON e.id_event = t.id_event
    WHERE o.status = 'paid'
    GROUP BY e.id_event, t.id_tiket
    ORDER BY total_tiket_terjual DESC
");
$data_tiket_terjual = $stmt_tiket_terjual->fetchAll(PDO::FETCH_ASSOC);

$data_user = [];
if ($view === 'users') {
    $stmt_data_user = $pdo->query("SELECT id_user, nama, email, role FROM users ORDER BY id_user DESC");
    $data_user = $stmt_data_user->fetchAll(PDO::FETCH_ASSOC);
}

$data_order = [];
if ($view === 'orders') {
    $stmt_data_order = $pdo->query("
        SELECT o.id_order, o.tanggal_order, o.total, o.status, u.nama, u.email
        FROM orders o
        JOIN users u ON u.id_user = o.id_user
        ORDER BY o.id_order DESC
    ");
    $data_order = $stmt_data_order->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - KelolaTiket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --sidebar-bg: #0f172a;
            --body-bg: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--body-bg);
            color: #1e293b;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--sidebar-bg);
            color: #94a3b8;
            padding: 24px;
            z-index: 100;
        }

        .sidebar-brand {
            color: #fff;
            font-size: 1.25rem;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 32px;
        }

        .nav-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .nav-menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .nav-menu-link:hover {
            background-color: rgba(255, 255, 255, 0.05);
            color: #f1f5f9;
        }

        .nav-menu-link.active {
            background-color: var(--primary);
            color: #fff;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .sidebar-logout {
            position: absolute;
            bottom: 24px;
            left: 24px;
            right: 24px;
        }

        .main-content {
            margin-left: 260px;
            padding: 40px;
        }

        .card-custom {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            background: #fff;
        }

        .card-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .card-link:hover .card-custom {
            transform: translateY(-2px);
            transition: 0.2s ease;
        }

        .table th {
            font-size: 12px;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.4px;
        }

        .table td {
            font-size: 0.92rem;
        }

        .table-search {
            max-width: 280px;
        }

        .pagination-info {
            font-size: 0.85rem;
            color: #64748b;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <a href="dashboard.php" class="sidebar-brand">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--primary)">
                <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
                <path d="M13 5v2" />
                <path d="M13 17v2" />
                <path d="M13 11v2" />
            </svg>
            <span>KelolaTiket</span>
        </a>
        <ul class="nav-menu">
            <li><a href="dashboard.php" class="nav-menu-link active"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="7" height="9" x="3" y="3" rx="1" />
                        <rect width="7" height="5" x="14" y="3" rx="1" />
                        <rect width="7" height="9" x="14" y="12" rx="1" />
                        <rect width="7" height="5" x="3" y="16" rx="1" />
                    </svg> Dashboard</a></li>
            <li><a href="venue.php" class="nav-menu-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                        <circle cx="12" cy="10" r="3" />
                    </svg> Kelola Venue</a></li>
            <li><a href="event.php" class="nav-menu-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                        <line x1="16" x2="16" y1="2" y2="6" />
                        <line x1="8" x2="8" y1="2" y2="6" />
                        <line x1="3" x2="21" y1="10" y2="10" />
                    </svg> Kelola Event</a></li>
            <li><a href="tiket.php" class="nav-menu-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
                    </svg> Kelola Tiket</a></li>
            <li><a href="voucher.php" class="nav-menu-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 5 5 15" />
                        <path d="M16 8 8 16" />
                        <path d="M8.5 8.5a1 1 0 1 0-1.41-1.42 1 1 0 0 0 1.41 1.42Zm7 7a1 1 0 1 0-1.42-1.42 1 1 0 0 0 1.42 1.42Z" />
                        <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v14Z" />
                    </svg> Kelola Voucher</a></li>
            <li><a href="checkin.php" class="nav-menu-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg> Check-in Tiket</a></li>
        </ul>
        <div class="sidebar-logout">
            <a href="../logout.php" class="nav-menu-link text-danger w-100" style="background: rgba(239, 68, 68, 0.1); color: #ef4444 !important;" onclick="return confirm('Yakin ingin keluar aplikasi?')">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                    <polyline points="16 17 21 12 16 7" />
                    <line x1="21" x2="9" y1="12" y2="12" />
                </svg> Keluar System
            </a>
        </div>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2 class="fw-bold text-dark m-0">Selamat Datang, <?= htmlspecialchars($nama_admin); ?>!</h2>
        </div>

        <?php if (!empty($success_admin)): ?><div class="alert alert-success"><?= htmlspecialchars($success_admin) ?></div><?php endif; ?>
        <?php if (!empty($error_admin)): ?><div class="alert alert-danger"><?= htmlspecialchars($error_admin) ?></div><?php endif; ?>

        <div class="row g-4 mb-4">
            <div class="col-md-4"><a href="dashboard.php?view=users" class="card-link">
                    <div class="card card-custom p-4 text-center">
                        <h6 class="text-secondary">Total User</h6>
                        <h2 class="fw-bold"><?= number_format($total_user) ?></h2><small class="text-primary">Lihat Detail</small>
                    </div>
                </a></div>
            <div class="col-md-4"><a href="dashboard.php?view=orders" class="card-link">
                    <div class="card card-custom p-4 text-center">
                        <h6 class="text-secondary">Total Order</h6>
                        <h2 class="fw-bold"><?= number_format($total_order) ?></h2><small class="text-primary">Lihat Detail</small>
                    </div>
                </a></div>
            <div class="col-md-4">
                <div class="card card-custom p-4 text-center">
                    <h6 class="text-secondary">Total Pendapatan</h6>
                    <h2 class="fw-bold">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></h2>
                </div>
            </div>
        </div>

        <div class="card card-custom p-4 mb-4">
            <div class="row g-4">
                <div class="col-md-6">
                    <h5 class="fw-bold mb-3">Grafik Status Order</h5><canvas id="chartStatusOrder" height="210"></canvas>
                </div>
                <div class="col-md-6">
                    <h5 class="fw-bold mb-3">Top Tiket Terjual</h5><canvas id="chartTiketTerjual" height="210"></canvas>
                </div>
            </div>
        </div>

        <?php if ($view === 'users'): ?>
            <div class="card card-custom p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold m-0">Detail Total User</h5><a href="dashboard.php" class="btn btn-sm btn-outline-secondary">Tutup Detail</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($data_user) > 0): foreach ($data_user as $u): ?><tr>
                                        <td><?= (int) $u['id_user'] ?></td>
                                        <td><?= htmlspecialchars($u['nama']) ?></td>
                                        <td><?= htmlspecialchars($u['email']) ?></td>
                                        <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($u['role']) ?></span></td>
                                    </tr><?php endforeach;
                                    else: ?><tr>
                                    <td colspan="4" class="text-center text-muted py-4">Data user belum tersedia.</td>
                                </tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($view === 'orders'): ?>
            <div class="card card-custom p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold m-0">Detail Total Order</h5><a href="dashboard.php" class="btn btn-sm btn-outline-secondary">Tutup Detail</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Order ID</th>
                                <th>User</th>
                                <th>Email</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($data_order) > 0): foreach ($data_order as $o): $statusO = strtolower((string) ($o['status'] ?? 'pending'));
                                    $badgeClassO = $statusO === 'paid' ? 'success' : ($statusO === 'cancel' ? 'danger' : 'warning text-dark'); ?><tr>
                                        <td>#<?= (int) $o['id_order'] ?></td>
                                        <td><?= htmlspecialchars($o['nama']) ?></td>
                                        <td><?= htmlspecialchars($o['email']) ?></td>
                                        <td><?= date('d M Y H:i', strtotime($o['tanggal_order'])) ?></td>
                                        <td>Rp <?= number_format((int) $o['total'], 0, ',', '.') ?></td>
                                        <td><span class="badge bg-<?= $badgeClassO ?>"><?= htmlspecialchars((string) ($o['status'] ?: 'pending')) ?></span></td>
                                    </tr><?php endforeach;
                                    else: ?><tr>
                                    <td colspan="6" class="text-center text-muted py-4">Data order belum tersedia.</td>
                                </tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <div class="card card-custom p-4 mb-4" id="transaksiReport">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold m-0">Data Transaksi</h5><small class="text-muted">Data terbaru</small>
            </div>
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-outline-danger" onclick="exportTablePdf('tableTransaksi', 'Laporan Transaksi')">Export PDF</button>
                    <button class="btn btn-sm btn-outline-success" onclick="exportTableCsv('tableTransaksi', 'laporan_transaksi.csv')">Export Excel</button>
                </div>
                <input type="text" class="form-control form-control-sm table-search" placeholder="Cari transaksi..." data-search-table="tableTransaksi">
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tableTransaksi">
                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>User</th>
                            <th>Event</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Bukti</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($data_transaksi) > 0): foreach ($data_transaksi as $trx): $status = strtolower((string) ($trx['status'] ?? 'pending'));
                                $badgeClass = $status === 'paid' ? 'success' : ($status === 'cancel' ? 'danger' : 'warning text-dark'); ?>
                                <tr>
                                    <td>#<?= (int) $trx['id_order'] ?></td>
                                    <td><?= htmlspecialchars($trx['nama']) ?></td>
                                    <td><?= htmlspecialchars($trx['nama_event'] ?? '-') ?></td>
                                    <td><?= date('d M Y H:i', strtotime($trx['tanggal_order'])) ?></td>
                                    <td>Rp <?= number_format((int) $trx['total'], 0, ',', '.') ?></td>
                                    <td><span class="badge bg-<?= $badgeClass ?>"><?= htmlspecialchars((string) ($trx['status'] ?: 'pending')) ?></span></td>
                                    <td><?php if (!empty($trx['bukti_bayar'])): ?><a href="../asset/bukti/<?= urlencode($trx['bukti_bayar']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">Lihat</a><?php else: ?><span class="text-muted">-</span><?php endif; ?></td>
                                    <td>
                                        <?php if (($trx['status'] ?? '') === 'pending' && !empty($trx['bukti_bayar'])): ?>
                                            <form action="update_status_order.php" method="POST" class="d-inline"><input type="hidden" name="id_order" value="<?= (int) $trx['id_order'] ?>"><input type="hidden" name="action" value="paid"><button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Konfirmasi order ini menjadi paid?')">Konfirmasi Paid</button></form>
                                            <form action="update_status_order.php" method="POST" class="d-inline"><input type="hidden" name="id_order" value="<?= (int) $trx['id_order'] ?>"><input type="hidden" name="action" value="cancel"><button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Batalkan order ini? Kuota tiket akan dikembalikan.')">Cancel</button></form>
                                        <?php elseif (($trx['status'] ?? '') === 'pending'): ?>
                                            <form action="update_status_order.php" method="POST" class="d-inline"><input type="hidden" name="id_order" value="<?= (int) $trx['id_order'] ?>"><input type="hidden" name="action" value="cancel"><button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Batalkan order ini? Kuota tiket akan dikembalikan.')">Cancel</button></form>
                                        <?php elseif (($trx['status'] ?? '') === 'paid'): ?><span class="badge bg-success">Terkonfirmasi (Paid)</span>
                                        <?php elseif (($trx['status'] ?? '') === 'cancel'): ?><span class="badge bg-danger">Dibatalkan (Cancel)</span>
                                        <?php else: ?><span class="badge bg-secondary">Status Tidak Diketahui</span><?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach;
                        else: ?><tr>
                                <td colspan="8" class="text-center text-muted py-4">Belum ada data transaksi.</td>
                            </tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <small class="pagination-info" data-page-info="tableTransaksi"></small>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-outline-secondary" data-page-prev="tableTransaksi">Prev</button>
                    <button class="btn btn-sm btn-outline-secondary" data-page-next="tableTransaksi">Next</button>
                </div>
            </div>
        </div>

        <div class="card card-custom p-4 mb-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold m-0">Data Tiket Terjual</h5><small class="text-muted">Berdasarkan order paid</small>
            </div>
            <div class="d-flex justify-content-end mb-3"><input type="text" class="form-control form-control-sm table-search" placeholder="Cari tiket terjual..." data-search-table="tableTiketTerjual"></div>
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tableTiketTerjual">
                    <thead class="table-light">
                        <tr>
                            <th>Event</th>
                            <th>Kategori Tiket</th>
                            <th>Total Terjual</th>
                            <th>Total Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($data_tiket_terjual) > 0): foreach ($data_tiket_terjual as $tt): ?><tr>
                                    <td><?= htmlspecialchars($tt['nama_event']) ?></td>
                                    <td><?= htmlspecialchars($tt['nama_tiket']) ?></td>
                                    <td><?= number_format((int) $tt['total_tiket_terjual']) ?></td>
                                    <td>Rp <?= number_format((int) $tt['total_nilai'], 0, ',', '.') ?></td>
                                </tr><?php endforeach;
                                else: ?><tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada tiket terjual.</td>
                            </tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <small class="pagination-info" data-page-info="tableTiketTerjual"></small>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-outline-secondary" data-page-prev="tableTiketTerjual">Prev</button>
                    <button class="btn btn-sm btn-outline-secondary" data-page-next="tableTiketTerjual">Next</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@3.8.2/dist/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const statusData = {
            labels: ['Pending', 'Paid', 'Cancel'],
            values: [<?= (int) $statusCounts['pending'] ?>, <?= (int) $statusCounts['paid'] ?>, <?= (int) $statusCounts['cancel'] ?>]
        };
        const topTiketData = {
            labels: <?= json_encode(array_slice(array_map(static function ($x) {
                        return ($x['nama_event'] ?? '-') . ' - ' . ($x['nama_tiket'] ?? '-');
                    }, $data_tiket_terjual), 0, 5)) ?>,
            values: <?= json_encode(array_map('intval', array_slice(array_column($data_tiket_terjual, 'total_tiket_terjual'), 0, 5))) ?>
        };
        new Chart(document.getElementById('chartStatusOrder'), {
            type: 'doughnut',
            data: {
                labels: statusData.labels,
                datasets: [{
                    data: statusData.values,
                    backgroundColor: ['#f59e0b', '#22c55e', '#ef4444']
                }]
            },
            options: {
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        new Chart(document.getElementById('chartTiketTerjual'), {
            type: 'bar',
            data: {
                labels: topTiketData.labels,
                datasets: [{
                    label: 'Jumlah Terjual',
                    data: topTiketData.values,
                    backgroundColor: '#4f46e5'
                }]
            },
            options: {
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        function exportTableCsv(tableId, filename) {
            const table = document.getElementById(tableId);
            const rows = Array.from(table.querySelectorAll('tr')).map((tr) => Array.from(tr.querySelectorAll('th,td')).map((cell) => `"${cell.innerText.replace(/"/g, '""')}"`).join(','));
            const blob = new Blob([rows.join('\n')], {
                type: 'text/csv;charset=utf-8;'
            });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = filename;
            link.click();
        }

        function exportTablePdf(tableId, title) {
            const {
                jsPDF
            } = window.jspdf;
            const doc = new jsPDF({
                orientation: 'landscape'
            });
            doc.text(title, 14, 12);
            doc.autoTable({
                html: `#${tableId}`,
                startY: 18,
                styles: {
                    fontSize: 8
                }
            });
            doc.save(`${title.replace(/\s+/g, '_').toLowerCase()}.pdf`);
        }

        function setupTable(tableId, pageSize) {
            const table = document.getElementById(tableId);
            const tbody = table.querySelector('tbody');
            const allRows = Array.from(tbody.querySelectorAll('tr'));
            const searchInput = document.querySelector(`[data-search-table="${tableId}"]`);
            const prevBtn = document.querySelector(`[data-page-prev="${tableId}"]`);
            const nextBtn = document.querySelector(`[data-page-next="${tableId}"]`);
            const pageInfo = document.querySelector(`[data-page-info="${tableId}"]`);
            let currentPage = 1;
            let filtered = [...allRows];

            function render() {
                const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
                currentPage = Math.min(currentPage, totalPages);
                const start = (currentPage - 1) * pageSize;
                const end = start + pageSize;
                allRows.forEach((row) => row.style.display = 'none');
                filtered.slice(start, end).forEach((row) => row.style.display = '');
                pageInfo.textContent = `Menampilkan ${filtered.length === 0 ? 0 : start + 1}-${Math.min(end, filtered.length)} dari ${filtered.length} data`;
                prevBtn.disabled = currentPage === 1;
                nextBtn.disabled = currentPage === totalPages;
            }

            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const q = this.value.trim().toLowerCase();
                    filtered = allRows.filter((row) => row.innerText.toLowerCase().includes(q));
                    currentPage = 1;
                    render();
                });
            }
            prevBtn.addEventListener('click', function() {
                if (currentPage > 1) {
                    currentPage--;
                    render();
                }
            });
            nextBtn.addEventListener('click', function() {
                const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
                if (currentPage < totalPages) {
                    currentPage++;
                    render();
                }
            });
            render();
        }

        setupTable('tableTransaksi', 10);
        setupTable('tableTiketTerjual', 8);
    </script>
</body>

</html>