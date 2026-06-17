<?php
include 'db.php';
include 'functions.php';

$start_time = microtime(true);
$endpoint = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];
$request_data = json_encode($_POST);

// Handle adding new fingerprint ID
if (isset($_POST['Get_Fingerid']) && $_POST['Get_Fingerid'] == "get_id") {
    $sql = "SELECT finger_id FROM users WHERE add_fingerid='1' AND status='0' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $finger_id = $row['finger_id'];
        echo "add-id" . $finger_id;
        logDeviceActivity('ENROLL_REQUEST', $finger_id, 'PENDING', 'Device requesting finger ID for enrollment');
    } else {
        echo "Nothing";
    }

    // Log API call
    $response_time = round((microtime(true) - $start_time) * 1000);
    logApiCall($endpoint, $method, $request_data, $result->num_rows > 0 ? 'add-id' . $finger_id : 'Nothing', $response_time);
    exit();
}

// Handle confirming fingerprint enrollment
if (isset($_POST['confirm_id'])) {
    $finger_id = $_POST['confirm_id'];
    $sql = "UPDATE users SET status='1', add_fingerid='0' WHERE finger_id='$finger_id'";

    $response = "";
    if ($conn->query($sql) === TRUE) {
        echo "Fingerprint Added";
        $response = "Fingerprint Added";
        logDeviceActivity('ENROLL_SUCCESS', $finger_id, 'SUCCESS', 'Fingerprint enrolled successfully');
    } else {
        echo "Error: " . $conn->error;
        $response = "Error: " . $conn->error;
        logDeviceActivity('ENROLL_FAILED', $finger_id, 'ERROR', $conn->error);
    }

    $response_time = round((microtime(true) - $start_time) * 1000);
    logApiCall($endpoint, $method, $request_data, $response, $response_time);
    exit();
}

// Handle checking for delete request
if (isset($_POST['DeleteID']) && $_POST['DeleteID'] == "check") {
    $sql = "SELECT finger_id FROM users WHERE del_fingerid='1' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $finger_id = $row['finger_id'];
        // Reset delete flag
        $conn->query("UPDATE users SET del_fingerid='0' WHERE finger_id='$finger_id'");
        echo "del-id" . $finger_id;
        logDeviceActivity('DELETE_REQUEST', $finger_id, 'PENDING', 'Device requesting delete for finger ID');
    } else {
        echo "Nothing";
    }

    $response_time = round((microtime(true) - $start_time) * 1000);
    logApiCall($endpoint, $method, $request_data, $result->num_rows > 0 ? 'del-id' . $finger_id : 'Nothing', $response_time);
    exit();
}

// Handle fingerprint attendance
if (isset($_POST['FingerID'])) {
    $finger_id = $_POST['FingerID'];

    // Get user info
    $sql = "SELECT * FROM users WHERE finger_id='$finger_id' AND status='1'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $user_id = $user['id'];
        $name = $user['name'];

        // Check if already checked in today without checkout
        $check_sql = "SELECT * FROM attendance
                      WHERE user_id='$user_id'
                      AND DATE(checkin_time) = CURDATE()
                      AND checkout_time IS NULL
                      ORDER BY id DESC LIMIT 1";
        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows > 0) {
            // Check out
            $attendance = $check_result->fetch_assoc();
            $attendance_id = $attendance['id'];
            $update_sql = "UPDATE attendance SET checkout_time=NOW() WHERE id='$attendance_id'";
            $conn->query($update_sql);
            echo "logout" . $name;
            logDeviceActivity('CHECK_OUT', $finger_id, 'SUCCESS', "User $name checked out");
        } else {
            // Check in
            $insert_sql = "INSERT INTO attendance (user_id, checkin_time) VALUES ('$user_id', NOW())";
            $conn->query($insert_sql);
            echo "login" . $name;
            logDeviceActivity('CHECK_IN', $finger_id, 'SUCCESS', "User $name checked in");
        }
    } else {
        echo "Invalid User";
        logDeviceActivity('SCAN_ATTEMPT', $finger_id, 'ERROR', 'Invalid fingerprint ID scanned');
    }

    $response_time = round((microtime(true) - $start_time) * 1000);
    logApiCall($endpoint, $method, $request_data, 'attendance_processed', $response_time);
    exit();
}

echo "Invalid Request";
logDeviceActivity('INVALID_REQUEST', '', 'ERROR', 'Invalid request received');
$response_time = round((microtime(true) - $start_time) * 1000);
logApiCall($endpoint, $method, $request_data, 'Invalid Request', $response_time);
$conn->close();
?>
