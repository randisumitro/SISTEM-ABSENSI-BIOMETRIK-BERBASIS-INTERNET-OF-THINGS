<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

include 'db.php';

// Handle actual Excel export
if (isset($_GET['download']) && $_GET['download'] == 'excel') {
    $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
    $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
    $search = isset($_GET['search']) ? $_GET['search'] : '';

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=laporan_absensi_" . $start_date . "_sampai_" . $end_date . ".xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    echo "<table border='1'>";
    echo "<tr>
            <th>No</th>
            <th>ID Sidik Jari</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Tanggal</th>
            <th>Check In</th>
            <th>Check Out</th>
            <th>Durasi</th>
            <th>Status</th>
          </tr>";

    $where = "WHERE DATE(a.checkin_time) BETWEEN '$start_date' AND '$end_date'";
    if ($search != '') {
        $where .= " AND (u.name LIKE '%$search%' OR u.finger_id LIKE '%$search%')";
    }

    $sql = "SELECT a.*, u.name, u.finger_id, u.email, u.phone,
            TIMESTAMPDIFF(MINUTE, a.checkin_time, a.checkout_time) as duration_minutes
            FROM attendance a
            JOIN users u ON a.user_id = u.id
            $where
            ORDER BY a.checkin_time DESC";
    $result = $conn->query($sql);
    $no = 1;

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . $row['finger_id'] . "</td>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . ($row['email'] ? $row['email'] : '-') . "</td>";
            echo "<td>" . ($row['phone'] ? $row['phone'] : '-') . "</td>";
            echo "<td>" . date('d/m/Y', strtotime($row['checkin_time'])) . "</td>";
            echo "<td>" . date('H:i:s', strtotime($row['checkin_time'])) . "</td>";
            echo "<td>" . ($row['checkout_time'] ? date('H:i:s', strtotime($row['checkout_time'])) : '-') . "</td>";
            if ($row['duration_minutes']) {
                $hours = floor($row['duration_minutes'] / 60);
                $mins = $row['duration_minutes'] % 60;
                echo "<td>" . $hours . " jam " . $mins . " menit</td>";
            } else {
                echo "<td>-</td>";
            }
            $status = $row['checkout_time'] ? 'Complete' : 'In Progress';
            echo "<td>" . $status . "</td>";
            echo "</tr>";
        }
    }

    echo "</table>";
    $conn->close();
    exit();
}

// Get filter parameters
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-7 days'));
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Build query
$where = "WHERE DATE(a.checkin_time) BETWEEN '$start_date' AND '$end_date'";
if ($search != '') {
    $where .= " AND (u.name LIKE '%$search%' OR u.finger_id LIKE '%$search%')";
}

// Get data for preview
$sql = "SELECT a.*, u.name, u.finger_id, u.email, u.phone,
        TIMESTAMPDIFF(MINUTE, a.checkin_time, a.checkout_time) as duration_minutes
        FROM attendance a
        JOIN users u ON a.user_id = u.id
        $where
        ORDER BY a.checkin_time DESC LIMIT 100";
$result = $conn->query($sql);

