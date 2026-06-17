<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

include 'db.php';
include 'functions.php';

// Add new user
if (isset($_POST['add_user'])) {
    $name = $_POST['name'];
    $finger_id = $_POST['finger_id'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO users (name, finger_id, email, phone, add_fingerid, status)
            VALUES ('$name', '$finger_id', '$email', '$phone', '1', '0')";

    if ($conn->query($sql) === TRUE) {
        $success = "Personel berhasil ditambahkan! Silakan scan sidik jari di device.";
        // Log activity
        logActivity('ADD_USER', "Menambahkan personel baru: $name (Finger ID: $finger_id)");
    } else {
        $error = "Error: " . $conn->error;
        logActivity('ADD_USER_FAILED', "Gagal menambahkan personel: $name - " . $conn->error);
    }
    header("Location: ManageUsers.php");
    exit();
}

// Delete user
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // Get user info before delete for logging
    $user_info = $conn->query("SELECT name, finger_id FROM users WHERE id='$id'")->fetch_assoc();
    $sql = "UPDATE users SET del_fingerid='1' WHERE id='$id'";
    if ($conn->query($sql) === TRUE) {
        logActivity('DELETE_USER', "Menghapus personel: {$user_info['name']} (Finger ID: {$user_info['finger_id']})");
        header("Location: ManageUsers.php?deleted=1");
        exit();
    } else {
        $error = "Error: " . $conn->error;
        logActivity('DELETE_USER_FAILED', "Gagal menghapus personel ID $id - " . $conn->error);
    }
}

