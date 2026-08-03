<?php
/**
 * api/save_alert.php - Persist a system alert into the database with 5-minute throttling.
 */
require_once '../config.php';

if (!DB_ENABLED) {
    send_json(['status' => 'error', 'message' => 'Database disabled']);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['category']) || !isset($input['node_id']) || !isset($input['message']) || !isset($input['status'])) {
    send_json(['status' => 'error', 'message' => 'Invalid alert data']);
}

$category = $input['category'];
$node_id  = $input['node_id'];
$message  = $input['message'];
$status   = $input['status'];

// 1. Throttling Logic: Cek apakah alert serupa sudah dikirim dalam 5 menit terakhir
// Ini mencegah spam jika ada beberapa dashboard terbuka sekaligus atau halaman direfresh
$check_query = "SELECT created_at FROM system_alerts 
                WHERE category = ? AND node_id = ? AND status = ? 
                ORDER BY created_at DESC LIMIT 1";

$stmt_check = $db->prepare($check_query);
$stmt_check->bind_param("sss", $category, $node_id, $status);
$stmt_check->execute();
$res = $stmt_check->get_result();

if ($res && $res->num_rows > 0) {
    $last_alert = $res->fetch_assoc();
    $last_time = strtotime($last_alert['created_at']);
    $now = time();
    $diff = $now - $last_time;

    // Jika selisih waktu kurang dari 300 detik (5 menit), jangan simpan
    if ($diff < 300) {
        send_json([
            'status' => 'ignored', 
            'message' => 'Alert ignored due to 5-minute throttling rule',
            'cooldown_remaining' => 300 - $diff
        ]);
    }
}

// 2. Jika lolos pengecekan (atau data pertama), simpan ke database
$stmt = $db->prepare("INSERT INTO system_alerts (category, node_id, message, status) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $category, $node_id, $message, $status);

if ($stmt->execute()) {
    send_json(['status' => 'success', 'message' => 'Alert saved to database']);
} else {
    send_json(['status' => 'error', 'message' => 'Failed to save alert: ' . $db->error]);
}
