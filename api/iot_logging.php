<?php
/**
 * api/iot_logging.php - Unified IoT Telemetry Ingestion and Retrieval
 * Supports: push (from ESP32), pull (to Dashboard)
 */
require_once '../config.php';

$act = $_GET['act'] ?? '';
$room_file = '../storage/room_buffer.json';
$rack_file = '../storage/rack_buffer.json';

switch ($act) {
    case 'push':
        // 1. Ingestion logic (Menerima data dari ESP32)
        $json_raw = file_get_contents('php://input');
        $input = json_decode($json_raw, true);

        if (!$input || !isset($input['node']) || !isset($input['data'])) {
            send_json(['status' => 'error', 'message' => 'Format JSON tidak valid']);
        }

        $node = $input['node'];
        if ($node !== 'room' && $node !== 'rack') {
            send_json(['status' => 'error', 'message' => 'Node ID tidak dikenal']);
        }

        $buffer_file = '../storage/' . $node . '_buffer.json';
        $today = date('Y-m-d');

        // Pastikan folder storage ada dan bisa ditulis
        if (!is_dir('../storage')) {
            mkdir('../storage', 0775, true);
        }

        // Baca data lama
        $buffer = file_exists($buffer_file) ? json_decode(file_get_contents($buffer_file), true) : [];

        // Reset jika sudah berganti hari agar file tidak membengkak
        if (!empty($buffer) && isset($buffer[0]['date']) && $buffer[0]['date'] !== $today) {
            $buffer = [];
        }

        // Ambil payload 'data' dari ESP32
        $entry = $input['data'];
        $entry['node'] = $node;
        $entry['date'] = $today;
        
        // Gunakan timestamp dari perangkat jika ada, jika tidak gunakan server time
        $entry['server_ts'] = time();
        if (!isset($entry['ts']) || $entry['ts'] == 0) {
            $entry['ts'] = time();
        }

        // Tambahkan ke array buffer
        $buffer[] = $entry;

        // Batasi ukuran buffer agar tidak crash (Simpan max 200 data terakhir)
        if (count($buffer) > 200) {
            array_shift($buffer);
        }

        // Simpan kembali ke file JSON
        file_put_contents($buffer_file, json_encode($buffer, JSON_PRETTY_PRINT));

        send_json(['status' => 'success', 'message' => "Data node $node berhasil diterima"]);
        break;

    case 'pull':
        // 2. Retrieval logic (Mengirim data ke Dashboard)
        $room = file_exists($room_file) ? json_decode(file_get_contents($room_file), true) : [];
        $rack = file_exists($rack_file) ? json_decode(file_get_contents($rack_file), true) : [];

        // Ambil entri terakhir (Latest Data)
        $r_last = !empty($room) ? end($room) : ['temp'=>0, 'humi'=>0, 'smoke'=>0, 'c1'=>0, 'dhtOnline'=>false, 'mq2Online'=>false, 'sct1Online'=>false];
        $k_last = !empty($rack) ? end($rack) : ['temp'=>0, 'humi'=>0, 'smoke'=>0, 'c1'=>0, 'dhtOnline'=>false, 'mq2Online'=>false, 'sct1Online'=>false];

        $response = [
            'room' => [
                't'  => (float)($r_last['temp'] ?? 0),
                'h'  => (float)($r_last['humi'] ?? 0),
                's'  => (float)($r_last['smoke'] ?? 0), // PPM Asap
                'c1' => (float)($r_last['c1'] ?? 0)    // Ampere
            ],
            'rack' => [
                't'  => (float)($k_last['temp'] ?? 0),
                'h'  => (float)($k_last['humi'] ?? 0),
                's'  => (float)($k_last['smoke'] ?? 0), // PPM Asap
                'c1' => (float)($k_last['c1'] ?? 0)    // Ampere
            ],
            'room_dhtOnline'  => (bool)($r_last['dhtOnline'] ?? false),
            'room_mq2Online'  => (bool)($r_last['mq2Online'] ?? false),
            'room_sct1Online' => (bool)($r_last['sct1Online'] ?? false),
            'rack_dhtOnline'  => (bool)($k_last['dhtOnline'] ?? false),
            'rack_mq2Online'  => (bool)($k_last['mq2Online'] ?? false),
            'rack_sct1Online' => (bool)($k_last['sct1Online'] ?? false),
            'doorOnline'      => true,
            'door_status'     => 1,
            'physical_status' => 1,
            'pir_motion'      => false,
            'pirOnline'       => true,
            'qr_trigger'      => false,
            'last_access'     => null
        ];

        // Ambil data door commands & PIR sensor
        if (DB_ENABLED) {
            $door_cmd_res = $db->query("SELECT command, physical_status FROM door_commands WHERE id = 1");
            if ($door_cmd_res && $row = $door_cmd_res->fetch_assoc()) {
                $response['physical_status'] = (int)$row['physical_status'];
                $response['door_status'] = (int)$row['command'];
            }
        }

        // Ambil data PIR dari JSON buffer
        $buffer_file = '../storage/door_buffer.json';
        if (file_exists($buffer_file)) {
            $door_data = json_decode(file_get_contents($buffer_file), true);
            if (is_array($door_data)) {
                $response['pir_motion'] = ((int)($door_data['pir_motion'] ?? 0) === 1);
                $response['qr_trigger'] = ((int)($door_data['qr_trigger'] ?? 0) === 1);
                
                // Tandai PIR offline jika tidak mengirim detak jantung dalam 15 detik
                $last_seen = isset($door_data['last_seen']) ? (int)$door_data['last_seen'] : 0;
                $is_online = (time() - $last_seen < 15);
                $response['pirOnline'] = $is_online;
            }
        }

        // Tambahkan Notifikasi Akses Pintu terakhir
        if (DB_ENABLED) {
            $access_res = $db->query("SELECT id, username, status, UNIX_TIMESTAMP(created_at) AS created_time FROM door_logs ORDER BY id DESC LIMIT 1");
            if ($access_res && $access_res->num_rows > 0) {
                $response['last_access'] = $access_res->fetch_assoc();
            }
        }

        send_json($response);
        break;

    default:
        send_json(['status' => 'error', 'message' => 'Invalid Action']);
}