// Delete user from database
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    // Get user info before delete for logging
    $user_info = $conn->query("SELECT name, finger_id FROM users WHERE id='$id'")->fetch_assoc();
    $sql = "DELETE FROM users WHERE id='$id'";
    if ($conn->query($sql) === TRUE) {
        logActivity('REMOVE_USER', "Menghapus personel: {$user_info['name']} (Finger ID: {$user_info['finger_id']})");
        header("Location: ManageUsers.php?removed=1");
        exit();
    } else {
        $error = "Error: " . $conn->error;
        logActivity('REMOVE_USER_FAILED', "Gagal menghapus personel ID $id - " . $conn->error);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Personel - Sistem Absensi Digital</title>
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

        .btn-danger {
            background: var(--danger);
            color: white;
            padding: 8px 16px;
            font-size: 13px;
        }

        .btn-danger:hover {
            background: #b71c1c;
        }

        .btn-warning {
            background: var(--warning);
            color: white;
            padding: 8px 16px;
            font-size: 13px;
        }

        .btn-warning:hover {
            background: #e65100;
        }

        /* Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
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
            padding: 25px;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #444;
            font-weight: 500;
            font-size: 14px;
        }

        .input-icon {
            position: relative;
        }

        .input-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
        }

        input[type="text"],
        input[type="email"],
        input[type="number"] {
            width: 100%;
            padding: 14px 16px;
            padding-left: 45px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: var(--primary);
        }

        /* Info Box */
        .info-box {
            background: linear-gradient(135deg, rgba(26,35,126,0.05) 0%, rgba(26,35,126,0.1) 100%);
            border-left: 4px solid var(--primary);
            padding: 20px;
            margin-bottom: 25px;
            border-radius: 0 12px 12px 0;
        }

        .info-box p {
            color: #555;
            line-height: 1.7;
            font-size: 14px;
        }

        .info-box strong {
            color: var(--primary);
            display: block;
            margin-bottom: 8px;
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

        .status-active {
            background: rgba(46,125,50,0.1);
            color: var(--success);
        }

        .status-pending {
            background: rgba(237,108,2,0.1);
            color: var(--warning);
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        /* Empty State */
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

            .actions {
                flex-direction: column;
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
                <li><a href="index.php"><i class="fas fa-chart-dashboard"></i> Dashboard</a></li>
                <li><a href="ManageUsers.php" class="active"><i class="fas fa-users"></i> Kelola Personel</a></li>
                <li><a href="analytics.php"><i class="fas fa-chart-line"></i> Analytics</a></li>
                <li><a href="logs.php"><i class="fas fa-history"></i> Logs</a></li>
                <li><a href="export.php"><i class="fas fa-file-export"></i> Export</a></li>
            </ul>
        </nav>
    </header>

    <main class="main">
        <div class="page-header">
            <div class="page-title">
                <h2>Kelola Personel</h2>
                <p>Daftar dan registrasi anggota personel</p>
            </div>
            <div>
                <a href="logout.php" class="btn btn-secondary" style="background: #6c757d; color: white; text-decoration: none; padding: 12px 24px; border-radius: 8px; margin-right: 10px;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>

        <div class="content-grid">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-user-plus"></i> Tambah Personel Baru</h3>
                </div>
                <div class="card-body">
                    <div class="info-box">
                        <p><strong>Panduan Pendaftaran Sidik Jari:</strong></p>
                        <p>1. Isi form dengan data lengkap personel</p>
                        <p>2. Tentukan ID sidik jari (1-127)</p>
                        <p>3. Klik "Tambah Personel"</p>
                        <p>4. Tempelkan jari pada sensor untuk scan</p>
                    </div>

                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="name">Nama Lengkap</label>
                            <div class="input-icon">
                                <i class="fas fa-user"></i>
                                <input type="text" id="name" name="name" placeholder="Masukkan nama lengkap" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="finger_id">ID Sidik Jari (1-127)</label>
                            <div class="input-icon">
                                <i class="fas fa-fingerprint"></i>
                                <input type="number" id="finger_id" name="finger_id" min="1" max="127" placeholder="Nomor ID sidik jari" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <div class="input-icon">
                                <i class="fas fa-envelope"></i>
                                <input type="email" id="email" name="email" placeholder="email@polri.go.id">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="phone">Nomor Telepon</label>
                            <div class="input-icon">
                                <i class="fas fa-phone"></i>
                                <input type="text" id="phone" name="phone" placeholder="Nomor telepon">
                            </div>
                        </div>
                        <button type="submit" name="add_user" class="btn btn-primary" style="width: 100%; justify-content: center;">
                            <i class="fas fa-plus"></i> Tambah Personel
                        </button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-list"></i> Daftar Personel Terdaftar</h3>
                </div>
                <div class="card-body" style="padding: 0;">
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Personel</th>
                                    <th>ID Sidik Jari</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT * FROM users ORDER BY id DESC";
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
                                                        <div class='id'>ID: " . $row['id'] . "</div>
                                                    </div>
                                                </div>
                                              </td>";
                                        echo "<td><span style='font-family: monospace; font-weight: 600; color: var(--primary);'>" . $row['finger_id'] . "</span></td>";
                                        echo "<td><span class='status-badge " . ($row['status'] == '1' ? 'status-active' : 'status-pending') . "'>
                                                <i class='fas fa-" . ($row['status'] == '1' ? 'check-circle' : 'clock') . "'></i>
                                                " . ($row['status'] == '1' ? 'Aktif' : 'Pending') . "
                                              </span></td>";
                                        echo "<td>
                                                <div class='actions'>";
                                        if ($row['status'] == '1') {
                                            echo "<a href='?delete=" . $row['id'] . "' class='btn btn-warning' onclick='return confirm(\"Hapus sidik jari dari sensor?\")' title='Hapus dari sensor'>
                                                    <i class='fas fa-unlink'></i>
                                                  </a>";
                                        }
                                        echo "<a href='?remove=" . $row['id'] . "' class='btn btn-danger' onclick='return confirm(\"Hapus personel ini?\")' title='Hapus personel'>
                                                <i class='fas fa-trash'></i>
                                              </a>
                                        </div>
                                              </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='4'>
                                            <div class='empty-state'>
                                                <i class='fas fa-users-slash'></i>
                                                <p>Belum ada personel terdaftar</p>
                                            </div>
                                          </td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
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
