<?php
session_start();
require_once 'functions.php';
requireLogin();

include 'db.php';

// Get filter parameters
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-7 days'));
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// Build query
$where = "WHERE DATE(a.checkin_time) BETWEEN '$start_date' AND '$end_date'";

// Get data
$sql = "SELECT a.*, u.name, u.finger_id, u.email, u.phone,
        TIMESTAMPDIFF(MINUTE, a.checkin_time, a.checkout_time) as duration_minutes
        FROM attendance a 
        JOIN users u ON a.user_id = u.id 
        $where
        ORDER BY a.checkin_time DESC";
$result = $conn->query($sql);

// Get summary statistics
$total_records = $conn->query("SELECT COUNT(*) as count FROM attendance a $where")->fetch_assoc()['count'];
$total_personel = $conn->query("SELECT COUNT(DISTINCT user_id) as count FROM attendance a $where")->fetch_assoc()['count'];

// Get late statistics
$late_count = $conn->query("SELECT COUNT(*) as count FROM attendance a $where AND TIME(a.checkin_time) > '08:00:00'")->fetch_assoc()['count'];

// Generate HTML for PDF
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #1a237e;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #1a237e;
            font-size: 18px;
            margin: 0;
            text-transform: uppercase;
        }
        .header h2 {
            color: #666;
            font-size: 14px;
            margin: 5px 0 0 0;
            font-weight: normal;
        }
        .header .logo {
            font-size: 24px;
            color: #ffd700;
            margin-bottom: 10px;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-section h3 {
            color: #1a237e;
            font-size: 14px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }
        .info-row {
            display: table-row;
        }
        .info-label {
            display: table-cell;
            width: 30%;
            font-weight: bold;
            padding: 5px;
            background: #f5f5f5;
        }
        .info-value {
            display: table-cell;
            width: 70%;
            padding: 5px;
            border-bottom: 1px solid #eee;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table.data-table th {
            background: #1a237e;
            color: white;
            padding: 8px;
            text-align: left;
            font-size: 11px;
            border: 1px solid #1a237e;
        }
        table.data-table td {
            padding: 6px 8px;
            border: 1px solid #ddd;
            font-size: 10px;
        }
        table.data-table tr:nth-child(even) {
            background: #f9f9f9;
        }
        .summary-box {
            background: #f5f7fa;
            border-left: 4px solid #1a237e;
            padding: 10px 15px;
            margin: 15px 0;
        }
        .summary-box h4 {
            color: #1a237e;
            margin: 0 0 8px 0;
            font-size: 12px;
        }
        .summary-stats {
            display: table;
            width: 100%;
        }
        .stat-box {
            display: table-cell;
            text-align: center;
            padding: 10px;
            border-right: 1px solid #ddd;
        }
        .stat-box:last-child {
            border-right: none;
        }
        .stat-number {
            font-size: 18px;
            font-weight: bold;
            color: #1a237e;
        }
        .stat-label {
            font-size: 10px;
            color: #666;
            margin-top: 3px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #999;
        }
        .signature-section {
            margin-top: 40px;
            page-break-inside: avoid;
        }
        .signature-grid {
            display: table;
            width: 100%;
            margin-top: 50px;
        }
        .signature-box {
            display: table-cell;
            width: 50%;
            text-align: center;
        }
        .signature-line {
            border-top: 1px solid #333;
            width: 200px;
            margin: 60px auto 10px;
        }
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 60px;
            color: rgba(200, 200, 200, 0.2);
            z-index: -1;
        }
    </style>
