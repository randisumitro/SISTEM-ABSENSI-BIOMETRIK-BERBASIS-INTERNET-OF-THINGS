<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

include 'db.php';

// Get date range
$range = isset($_GET['range']) ? $_GET['range'] : '7'; // days
$start_date = date('Y-m-d', strtotime("-$range days"));
$end_date = date('Y-m-d');

// Statistics queries
$daily_stats = $conn->query("SELECT DATE(checkin_time) as date, COUNT(DISTINCT user_id) as users, COUNT(*) as total FROM attendance WHERE DATE(checkin_time) BETWEEN '$start_date' AND '$end_date' GROUP BY DATE(checkin_time) ORDER BY date");

$hourly_stats = $conn->query("SELECT HOUR(checkin_time) as hour, COUNT(*) as count FROM attendance WHERE DATE(checkin_time) BETWEEN '$start_date' AND '$end_date' GROUP BY HOUR(checkin_time) ORDER BY hour");

$top_users = $conn->query("SELECT u.name, COUNT(*) as attendance_count FROM attendance a JOIN users u ON a.user_id = u.id WHERE DATE(a.checkin_time) BETWEEN '$start_date' AND '$end_date' GROUP BY a.user_id ORDER BY attendance_count DESC LIMIT 10");

$ontime_stats = $conn->query("SELECT 
    SUM(CASE WHEN TIME(checkin_time) <= '08:00:00' THEN 1 ELSE 0 END) as ontime,
    SUM(CASE WHEN TIME(checkin_time) > '08:00:00' THEN 1 ELSE 0 END) as late,
    COUNT(*) as total 
FROM attendance 
WHERE DATE(checkin_time) BETWEEN '$start_date' AND '$end_date'")->fetch_assoc();

$avg_duration = $conn->query("SELECT AVG(TIMESTAMPDIFF(MINUTE, checkin_time, checkout_time)) as avg_minutes FROM attendance WHERE checkout_time IS NOT NULL AND DATE(checkin_time) BETWEEN '$start_date' AND '$end_date'")->fetch_assoc()['avg_minutes'];

$total_personel = $conn->query("SELECT COUNT(*) as count FROM users WHERE status='1'")->fetch_assoc()['count'];

// Prepare data for charts
$dates = [];
$user_counts = [];
$total_counts = [];
while($row = $daily_stats->fetch_assoc()) {
    $dates[] = date('d M', strtotime($row['date']));
    $user_counts[] = $row['users'];
    $total_counts[] = $row['total'];
}

$hours = [];
$hour_counts = [];
for($i = 0; $i < 24; $i++) {
    $hours[] = sprintf("%02d:00", $i);
    $hour_counts[] = 0;
}
$hourly_stats->data_seek(0);
while($row = $hourly_stats->fetch_assoc()) {
    $hour_counts[$row['hour']] = $row['count'];
}

$top_names = [];
$top_counts = [];
while($row = $top_users->fetch_assoc()) {
    $top_names[] = $row['name'];
    $top_counts[] = $row['attendance_count'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics & Statistik - Sistem Absensi Digital</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        
        .main {
            padding: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }
        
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
        
        .filter-bar {
            display: flex;
            gap: 10px;
        }
        
        .filter-bar select {
            padding: 10px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            background: white;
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
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
            border-left: 4px solid var(--primary);
        }
        
        .stat-card.success { border-left-color: var(--success); }
        .stat-card.warning { border-left-color: var(--warning); }
        .stat-card.danger { border-left-color: var(--danger); }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
            background: rgba(26,35,126,0.1);
            color: var(--primary);
        }
        
        .stat-card.success .stat-icon { background: rgba(46,125,50,0.1); color: var(--success); }
        .stat-card.warning .stat-icon { background: rgba(237,108,2,0.1); color: var(--warning); }
        .stat-card.danger .stat-icon { background: rgba(211,47,47,0.1); color: var(--danger); }
        
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: var(--dark);
        }
        
        .stat-label {
            color: #666;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .chart-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .chart-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
        }
        
        .chart-header {
            margin-bottom: 20px;
        }
        
        .chart-header h3 {
            font-size: 18px;
            color: var(--primary);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .chart-container {
            position: relative;
            height: 300px;
        }
        
        .full-width {
            grid-column: 1 / -1;
        }
        
        .footer {
            text-align: center;
            padding: 30px;
            color: #888;
            font-size: 13px;
        }
        
        .academic-badge {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 15px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .academic-badge i {
            font-size: 32px;
            color: var(--secondary);
        }
        
        .academic-badge h3 {
            font-size: 18px;
            margin-bottom: 3px;
        }
        
        .academic-badge p {
            font-size: 13px;
            opacity: 0.9;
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
                <li><a href="analytics.php" class="active"><i class="fas fa-chart-line"></i> Analytics</a></li>
                <li><a href="export.php"><i class="fas fa-file-export"></i> Export Laporan</a></li>
            </ul>
        </nav>
    </header>

    <main class="main">
        <div class="academic-badge">
            <i class="fas fa-graduation-cap"></i>
            <div>
                <h3>Modul Analytics Akademik</h3>
                <p>Visualisasi data dan statistik untuk analisis performa absensi</p>
            </div>
        </div>

        <div class="page-header">
            <div class="page-title">
                <h2>Statistik & Analisis</h2>
                <p>Analisis data absensi personel</p>
            </div>
            <div class="filter-bar">
                <select onchange="window.location.href='?range='+this.value">
                    <option value="7" <?php echo $range=='7'?'selected':''; ?>>7 Hari Terakhir</option>
                    <option value="14" <?php echo $range=='14'?'selected':''; ?>>14 Hari Terakhir</option>
                    <option value="30" <?php echo $range=='30'?'selected':''; ?>>30 Hari Terakhir</option>
                    <option value="90" <?php echo $range=='90'?'selected':''; ?>>3 Bulan Terakhir</option>
                </select>
                <a href="logout.php" class="btn btn-secondary">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>

        <!-- Summary Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-value"><?php echo $total_personel; ?></div>
                <div class="stat-label">Total Personel Aktif</div>
            </div>
            <div class="stat-card success">
                <div class="stat-icon"><i class="fas fa-user-check"></i></div>
                <div class="stat-value"><?php echo round(($ontime_stats['ontime'] / max($ontime_stats['total'], 1)) * 100); ?>%</div>
                <div class="stat-label">Tepat Waktu (On Time)</div>
            </div>
            <div class="stat-card warning">
                <div class="stat-icon"><i class="fas fa-user-clock"></i></div>
                <div class="stat-value"><?php echo round(($ontime_stats['late'] / max($ontime_stats['total'], 1)) * 100); ?>%</div>
                <div class="stat-label">Terlambat (Late)</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-value"><?php echo $avg_duration ? round($avg_duration) : 0; ?>m</div>
                <div class="stat-label">Rata-rata Durasi Kerja</div>
            </div>
        </div>

        <!-- Charts -->
        <div class="chart-grid">
            <div class="chart-card">
                <div class="chart-header">
                    <h3><i class="fas fa-chart-bar"></i> Kehadiran Harian</h3>
                </div>
                <div class="chart-container">
                    <canvas id="dailyChart"></canvas>
                </div>
            </div>

            <div class="chart-card">
                <div class="chart-header">
                    <h3><i class="fas fa-chart-pie"></i> Distribusi Check-in per Jam</h3>
                </div>
                <div class="chart-container">
                    <canvas id="hourlyChart"></canvas>
                </div>
            </div>

            <div class="chart-card full-width">
                <div class="chart-header">
                    <h3><i class="fas fa-trophy"></i> Top 10 Personel dengan Kehadiran Terbanyak</h3>
                </div>
                <div class="chart-container">
                    <canvas id="topUsersChart"></canvas>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2024 Sistem Absensi Digital Polsek | Tugas Akhir / Skripsi</p>
    </footer>

    <script>
        // Daily Chart
        const dailyCtx = document.getElementById('dailyChart').getContext('2d');
        new Chart(dailyCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($dates); ?>,
                datasets: [{
                    label: 'Personel Hadir',
                    data: <?php echo json_encode($user_counts); ?>,
                    borderColor: '#1a237e',
                    backgroundColor: 'rgba(26,35,126,0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Total Check-in',
                    data: <?php echo json_encode($total_counts); ?>,
                    borderColor: '#ffd700',
                    backgroundColor: 'rgba(255,215,0,0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Hourly Chart
        const hourlyCtx = document.getElementById('hourlyChart').getContext('2d');
        new Chart(hourlyCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($hours); ?>,
                datasets: [{
                    label: 'Jumlah Check-in',
                    data: <?php echo json_encode($hour_counts); ?>,
                    backgroundColor: 'rgba(26,35,126,0.8)',
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Top Users Chart
        const topCtx = document.getElementById('topUsersChart').getContext('2d');
        new Chart(topCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($top_names); ?>,
                datasets: [{
                    label: 'Jumlah Kehadiran',
                    data: <?php echo json_encode($top_counts); ?>,
                    backgroundColor: [
                        '#1a237e', '#283593', '#3949ab', '#3f51b5', '#5c6bc0',
                        '#7986cb', '#9fa8da', '#c5cae9', '#e8eaf6', '#ffd700'
                    ],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