// Get summary statistics
$total_records = $conn->query("SELECT COUNT(*) as count FROM attendance a $where")->fetch_assoc()['count'];
$total_personel = $conn->query("SELECT COUNT(DISTINCT user_id) as count FROM attendance a $where")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export Laporan - Sistem Absensi Digital</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1a237e;
            --primary-dark: #0d1642;
            --secondary: #ffd700;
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
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: var(--light);
            min-height: 100vh;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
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
        }

        .logo-text p {
            font-size: 14px;
            opacity: 0.9;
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

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h2 {
            font-size: 28px;
            color: var(--primary);
            font-weight: 700;
        }

        .page-header p {
            color: #666;
            margin-top: 5px;
        }

        /* Filter Card */
        .filter-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
        }

        .filter-title {
            font-size: 18px;
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #444;
            font-weight: 500;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
        }

        .filter-actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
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
            transform: translateY(-2px);
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            background: #b71c1c;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            border-left: 4px solid var(--primary);
        }

        .stat-card.success {
            border-left-color: var(--success);
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark);
        }

        .stat-label {
            color: #666;
            font-size: 14px;
            margin-top: 5px;
        }

        /* Preview Card */
        .preview-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .preview-header {
            padding: 20px 25px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .preview-header h3 {
            font-size: 18px;
            color: var(--primary);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .record-count {
            background: var(--primary);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .table-container {
            overflow-x: auto;
            max-height: 500px;
            overflow-y: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: var(--light);
            position: sticky;
            top: 0;
        }

        th {
            padding: 15px 20px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #ddd;
        }

        td {
            padding: 12px 20px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        tbody tr:hover {
            background: var(--light);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar-sm {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 12px;
        }

        .user-details .name {
            font-weight: 600;
            color: var(--dark);
        }

        .user-details .id {
            font-size: 12px;
            color: #888;
        }

        .time-in {
            color: var(--success);
            font-weight: 500;
        }

        .time-out {
            color: var(--danger);
            font-weight: 500;
        }

        .duration {
            background: rgba(26,35,126,0.1);
            color: var(--primary);
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-complete {
            background: rgba(46,125,50,0.1);
            color: var(--success);
        }

        .status-inprogress {
            background: rgba(237,108,2,0.1);
            color: var(--warning);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #888;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            color: #ccc;
        }

        .footer {
            text-align: center;
            padding: 30px;
            color: #888;
            font-size: 13px;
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

            .filter-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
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
                <li><a href="index.php"><i class="fas fa-chart-dashboard"></i> Dashboard</a></li>
                <li><a href="ManageUsers.php"><i class="fas fa-users"></i> Kelola Personel</a></li>
                <li><a href="analytics.php"><i class="fas fa-chart-line"></i> Analytics</a></li>
                <li><a href="logs.php"><i class="fas fa-history"></i> Logs</a></li>
                <li><a href="export.php" class="active"><i class="fas fa-file-export"></i> Export</a></li>
            </ul>
        </nav>
    </header>

    <main class="main">
        <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h2>Export Laporan Absensi</h2>
                <p>Preview dan download laporan kehadiran personel</p>
            </div>
            <div>
                <a href="logout.php" class="btn btn-secondary" style="background: #6c757d; color: white; text-decoration: none;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-card">
            <div class="filter-title">
                <i class="fas fa-filter"></i> Filter Data
            </div>
            <form method="GET" action="">
                <div class="filter-grid">
                    <div class="form-group">
                        <label for="start_date">Tanggal Mulai</label>
                        <input type="date" id="start_date" name="start_date" value="<?php echo $start_date; ?>">
                    </div>
                    <div class="form-group">
                        <label for="end_date">Tanggal Akhir</label>
                        <input type="date" id="end_date" name="end_date" value="<?php echo $end_date; ?>">
                    </div>
                    <div class="form-group">
                        <label for="search">Cari Personel</label>
                        <input type="text" id="search" name="search" placeholder="Nama atau ID..." value="<?php echo $search; ?>">
                    </div>
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Tampilkan Data
                    </button>
                    <a href="?download=excel&start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>&search=<?php echo $search; ?>" class="btn btn-success">
                        <i class="fas fa-file-excel"></i> Excel
                    </a>
                    <a href="export_pdf.php?start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>" class="btn btn-danger" target="_blank">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>
                    <a href="export.php" class="btn btn-secondary">
                        <i class="fas fa-undo"></i> Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Stats Summary -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?php echo $total_records; ?></div>
                <div class="stat-label">Total Records</div>
            </div>
            <div class="stat-card success">
                <div class="stat-value"><?php echo $total_personel; ?></div>
                <div class="stat-label">Personel Unik</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo date('d/m/Y', strtotime($start_date)); ?></div>
                <div class="stat-label">Dari Tanggal</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo date('d/m/Y', strtotime($end_date)); ?></div>
                <div class="stat-label">Sampai Tanggal</div>
            </div>
        </div>

        <!-- Preview Table -->
        <div class="preview-card">
            <div class="preview-header">
                <h3><i class="fas fa-table"></i> Preview Data (Max 100 records)</h3>
                <span class="record-count"><?php echo $result->num_rows; ?> records</span>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Personel</th>
                            <th>Tanggal</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Durasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result->num_rows > 0) {
                            $no = 1;
                            while($row = $result->fetch_assoc()) {
                                $initial = strtoupper(substr($row['name'], 0, 1));
                                $status_class = $row['checkout_time'] ? 'status-complete' : 'status-inprogress';
                                $status_text = $row['checkout_time'] ? 'Complete' : 'In Progress';
                                echo "<tr>";
                                echo "<td>" . $no++ . "</td>";
                                echo "<td>
                                        <div class='user-info'>
                                            <div class='user-avatar-sm'>" . $initial . "</div>
                                            <div class='user-details'>
                                                <div class='name'>" . $row['name'] . "</div>
                                                <div class='id'>ID: " . $row['finger_id'] . "</div>
                                            </div>
                                        </div>
                                      </td>";
                                echo "<td>" . date('d/m/Y', strtotime($row['checkin_time'])) . "</td>";
                                echo "<td class='time-in'><i class='fas fa-sign-in-alt'></i> " . date('H:i:s', strtotime($row['checkin_time'])) . "</td>";
                                if ($row['checkout_time']) {
                                    echo "<td class='time-out'><i class='fas fa-sign-out-alt'></i> " . date('H:i:s', strtotime($row['checkout_time'])) . "</td>";
                                } else {
                                    echo "<td style='color: #aaa;'>-</td>";
                                }
                                if ($row['duration_minutes']) {
                                    $hours = floor($row['duration_minutes'] / 60);
                                    $mins = $row['duration_minutes'] % 60;
                                    echo "<td><span class='duration'>" . $hours . "j " . $mins . "m</span></td>";
                                } else {
                                    echo "<td style='color: #aaa;'>-</td>";
                                }
                                echo "<td><span class='status-badge " . $status_class . "'><i class='fas fa-" . ($row['checkout_time'] ? 'check-circle' : 'clock') . "'></i> " . $status_text . "</span></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7'>
                                    <div class='empty-state'>
                                        <i class='fas fa-inbox'></i>
                                        <p>Tidak ada data untuk ditampilkan</p>
                                    </div>
                                  </td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2024 Sistem Absensi Digital Polsek | Dikembangkan untuk Modernisasi Administrasi</p>
    </footer>
</body>
</html>
<?php $conn->close(); ?>