</head>
<body>
    <div class="watermark">POLSEK</div>
    
    <div class="header">
        <div class="logo">★</div>
        <h1>Laporan Absensi Personel</h1>
        <h2>Sistem Absensi Biometrik Digital - Polsek</h2>
    </div>
    
    <div class="info-section">
        <h3>Informasi Laporan</h3>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Periode Laporan</div>
                <div class="info-value">' . date('d F Y', strtotime($start_date)) . ' s/d ' . date('d F Y', strtotime($end_date)) . '</div>
            </div>
            <div class="info-row">
                <div class="info-label">Tanggal Cetak</div>
                <div class="info-value">' . date('d F Y H:i:s') . ' WIB</div>
            </div>
            <div class="info-row">
                <div class="info-label">Dicetak Oleh</div>
                <div class="info-value">' . ($_SESSION['name'] ?? 'Administrator') . ' (' . ($_SESSION['role'] ?? 'Kapolsek') . ')</div>
            </div>
            <div class="info-row">
                <div class="info-label">Total Records</div>
                <div class="info-value">' . number_format($total_records) . ' data absensi</div>
            </div>
        </div>
    </div>
    
    <div class="summary-box">
        <h4>Ringkasan Statistik</h4>
        <div class="summary-stats">
            <div class="stat-box">
                <div class="stat-number">' . $total_personel . '</div>
                <div class="stat-label">Personel Aktif</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">' . $total_records . '</div>
                <div class="stat-label">Total Kehadiran</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">' . $late_count . '</div>
                <div class="stat-label">Terlambat</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">' . ($total_records > 0 ? round((($total_records - $late_count) / $total_records) * 100, 1) : 0) . '%</div>
                <div class="stat-label">Tepat Waktu</div>
            </div>
        </div>
    </div>
    
    <div class="info-section">
        <h3>Detail Data Absensi</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 20%;">Nama Personel</th>
                    <th style="width: 10%;">ID</th>
                    <th style="width: 15%;">Tanggal</th>
                    <th style="width: 12%;">Check In</th>
                    <th style="width: 12%;">Check Out</th>
                    <th style="width: 12%;">Durasi</th>
                    <th style="width: 14%;">Status</th>
                </tr>
            </thead>
            <tbody>';

$no = 1;
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $html .= '<tr>
            <td>' . $no++ . '</td>
            <td>' . $row['name'] . '</td>
            <td>' . $row['finger_id'] . '</td>
            <td>' . date('d/m/Y', strtotime($row['checkin_time'])) . '</td>
            <td>' . date('H:i:s', strtotime($row['checkin_time'])) . '</td>
            <td>' . ($row['checkout_time'] ? date('H:i:s', strtotime($row['checkout_time'])) : '-') . '</td>
            <td>';
        
        if ($row['duration_minutes']) {
            $hours = floor($row['duration_minutes'] / 60);
            $mins = $row['duration_minutes'] % 60;
            $html .= ($hours > 0 ? $hours . 'j ' : '') . $mins . 'm';
        } else {
            $html .= '-';
        }
        
        $html .= '</td>
            <td>' . ($row['checkout_time'] ? 'Complete' : 'In Progress') . '</td>
        </tr>';
    }
} else {
    $html .= '<tr>
        <td colspan="8" style="text-align: center; padding: 20px;">Tidak ada data untuk periode ini</td>
    </tr>';
}

$html .= '</tbody>
        </table>
    </div>
    
    <div class="signature-section">
        <div class="signature-grid">
            <div class="signature-box">
                <p>Mengetahui,</p>
                <p>Kapolsek</p>
                <div class="signature-line"></div>
                <p><strong>AKBP. Bambang Setyono</strong></p>
                <p>NIP. 196501011990031002</p>
            </div>
            <div class="signature-box">
                <p>Dibuat oleh,</p>
                <p>Administrator Sistem</p>
                <div class="signature-line"></div>
                <p><strong>' . ($_SESSION['name'] ?? 'Admin') . '</strong></p>
                <p>' . date('d F Y') . '</p>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <p>Sistem Absensi Biometrik Digital Polsek | Dokumen ini digenerate otomatis oleh sistem</p>
        <p>&copy; ' . date('Y') . ' - Tugas Akhir / Skripsi</p>
    </div>
</body>
</html>';

// Simple PDF generation using browser print to PDF
// For production, use TCPDF or Dompdf library
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export PDF - Laporan Absensi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 40px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .actions {
            position: fixed;
            top: 20px;
            right: 20px;
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-primary {
            background: #1a237e;
            color: white;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn:hover {
            opacity: 0.9;
        }
        @media print {
            .actions {
                display: none;
            }
            body {
                background: white;
            }
            .container {
                box-shadow: none;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="actions">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="fas fa-print"></i> Print / Save as PDF
        </button>
        <a href="export.php" class="btn btn-secondary" style="text-decoration: none;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    
    <div class="container">
        <?php echo $html; ?>
    </div>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</body>
</html>
<?php $conn->close(); ?>
