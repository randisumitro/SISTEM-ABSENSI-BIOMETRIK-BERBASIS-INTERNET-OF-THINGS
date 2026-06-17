<?php
/**
 * Fungsi-fungsi Helper untuk Sistem Absensi Digital
 * Tugas Akhir / Skripsi - Sistem Absensi Biometrik
 */

include 'db.php';

/**
 * Catat aktivitas sistem (Audit Trail)
 * @param string $action - Jenis aksi (LOGIN, LOGOUT, ADD_USER, DELETE_USER, etc)
 * @param string $description - Deskripsi detail aksi
 * @param int|null $user_id - ID user yang melakukan aksi
 */
function logActivity($action, $description, $user_id = null) {
    global $conn;
    
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    
    // Sanitize input
    $action = mysqli_real_escape_string($conn, $action);
    $description = mysqli_real_escape_string($conn, $description);
    $user_id = $user_id ? intval($user_id) : 'NULL';
    $ip_address = mysqli_real_escape_string($conn, $ip_address);
    $user_agent = mysqli_real_escape_string($conn, $user_agent);
    
    $sql = "INSERT INTO system_logs (user_id, action, description, ip_address, user_agent) 
            VALUES ($user_id, '$action', '$description', '$ip_address', '$user_agent')";
    
    $conn->query($sql);
}

/**
 * Catat aktivitas dari device Arduino
 * @param string $action - Aksi device (SCAN, ENROLL, DELETE, CHECK_IN, CHECK_OUT)
 * @param int|null $finger_id - ID sidik jari
 * @param string $status - Status hasil (SUCCESS, FAILED, ERROR)
 * @param string $message - Pesan detail
 */
function logDeviceActivity($action, $finger_id = null, $status = 'INFO', $message = '') {
    global $conn;
    
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $action = mysqli_real_escape_string($conn, $action);
    $status = mysqli_real_escape_string($conn, $status);
    $message = mysqli_real_escape_string($conn, $message);
    $finger_id = $finger_id ? intval($finger_id) : 'NULL';
    
    $sql = "INSERT INTO device_logs (action, finger_id, status, message, ip_address) 
            VALUES ('$action', $finger_id, '$status', '$message', '$ip_address')";
    
    $conn->query($sql);
}

/**
 * Catat API call untuk debugging
 * @param string $endpoint - Endpoint API yang diakses
 * @param string $method - HTTP Method (GET, POST)
 * @param string $request_data - Data request
 * @param string $response_data - Data response
 * @param int $response_time - Waktu response dalam ms
 */
function logApiCall($endpoint, $method, $request_data = '', $response_data = '', $response_time = 0) {
    global $conn;
    
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $endpoint = mysqli_real_escape_string($conn, $endpoint);
    $method = mysqli_real_escape_string($conn, $method);
    $request_data = mysqli_real_escape_string($conn, $request_data);
    $response_data = mysqli_real_escape_string($conn, $response_data);
    $response_time = intval($response_time);
    
    $sql = "INSERT INTO api_logs (endpoint, method, request_data, response_data, ip_address, response_time_ms) 
            VALUES ('$endpoint', '$method', '$request_data', '$response_data', '$ip_address', $response_time)";
    
    $conn->query($sql);
}

/**
 * Generate kode acak untuk device authentication
 * @return string - Kode device
 */
function generateDeviceId() {
    return 'DEV_' . strtoupper(substr(md5(uniqid()), 0, 8));
}

/**
 * Format durasi dari menit ke jam:menit
 * @param int $minutes - Jumlah menit
 * @return string - Format "X jam Y menit"
 */
function formatDuration($minutes) {
    if (!$minutes || $minutes <= 0) return '-';
    $hours = floor($minutes / 60);
    $mins = $minutes % 60;
    if ($hours > 0) {
        return $hours . 'j ' . $mins . 'm';
    }
    return $mins . 'm';
}

/**
 * Hitung tingkat kehadiran dalam persen
 * @param int $present - Jumlah hadir
 * @param int $total - Total personel
 * @return float - Persentase
 */
function calculateAttendanceRate($present, $total) {
    if ($total == 0) return 0;
    return round(($present / $total) * 100, 1);
}

