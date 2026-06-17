<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

include 'db.php';

// Get filter parameters
$filter_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Build WHERE clause
$where = "WHERE DATE(a.checkin_time) = '$filter_date'";
if ($search != '') {
    $where .= " AND (u.name LIKE '%$search%' OR u.finger_id LIKE '%$search%')";
}

// Get statistics for filtered date
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$present_today = $conn->query("SELECT COUNT(DISTINCT user_id) as count FROM attendance WHERE DATE(checkin_time) = '$filter_date'")->fetch_assoc()['count'];
$today_attendance = $conn->query("SELECT COUNT(*) as count FROM attendance WHERE DATE(checkin_time) = '$filter_date'")->fetch_assoc()['count'];
$late_today = $conn->query("SELECT COUNT(DISTINCT user_id) as count FROM attendance WHERE DATE(checkin_time) = '$filter_date' AND TIME(checkin_time) > '08:00:00'")->fetch_assoc()['count'];

// Get total records for pagination
$total_records = $conn->query("SELECT COUNT(*) as count FROM attendance a JOIN users u ON a.user_id = u.id $where")->fetch_assoc()['count'];
$total_pages = ceil($total_records / $limit);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi Digital - Polsek</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1a237e;
            --primary-dark: #0d1642;
            --secondary: #ffd700;
            --accent: #c9a227;
            --light: #f5f7fa;
            --dark: #1a1a2e;
            --success: #2e7d32;
            --warning: #ed6c02;
            --danger: #d32f2f;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--light);
            min-height: 100vh;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        .header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 30px;
            border-bottom: 3px solid var(--secondary);
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo-section i {
            font-size: 48px;
            color: var(--secondary);
        }

        .logo-text h1 {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .logo-text p {
            font-size: 14px;
            opacity: 0.9;
            margin-top: 2px;
        }

        .user-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-info {
            text-align: right;
        }

        .user-info .name {
            font-weight: 600;
            font-size: 14px;
        }

        .user-info .role {
            font-size: 12px;
            opacity: 0.8;
            color: var(--secondary);
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: var(--secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 20px;
            border: 2px solid white;
        }

        /* Navigation */
        .nav {
            background: rgba(255,255,255,0.05);
            padding: 0 30px;
        }

        .nav ul {
            display: flex;
            list-style: none;
            gap: 5px;
        }

        .nav a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 15px 25px;
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            border-bottom: 3px solid transparent;
        }

        .nav a:hover,
        .nav a.active {
            background: rgba(255,215,0,0.1);
            border-bottom-color: var(--secondary);
        }

        /* Main Content */
        .main {
            padding: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Page Title */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title h2 {
            font-size: 28px;
            color: var(--primary);
            font-weight: 700;
        }

        .page-title p {
            color: #666;
            margin-top: 5px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(26,35,126,0.3);
        }

        .btn-success {
            background: var(--success);
            color: white;
        }

        .btn-success:hover {
            background: #1b5e20;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
            border-left: 4px solid var(--primary);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card.warning {
            border-left-color: var(--warning);
        }

        .stat-card.success {
            border-left-color: var(--success);
        }

        .stat-card.danger {
            border-left-color: var(--danger);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-card .stat-icon {
            background: rgba(26,35,126,0.1);
            color: var(--primary);
        }

        .stat-card.warning .stat-icon {
            background: rgba(237,108,2,0.1);
            color: var(--warning);
        }

        .stat-card.success .stat-icon {
            background: rgba(46,125,50,0.1);
            color: var(--success);
        }

        .stat-card.danger .stat-icon {
            background: rgba(211,47,47,0.1);
            color: var(--danger);
        }

        .stat-trend {
            font-size: 12px;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 600;
        }

        .stat-trend.up {
            background: rgba(46,125,50,0.1);
            color: var(--success);
        }

        .stat-value {
            font-size: 36px;
            font-weight: 700;
            color: var(--dark);
        }

        .stat-label {
            color: #666;
            font-size: 14px;
            margin-top: 5px;
        }

        /* Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
        }

        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .card-header {
            padding: 20px 25px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h3 {
            font-size: 18px;
            color: var(--primary);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-body {
            padding: 0;
        }

        /* Table */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: var(--light);
        }

        th {
            padding: 15px 20px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
        }

        tbody tr:hover {
            background: var(--light);
        }

        .user-info-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar-sm {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
        }

        .user-details .name {
            font-weight: 600;
            color: var(--dark);
        }

        .user-details .id {
            font-size: 12px;
            color: #888;
            margin-top: 2px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-in {
            background: rgba(46,125,50,0.1);
            color: var(--success);
        }

        .status-out {
            background: rgba(211,47,47,0.1);
            color: var(--danger);
        }

        .time-display {
            font-family: 'Courier New', monospace;
            font-size: 13px;
            color: #555;
        }

        /* Activity List */
        .activity-list {
            padding: 20px;
        }

        .activity-item {
            display: flex;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .activity-icon.in {
            background: rgba(46,125,50,0.1);
            color: var(--success);
        }

        .activity-icon.out {
            background: rgba(211,47,47,0.1);
            color: var(--danger);
        }

        .activity-content {
            flex: 1;
        }

        .activity-content p {
            font-size: 14px;
            color: var(--dark);
        }

        .activity-content span {
            font-size: 12px;
            color: #888;
            margin-top: 4px;
            display: block;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 30px;
            color: #888;
            font-size: 13px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .header-top {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .nav ul {
                flex-wrap: wrap;
                justify-content: center;
            }

            .nav a {
                padding: 12px 18px;
                font-size: 13px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .page-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-top">
            <div class="logo-section">
                <i class="fas fa-shield-alt"></i>
                <div class="logo-text">
                    <h1>SISTEM ABSENSI DIGITAL</h1>
                    <p>Polsek | Keamanan & Presisi</p>
                </div>
            </div>
            <div class="user-section">
                <div class="user-info">
                    <div class="name">AKBP. Bambang Setyono</div>
                    <div class="role">Kapolsek</div>
                </div>
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </div>
        <nav class="nav">
            <ul>
                <li><a href="index.php" class="active"><i class="fas fa-chart-dashboard"></i> Dashboard</a></li>
                <li><a href="ManageUsers.php"><i class="fas fa-users"></i> Kelola Personel</a></li>
                <li><a href="analytics.php"><i class="fas fa-chart-line"></i> Analytics</a></li>
                <li><a href="logs.php"><i class="fas fa-history"></i> Logs</a></li>
                <li><a href="export.php"><i class="fas fa-file-export"></i> Export</a></li>
            </ul>
        </nav>
    </header>

    <main class="main">
        <div class="page-header">
            <div class="page-title">
                <h2>Dashboard Absensi</h2>
                <p>Ringkasan data kehadiran personel</p>
            </div>
            <div>
                <a href="logout.php" class="btn btn-secondary" style="margin-right: 10px;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
                <a href="export.php" class="btn btn-success">
                    <i class="fas fa-download"></i> Export Laporan
                </a>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-card" style="background: white; border-radius: 16px; padding: 20px 25px; margin-bottom: 25px; box-shadow: 0 2px 20px rgba(0,0,0,0.08);">
            <form method="GET" action="" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 200px;">
                    <label style="display: block; margin-bottom: 8px; color: #444; font-weight: 500; font-size: 14px;">Tanggal</label>
                    <input type="date" name="date" value="<?php echo $filter_date; ?>" style="width: 100%; padding: 12px 16px; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 15px;">
                </div>
                <div style="flex: 2; min-width: 250px;">
                    <label style="display: block; margin-bottom: 8px; color: #444; font-weight: 500; font-size: 14px;">Cari Personel</label>
                    <input type="text" name="search" placeholder="Nama atau ID sidik jari..." value="<?php echo $search; ?>" style="width: 100%; padding: 12px 16px; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 15px;">
                </div>
                <button type="submit" class="btn btn-primary" style="padding: 12px 24px;">
                    <i class="fas fa-search"></i> Filter
                </button>
                <a href="index.php" class="btn btn-secondary" style="padding: 12px 24px; background: #6c757d; color: white; text-decoration: none; border-radius: 8px;">
                    <i class="fas fa-undo"></i> Reset
                </a>
            </form>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <span class="stat-trend up">Aktif</span>
                </div>
                <div class="stat-value"><?php echo $total_users; ?></div>
                <div class="stat-label">Total Personel Terdaftar</div>
            </div>

            <div class="stat-card success">
                <div class="stat-header">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="stat-value"><?php echo $present_today; ?></div>
                <div class="stat-label">Hadir Hari Ini</div>
            </div>

            <div class="stat-card warning">
                <div class="stat-header">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                <div class="stat-value"><?php echo $late_today; ?></div>
                <div class="stat-label">Terlambat (>08:00)</div>
            </div>

            <div class="stat-card danger">
                <div class="stat-header">
                    <div class="stat-icon">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                </div>
                <div class="stat-value"><?php echo $today_attendance; ?></div>
                <div class="stat-label">Total Check In/Out</div>
            </div>
        </div>

        <div class="content-grid">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-history"></i> Riwayat Absensi Terbaru</h3>
                </div>
                <div class="card-body">
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Personel</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT a.*, u.name, u.finger_id
                                        FROM attendance a
                                        JOIN users u ON a.user_id = u.id
                                        $where
                                        ORDER BY a.checkin_time DESC
                                        LIMIT $limit OFFSET $offset";
                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                    while($row = $result->fetch_assoc()) {
                                        $initial = strtoupper(substr($row['name'], 0, 1));
                                        echo "<tr>";
                                        echo "<td>
                                                <div class='user-info-cell'>
                                                    <div class='user-avatar-sm'>" . $initial . "</div>
                                                    <div class='user-details'>
                                                        <div class='name'>" . $row['name'] . "</div>
                                                        <div class='id'>ID: " . $row['finger_id'] . "</div>
                                                    </div>
                                                </div>
                                              </td>";
                                        echo "<td class='time-display'><i class='fas fa-sign-in-alt' style='color: var(--success); margin-right: 8px;'></i>" . $row['checkin_time'] . "</td>";
                                        echo "<td class='time-display'>";
                                        if ($row['checkout_time']) {
                                            echo "<i class='fas fa-sign-out-alt' style='color: var(--danger); margin-right: 8px;'></i>" . $row['checkout_time'];
                                        } else {
                                            echo "<span style='color: #aaa;'>-</span>";
                                        }
                                        echo "</td>";
                                        echo "<td><span class='status-badge " . ($row['checkout_time'] ? 'status-out' : 'status-in') . "'>
                                                <i class='fas fa-" . ($row['checkout_time'] ? 'circle-xmark' : 'circle-check') . "'></i>
                                                " . ($row['checkout_time'] ? 'Checked Out' : 'Checked In') . "
                                              </span></td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='4' style='text-align:center; padding: 40px; color: #888;'>Belum ada data absensi hari ini</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 20px; border-top: 1px solid #eee;">
                        <div style="font-size: 14px; color: #666;">
                            Menampilkan <?php echo ($offset + 1); ?> - <?php echo min($offset + $limit, $total_records); ?> dari <?php echo $total_records; ?> records
                        </div>
                        <div style="display: flex; gap: 5px;">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?php echo ($page - 1); ?>&date=<?php echo $filter_date; ?>&search=<?php echo $search; ?>" style="padding: 8px 16px; background: #f5f5f5; color: #444; text-decoration: none; border-radius: 6px; font-size: 14px;">
                                    <i class="fas fa-chevron-left"></i> Prev
                                </a>
                            <?php endif; ?>

                            <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                                <?php if ($i == $page): ?>
                                    <span style="padding: 8px 16px; background: var(--primary); color: white; border-radius: 6px; font-size: 14px; font-weight: 600;"><?php echo $i; ?></span>
                                <?php else: ?>
                                    <a href="?page=<?php echo $i; ?>&date=<?php echo $filter_date; ?>&search=<?php echo $search; ?>" style="padding: 8px 16px; background: #f5f5f5; color: #444; text-decoration: none; border-radius: 6px; font-size: 14px;"><?php echo $i; ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($page < $total_pages): ?>
                                <a href="?page=<?php echo ($page + 1); ?>&date=<?php echo $filter_date; ?>&search=<?php echo $search; ?>" style="padding: 8px 16px; background: #f5f5f5; color: #444; text-decoration: none; border-radius: 6px; font-size: 14px;">
                                    Next <i class="fas fa-chevron-right"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-bolt"></i> Aktivitas Real-time</h3>
                </div>
                <div class="activity-list">
                    <?php
                    $sql = "SELECT a.*, u.name
                            FROM attendance a
                            JOIN users u ON a.user_id = u.id
                            ORDER BY a.id DESC LIMIT 5";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            $is_out = !empty($row['checkout_time']);
                            $time = $is_out ? $row['checkout_time'] : $row['checkin_time'];
                            $action = $is_out ? 'Check Out' : 'Check In';
                            echo "<div class='activity-item'>
                                    <div class='activity-icon " . ($is_out ? 'out' : 'in') . "'>
                                        <i class='fas fa-" . ($is_out ? 'sign-out-alt' : 'sign-in-alt') . "'></i>
                                    </div>
                                    <div class='activity-content'>
                                        <p><strong>" . $row['name'] . "</strong> melakukan " . $action . "</p>
                                        <span>" . $time . "</span>
                                    </div>
                                  </div>";
                        }
                    } else {
                        echo "<p style='text-align:center; color: #888; padding: 20px;'>Belum ada aktivitas</p>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2024 Sistem Absensi Digital Polsek | Dikembangkan untuk Modernisasi Administrasi</p>
    </footer>
</body>
</html>
<?php $conn->close(); ?>
