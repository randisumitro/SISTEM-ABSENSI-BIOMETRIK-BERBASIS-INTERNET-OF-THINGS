<?php
session_start();
require_once 'functions.php';
requireLogin();

include 'db.php';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

// Filter
$filter_type = isset($_GET['type']) ? $_GET['type'] : 'all';
$filter_date = isset($_GET['date']) ? $_GET['date'] : '';

// Build query based on filter
if ($filter_type == 'system') {
    $table = 'system_logs';
    $join = "LEFT JOIN users u ON $table.user_id = u.id";
    $select = "$table.*, u.name as user_name";
} elseif ($filter_type == 'device') {
    $table = 'device_logs';
    $join = '';
    $select = "*";
} elseif ($filter_type == 'api') {
    $table = 'api_logs';
    $join = '';
    $select = "*";
} else {
    // Default to system logs
    $table = 'system_logs';
    $join = "LEFT JOIN users u ON $table.user_id = u.id";
    $select = "$table.*, u.name as user_name";
}

$where = "1=1";
if ($filter_date) {
    $where .= " AND DATE(created_at) = '$filter_date'";
}

// Get total count
$count_sql = "SELECT COUNT(*) as count FROM $table WHERE $where";
$total_records = $conn->query($count_sql)->fetch_assoc()['count'];
$total_pages = ceil($total_records / $limit);

// Get logs
$sql = "SELECT $select FROM $table $join WHERE $where ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);

// Get statistics
$stats = [
    'system' => $conn->query("SELECT COUNT(*) as count FROM system_logs")->fetch_assoc()['count'],
    'device' => $conn->query("SELECT COUNT(*) as count FROM device_logs")->fetch_assoc()['count'],
    'api' => $conn->query("SELECT COUNT(*) as count FROM api_logs")->fetch_assoc()['count']
];

