<?php
/**
 * api/get_logs.php - Unified endpoint to retrieve sensor, door, or system alert logs.
 * Parameters: type (sensor|door|alert), start (date), end (date)
 */
require_once '../config.php';

if (!DB_ENABLED) {
    send_json(['status' => 'error', 'message' => 'Database disabled', 'data' => []]);
}

$type = $_GET['type'] ?? 'sensor';
$start_date = $_GET['start'] ?? null;
$end_date = $_GET['end'] ?? null;

// Map type to table name
$tableMap = [
    'sensor' => 'sensor_logs',
    'door'   => 'door_logs',
    'alert'  => 'system_alerts'
];

if (!isset($tableMap[$type])) {
    send_json(['status' => 'error', 'message' => 'Invalid log type']);
}

$table = $tableMap[$type];
$query = "SELECT * FROM $table";
$params = [];
$types = "";

if ($start_date && $end_date) {
    $query .= " WHERE created_at BETWEEN ? AND ?";
    $params = [$start_date . ' 00:00:00', $end_date . ' 23:59:59'];
    $types = "ss";
}

$query .= " ORDER BY created_at DESC LIMIT 1000";

$stmt = $db->prepare($query);
if ($params) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
$logs = $result->fetch_all(MYSQLI_ASSOC);

send_json(['status' => 'success', 'data' => $logs]);