/**
 * Cek apakah user sudah login
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

/**
 * Redirect ke login jika belum login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

/**
 * Get current user info
 * @return array|null - Data user atau null
 */
function getCurrentUser() {
    if (!isLoggedIn()) return null;
    return [
        'username' => $_SESSION['username'] ?? 'Unknown',
        'name' => $_SESSION['name'] ?? 'Unknown',
        'role' => $_SESSION['role'] ?? 'User'
    ];
}

/**
 * Sanitize string untuk keamanan
 * @param string $string - String yang akan di-sanitize
 * @return string - String yang sudah aman
 */
function sanitize($string) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars($string, ENT_QUOTES, 'UTF-8'));
}

/**
 * Generate pagination links
 * @param int $current_page - Halaman aktif
 * @param int $total_pages - Total halaman
 * @param string $base_url - URL dasar
 * @return string - HTML pagination
 */
function generatePagination($current_page, $total_pages, $base_url) {
    if ($total_pages <= 1) return '';
    
    $html = '<div style="display: flex; justify-content: center; gap: 5px; margin-top: 20px;">';
    
    // Previous
    if ($current_page > 1) {
        $html .= '<a href="' . $base_url . '&page=' . ($current_page - 1) . '" style="padding: 8px 16px; background: #f5f5f5; color: #444; text-decoration: none; border-radius: 6px;"><i class="fas fa-chevron-left"></i></a>';
    }
    
    // Page numbers
    for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++) {
        if ($i == $current_page) {
            $html .= '<span style="padding: 8px 16px; background: #1a237e; color: white; border-radius: 6px; font-weight: 600;">' . $i . '</span>';
        } else {
            $html .= '<a href="' . $base_url . '&page=' . $i . '" style="padding: 8px 16px; background: #f5f5f5; color: #444; text-decoration: none; border-radius: 6px;">' . $i . '</a>';
        }
    }
    
    // Next
    if ($current_page < $total_pages) {
        $html .= '<a href="' . $base_url . '&page=' . ($current_page + 1) . '" style="padding: 8px 16px; background: #f5f5f5; color: #444; text-decoration: none; border-radius: 6px;"><i class="fas fa-chevron-right"></i></a>';
    }
    
    $html .= '</div>';
    return $html;
}

/**
 * Export data ke CSV
 * @param array $data - Array data
 * @param array $headers - Array header kolom
 * @param string $filename - Nama file
 */
function exportToCSV($data, $headers, $filename) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);
    
    $output = fopen('php://output', 'w');
    
    // Add BOM for Excel UTF-8 compatibility
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // Headers
    fputcsv($output, $headers);
    
    // Data
    foreach ($data as $row) {
        fputcsv($output, $row);
    }
    
    fclose($output);
    exit();
}

/**
 * Get status badge HTML
 * @param string $status - Status text
 * @return string - HTML badge
 */
function getStatusBadge($status) {
    $badges = [
        'success' => '<span style="background: rgba(46,125,50,0.1); color: #2e7d32; padding: 4px 12px; border-radius: 15px; font-size: 12px; font-weight: 600;"><i class="fas fa-check-circle"></i> Sukses</span>',
        'pending' => '<span style="background: rgba(237,108,2,0.1); color: #ed6c02; padding: 4px 12px; border-radius: 15px; font-size: 12px; font-weight: 600;"><i class="fas fa-clock"></i> Pending</span>',
        'error' => '<span style="background: rgba(211,47,47,0.1); color: #d32f2f; padding: 4px 12px; border-radius: 15px; font-size: 12px; font-weight: 600;"><i class="fas fa-times-circle"></i> Error</span>',
        'active' => '<span style="background: rgba(46,125,50,0.1); color: #2e7d32; padding: 4px 12px; border-radius: 15px; font-size: 12px; font-weight: 600;"><i class="fas fa-check-circle"></i> Aktif</span>',
        'inactive' => '<span style="background: rgba(158,158,158,0.1); color: #9e9e9e; padding: 4px 12px; border-radius: 15px; font-size: 12px; font-weight: 600;"><i class="fas fa-circle"></i> Nonaktif</span>'
    ];
    
    return $badges[$status] ?? $badges['inactive'];
}
?>