// Get today's count
$today_count = $conn->query("SELECT COUNT(*) as count FROM $table WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Logs - Sistem Absensi Digital</title>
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
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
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
        
        .logo-section i { font-size: 48px; color: var(--secondary); }
        .logo-text h1 { font-size: 24px; font-weight: 700; }
        .logo-text p { font-size: 14px; opacity: 0.9; }
        
        .user-section { display: flex; align-items: center; gap: 15px; }
        .user-info { text-align: right; }
        .user-info .name { font-weight: 600; font-size: 14px; }
        .user-info .role { font-size: 12px; color: var(--secondary); }
        
        .user-avatar {
            width: 45px; height: 45px; border-radius: 50%; background: var(--secondary);
            display: flex; align-items: center; justify-content: center;
            color: var(--primary); font-size: 20px; border: 2px solid white;
        }
        
        .nav { background: rgba(255,255,255,0.05); padding: 0 30px; }
        .nav ul { display: flex; list-style: none; gap: 5px; }
        .nav a {
            display: flex; align-items: center; gap: 8px;
            padding: 15px 25px; color: white; text-decoration: none;
            font-size: 14px; font-weight: 500; transition: all 0.3s;
            border-bottom: 3px solid transparent;
        }
        .nav a:hover, .nav a.active {
            background: rgba(255,215,0,0.1); border-bottom-color: var(--secondary);
        }
        
        .main { padding: 30px; max-width: 1400px; margin: 0 auto; }
        
        .page-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 30px;
        }
        .page-title h2 { font-size: 28px; color: var(--primary); font-weight: 700; }
        .page-title p { color: #666; margin-top: 5px; }
        
        .academic-badge {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white; padding: 15px 25px; border-radius: 12px;
            margin-bottom: 25px; display: flex; align-items: center; gap: 15px;
        }
        .academic-badge i { font-size: 32px; color: var(--secondary); }
        
        .stats-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px; margin-bottom: 25px;
        }
        .stat-card {
            background: white; border-radius: 12px; padding: 20px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            display: flex; align-items: center; gap: 15px;
        }
        .stat-icon {
            width: 50px; height: 50px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px;
        }
        .stat-icon.blue { background: rgba(26,35,126,0.1); color: var(--primary); }
        .stat-icon.green { background: rgba(46,125,50,0.1); color: var(--success); }
        .stat-icon.orange { background: rgba(237,108,2,0.1); color: var(--warning); }
        .stat-value { font-size: 24px; font-weight: 700; color: var(--dark); }
        .stat-label { font-size: 13px; color: #666; }
        
        .filter-card {
            background: white; border-radius: 16px; padding: 20px 25px;
            margin-bottom: 25px; box-shadow: 0 2px 20px rgba(0,0,0,0.08);
        }
        .filter-grid {
            display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;
        }
        .form-group label {
            display: block; margin-bottom: 8px;
            color: #444; font-weight: 500; font-size: 14px;
        }
        .form-group select, .form-group input {
            padding: 10px 15px; border: 2px solid #e0e0e0;
            border-radius: 8px; font-size: 14px; min-width: 150px;
        }
        
        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px; border: none; border-radius: 8px;
            font-size: 14px; font-weight: 600; cursor: pointer;
            transition: all 0.3s; text-decoration: none;
        }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-secondary:hover { background: #5a6268; }
        
        .logs-card {
            background: white; border-radius: 16px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.08); overflow: hidden;
        }
        .logs-header {
            padding: 20px 25px; border-bottom: 1px solid #eee;
            display: flex; justify-content: space-between; align-items: center;
        }
        .logs-header h3 {
            font-size: 18px; color: var(--primary); font-weight: 600;
            display: flex; align-items: center; gap: 10px;
        }
        
        .table-container { overflow-x: auto; max-height: 600px; overflow-y: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: var(--light); position: sticky; top: 0; }
        th {
            padding: 15px 20px; text-align: left; font-size: 12px;
            font-weight: 600; color: #666; text-transform: uppercase;
            letter-spacing: 0.5px; border-bottom: 2px solid #ddd;
        }
        td {
            padding: 12px 20px; border-bottom: 1px solid #eee;
            font-size: 14px; vertical-align: top;
        }
        tbody tr:hover { background: var(--light); }
        
        .log-type {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 4px 12px; border-radius: 15px; font-size: 12px; font-weight: 600;
        }
        .type-login { background: rgba(46,125,50,0.1); color: var(--success); }
        .type-logout { background: rgba(158,158,158,0.1); color: #666; }
        .type-user { background: rgba(26,35,126,0.1); color: var(--primary); }
        .type-device { background: rgba(237,108,2,0.1); color: var(--warning); }
        .type-error { background: rgba(211,47,47,0.1); color: var(--danger); }
        
        .status-badge {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 600;
        }
        .status-success { background: #e8f5e9; color: var(--success); }
        .status-error { background: #ffebee; color: var(--danger); }
        .status-pending { background: #fff3e0; color: var(--warning); }
        
        .ip-address {
            font-family: monospace; font-size: 12px; color: #888;
            background: #f5f5f5; padding: 2px 8px; border-radius: 4px;
        }
        
        .timestamp {
            font-size: 13px; color: #666;
            display: flex; flex-direction: column;
        }
        .timestamp .date { font-weight: 500; color: var(--dark); }
        .timestamp .time { font-size: 12px; }
        
        .pagination {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 25px; border-top: 1px solid #eee;
        }
        .pagination-info { font-size: 14px; color: #666; }
        .pagination-links { display: flex; gap: 5px; }
        .pagination-links a, .pagination-links span {
            padding: 8px 14px; border-radius: 6px; font-size: 14px;
            text-decoration: none; min-width: 36px; text-align: center;
        }
        .pagination-links a {
            background: #f5f5f5; color: #444;
        }
        .pagination-links a:hover { background: #e0e0e0; }
        .pagination-links span {
            background: var(--primary); color: white; font-weight: 600;
        }
        
        .empty-state {
            text-align: center; padding: 60px 20px; color: #888;
        }
        .empty-state i { font-size: 48px; margin-bottom: 15px; color: #ccc; }
        
        .footer {
            text-align: center; padding: 30px;
            color: #888; font-size: 13px;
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
                    <div class="name"><?php echo $_SESSION['name'] ?? 'Admin'; ?></div>
                    <div class="role"><?php echo $_SESSION['role'] ?? 'Administrator'; ?></div>
                </div>
                <div class="user-avatar"><i class="fas fa-user"></i></div>
            </div>
        </div>
        <nav class="nav">
            <ul>
                <li><a href="index.php"><i class="fas fa-chart-dashboard"></i> Dashboard</a></li>
                <li><a href="ManageUsers.php"><i class="fas fa-users"></i> Kelola Personel</a></li>
                <li><a href="analytics.php"><i class="fas fa-chart-line"></i> Analytics</a></li>
                <li><a href="logs.php" class="active"><i class="fas fa-history"></i> Logs</a></li>
                <li><a href="export.php"><i class="fas fa-file-export"></i> Export</a></li>
            </ul>
        </nav>
    </header>

    <main class="main">
        <div class="academic-badge">
            <i class="fas fa-clipboard-list"></i>
            <div>
                <h3>Audit Trail & System Logs</h3>
                <p>Pencatatan aktivitas sistem untuk keamanan dan accountability</p>
            </div>
        </div>

        <div class="page-header">
            <div class="page-title">
                <h2>System Logs</h2>
                <p>Audit trail dan monitoring aktivitas</p>
            </div>
            <a href="logout.php" class="btn btn-secondary">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-desktop"></i></div>
                <div>
                    <div class="stat-value"><?php echo number_format($stats['system']); ?></div>
                    <div class="stat-label">System Logs</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange"><i class="fas fa-microchip"></i></div>
                <div>
                    <div class="stat-value"><?php echo number_format($stats['device']); ?></div>
                    <div class="stat-label">Device Logs</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-code"></i></div>
                <div>
                    <div class="stat-value"><?php echo number_format($stats['api']); ?></div>
                    <div class="stat-label">API Logs</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-calendar-day"></i></div>
                <div>
                    <div class="stat-value"><?php echo number_format($today_count); ?></div>
                    <div class="stat-label">Today</div>
                </div>
            </div>
        </div>

        <!-- Filter -->
        <div class="filter-card">
            <form method="GET" action="">
                <div class="filter-grid">
                    <div class="form-group">
                        <label>Log Type</label>
                        <select name="type" onchange="this.form.submit()">
                            <option value="system" <?php echo $filter_type=='system'?'selected':''; ?>>System Logs</option>
                            <option value="device" <?php echo $filter_type=='device'?'selected':''; ?>>Device Logs</option>
                            <option value="api" <?php echo $filter_type=='api'?'selected':''; ?>>API Logs</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Filter Date</label>
                        <input type="date" name="date" value="<?php echo $filter_date; ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="logs.php" class="btn btn-secondary">
                        <i class="fas fa-undo"></i> Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Logs Table -->
        <div class="logs-card">
            <div class="logs-header">
                <h3><i class="fas fa-list-alt"></i> 
                    <?php 
                    echo $filter_type == 'system' ? 'System Activity Logs' : 
                         ($filter_type == 'device' ? 'Device Activity Logs' : 'API Call Logs');
                    ?>
                </h3>
                <span style="background: var(--primary); color: white; padding: 5px 15px; border-radius: 20px; font-size: 13px;">
                    <?php echo $total_records; ?> records
                </span>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Timestamp</th>
                            <?php if ($filter_type == 'system'): ?>
                                <th>Action</th>
                                <th>User</th>
                                <th>Description</th>
                                <th>IP Address</th>
                            <?php elseif ($filter_type == 'device'): ?>
                                <th>Action</th>
                                <th>Device</th>
                                <th>Finger ID</th>
                                <th>Status</th>
                                <th>Message</th>
                            <?php else: ?>
                                <th>Endpoint</th>
                                <th>Method</th>
                                <th>Response Time</th>
                                <th>IP Address</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <div class="timestamp">
                                            <span class="date"><?php echo date('d M Y', strtotime($row['created_at'])); ?></span>
                                            <span class="time"><?php echo date('H:i:s', strtotime($row['created_at'])); ?></span>
                                        </div>
                                    </td>
                                    <?php if ($filter_type == 'system'): ?>
                                        <td>
                                            <?php 
                                            $type_class = 'type-user';
                                            if (strpos($row['action'], 'LOGIN') !== false) $type_class = 'type-login';
                                            elseif (strpos($row['action'], 'LOGOUT') !== false) $type_class = 'type-logout';
                                            elseif (strpos($row['action'], 'DEVICE') !== false) $type_class = 'type-device';
                                            elseif (strpos($row['action'], 'ERROR') !== false) $type_class = 'type-error';
                                            ?>
                                            <span class="log-type <?php echo $type_class; ?>">
                                                <i class="fas fa-<?php 
                                                    echo $type_class == 'type-login' ? 'sign-in-alt' : 
                                                         ($type_class == 'type-logout' ? 'sign-out-alt' : 
                                                         ($type_class == 'type-device' ? 'microchip' : 'circle')); 
                                                ?>"></i>
                                                <?php echo $row['action']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo $row['user_name'] ?? 'System'; ?></td>
                                        <td><?php echo $row['description']; ?></td>
                                        <td><span class="ip-address"><?php echo $row['ip_address']; ?></span></td>
                                    <?php elseif ($filter_type == 'device'): ?>
                                        <td>
                                            <span class="log-type type-device">
                                                <i class="fas fa-fingerprint"></i> <?php echo $row['action']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo $row['device_id']; ?></td>
                                        <td><?php echo $row['finger_id'] ?? '-'; ?></td>
                                        <td>
                                            <?php 
                                            $status_class = $row['status'] == 'SUCCESS' ? 'status-success' : 
                                                           ($row['status'] == 'ERROR' ? 'status-error' : 'status-pending');
                                            ?>
                                            <span class="status-badge <?php echo $status_class; ?>">
                                                <i class="fas fa-<?php echo $row['status']=='SUCCESS'?'check':'times'; ?>"></i>
                                                <?php echo $row['status']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo $row['message']; ?></td>
                                    <?php else: ?>
                                        <td><code style="background: #f5f5f5; padding: 4px 8px; border-radius: 4px; font-size: 12px;"><?php echo $row['endpoint']; ?></code></td>
                                        <td>
                                            <span style="background: <?php echo $row['method']=='GET'?'#e3f2fd':'#fff3e0'; ?>; color: <?php echo $row['method']=='GET'?'#1565c0':'#e65100'; ?>; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600;">
                                                <?php echo $row['method']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo $row['response_time_ms'] ? $row['response_time_ms'].'ms' : '-'; ?></td>
                                        <td><span class="ip-address"><?php echo $row['ip_address']; ?></span></td>
                                    <?php endif; ?>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="<?php echo $filter_type=='api'?5:6; ?>" class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>No logs found for the selected criteria</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <div class="pagination-info">
                    Showing <?php echo ($offset + 1); ?> - <?php echo min($offset + $limit, $total_records); ?> of <?php echo $total_records; ?> records
                </div>
                <div class="pagination-links">
                    <?php if ($page > 1): ?>
                        <a href="?type=<?php echo $filter_type; ?>&date=<?php echo $filter_date; ?>&page=<?php echo ($page - 1); ?>"><i class="fas fa-chevron-left"></i></a>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                        <?php if ($i == $page): ?>
                            <span><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?type=<?php echo $filter_type; ?>&date=<?php echo $filter_date; ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                        <a href="?type=<?php echo $filter_type; ?>&date=<?php echo $filter_date; ?>&page=<?php echo ($page + 1); ?>"><i class="fas fa-chevron-right"></i></a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2024 Sistem Absensi Digital Polsek | Tugas Akhir / Skripsi</p>
    </footer>
</body>
</html>
<?php $conn->close(); ?>
