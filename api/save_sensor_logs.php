<?php
/**
 * api/save_sensor_logs.php - Unified Sensor Data & Health API
 */
require_once __DIR__ . '/../config.php';

// 1. Pengecekan Action
$act = $_GET['act'] ?? 'save';

// --- FUNGSI 1: CHECK HEALTH (?act=status) ---
if ($act === 'status') {
    if (!DB_ENABLED) send_json(['status' => 'error', 'message' => 'DB Disabled']);

    $result = $db->query("SELECT created_at FROM sensor_logs ORDER BY created_at DESC LIMIT 1");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $diff = time() - strtotime($row['created_at']);
        
        if ($diff > 900) { // 15 Menit
            send_json(['status' => 'critical', 'message' => 'Data sensor basi (>15 menit)', 'last_update' => $row['created_at']]);
        } else {
            send_json(['status' => 'optimal', 'last_update' => $row['created_at']]);
        }
    } else {
        send_json(['status' => 'critical', 'message' => 'Database kosong']);
    }
    exit;
}

// --- FUNGSI 2: SAVE DATA (Default Action) ---

// Izinkan akses via CLI (Cron) tanpa API Key, Web tetap wajib
$is_test = (isset($_GET['test']) && $_GET['test'] === 'true');

if (!DB_ENABLED) {
    send_json(['status' => 'error', 'message' => 'Database disabled']);
}

// Pengaman Waktu (Dapat dilewati dengan ?test=true)
$current_minute = (int)date('i');
if ($current_minute % 10 !== 0 && !$is_test) {
    send_json(['status' => 'waiting', 'message' => 'Interval 10 menit belum tercapai.']);
}

$room_file = __DIR__ . '/../storage/room_buffer.json';
$rack_file = __DIR__ . '/../storage/rack_buffer.json';

$room_buffer = file_exists($room_file) ? json_decode(file_get_contents($room_file), true) : [];
$rack_buffer = file_exists($rack_file) ? json_decode(file_get_contents($rack_file), true) : [];

if (empty($room_buffer) && empty($rack_buffer)) {
    send_json(['status' => 'error', 'message' => 'Buffer kosong.']);
}

function getLatestData($buffer) {
    if (empty($buffer)) return ['t' => 0, 'h' => 0, 's' => 0, 'c' => 0];
    $d = end($buffer);
    return [
        't' => (float)($d['temp']  ?? $d['t'] ?? 0),
        'h' => (float)($d['humi']  ?? $d['h'] ?? 0),
        's' => (float)($d['smoke'] ?? $d['s'] ?? 0),
        'c' => (float)($d['c1']    ?? $d['c'] ?? 0)
    ];
}

$room = getLatestData($room_buffer);
$rack = getLatestData($rack_buffer);

$stmt = $db->prepare("INSERT INTO sensor_logs (room_temp, room_humi, room_smoke, rack_temp, rack_humi, rack_smoke, current1, current2) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("dddddddd", $room['t'], $room['h'], $room['s'], $rack['t'], $rack['h'], $rack['s'], $room['c'], $rack['c']);

if ($stmt->execute()) {
    if (file_exists($room_file)) file_put_contents($room_file, json_encode([], JSON_PRETTY_PRINT), LOCK_EX);
    if (file_exists($rack_file)) file_put_contents($rack_file, json_encode([], JSON_PRETTY_PRINT), LOCK_EX);
    send_json(['status' => 'success', 'message' => 'Data snapshot tersimpan.']);
} else {
    send_json(['status' => 'error', 'message' => 'DB Error: ' . $stmt->error]);
}
?>