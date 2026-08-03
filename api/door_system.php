<?php
/**
 * api/door_system.php - Unified Door Access Protocol (Enhanced Compatibility)
 */
require_once '../config.php';

$act = $_GET['act'] ?? '';

// Ambil kunci 32-byte untuk standar AES-256
$cipher_key = hash('sha256', SECRET_KEY, true);

function get_client_ip() {
    return $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function handleFailedAttempt($db, $device_id) {
    $safe_device = mysqli_real_escape_string($db, $device_id ?: get_client_ip());
    $now = time();
    
    $sql = "INSERT INTO door_brute_force (device_id, attempts, last_attempt) 
            VALUES ('$safe_device', 1, FROM_UNIXTIME($now)) 
            ON DUPLICATE KEY UPDATE attempts = attempts + 1, last_attempt = FROM_UNIXTIME($now)";
    $db->query($sql);
    
    $res = $db->query("SELECT attempts FROM door_brute_force WHERE device_id = '$safe_device'");
    $row = $res->fetch_assoc();
    if ($row && $row['attempts'] >= 5) {
        $db->query("UPDATE door_brute_force SET blocked_until = DATE_ADD(NOW(), INTERVAL 15 MINUTE) WHERE device_id = '$safe_device'");
    }
}

switch ($act) {
    case 'generate':
        $input = json_decode(file_get_contents('php://input'), true);
        $token_id = $input['token_id'] ?? $_GET['token_id'] ?? '';
        $device_id = $input['device_id'] ?? $_GET['device_id'] ?? '';
        $duration = isset($input['duration']) ? (int)$input['duration'] : (isset($_GET['duration']) ? (int)$_GET['duration'] : 30);

        if (DB_ENABLED && $device_id !== 'DASHBOARD-STATION') {
            $stmt = $db->prepare("SELECT id FROM users WHERE token_id = ? AND device_id = ?");
            $stmt->bind_param("ss", $token_id, $device_id);
            $stmt->execute();
            if ($stmt->get_result()->num_rows === 0) {
                send_json(['status' => 'error', 'message' => 'Invalid User or Device ID']);
            }
        }

        $jti = bin2hex(random_bytes(16));
        $expires_at = time() + $duration; 
        
        $payload = json_encode([
            'token_id' => $token_id, 
            'jti' => $jti, 
            'expires_at' => $expires_at
        ]);
        
        $iv = openssl_random_pseudo_bytes(12);
        $tag = ""; 
        $encrypted = openssl_encrypt($payload, 'aes-256-gcm', $cipher_key, OPENSSL_RAW_DATA, $iv, $tag);
        
        send_json([
            'status' => 'success', 
            'qr_data' => base64_encode($iv . $tag . $encrypted),
            'jti' => $jti
        ]);
        break;

    case 'validate':
        // 1. Ambil data (Mendukung GET dan POST dari Mobile)
        $payload_b64 = $_POST['data'] ?? $_GET['data'] ?? '';
        $client_ip = get_client_ip();

        if (empty($payload_b64)) {
            handleFailedAttempt($db, $client_ip);
            send_json(['status' => 'error', 'message' => 'Data enkripsi tidak ditemukan']);
        }

        $qr_data = base64_decode($payload_b64);
        if ($qr_data === false || strlen($qr_data) < 28) {
            handleFailedAttempt($db, $client_ip);
            send_json(['status' => 'error', 'message' => 'Format data tidak valid']);
        }

        // 2. Dekripsi
        $iv = substr($qr_data, 0, 12);
        $tag = substr($qr_data, 12, 16);
        $ciphertext = substr($qr_data, 28);
        $decrypted = openssl_decrypt($ciphertext, 'aes-256-gcm', $cipher_key, OPENSSL_RAW_DATA, $iv, $tag);

        if ($decrypted === false) {
            handleFailedAttempt($db, $client_ip);
            send_json(['status' => 'error', 'message' => 'Gagal dekripsi: Kunci tidak cocok atau data rusak']);
        }

        $data = json_decode($decrypted, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            handleFailedAttempt($db, $client_ip);
            send_json(['status' => 'error', 'message' => 'Data JSON rusak']);
        }

        $user_token = $data['token_id'] ?? '';
        $user_device = $data['device_id'] ?? $client_ip;
        $jti = $data['jti'] ?? '';
        $expires_at = $data['expires_at'] ?? 0;

        // 3. Cek Blokir
        $bf_stmt = $db->prepare("SELECT attempts, blocked_until FROM door_brute_force WHERE device_id = ?");
        $bf_stmt->bind_param("s", $user_device);
        $bf_stmt->execute();
        $bf_res = $bf_stmt->get_result()->fetch_assoc();

        if ($bf_res && $bf_res['blocked_until'] && strtotime($bf_res['blocked_until']) > time()) {
            send_json(['status' => 'error', 'message' => 'Keamanan aktif: Perangkat Anda diblokir sementara']);
        }

        // 4. Validasi Sesi & User
        if (time() > $expires_at) {
            handleFailedAttempt($db, $user_device);
            send_json(['status' => 'error', 'message' => 'Sesi QR sudah kadaluarsa']);
        }

        if (DB_ENABLED) {
            $db->begin_transaction();
            try {
                // Replay Attack Protection
                $stmt_jti = $db->prepare("SELECT jti FROM door_jti_cache WHERE jti = ?");
                $stmt_jti->bind_param("s", $jti);
                $stmt_jti->execute();
                if ($stmt_jti->get_result()->num_rows > 0) {
                    throw new Exception('QR Code sudah pernah digunakan');
                }

                $stmt = $db->prepare("SELECT username FROM users WHERE token_id = ? AND device_id = ?");
                $stmt->bind_param("ss", $user_token, $user_device);
                $stmt->execute();
                $user = $stmt->get_result()->fetch_assoc();

                $subject  = $data['subject'] ?? 'Mobile Access';
                $purpose  = $data['purpose'] ?? 'General Access';
                $detailed = $data['detailed'] ?? 'Hardware-Bound Validated';

                if (!$user) {
                    handleFailedAttempt($db, $user_device);
                    $stmt_log = $db->prepare("INSERT INTO door_logs (username, token_id, device_id, subject, purpose, detailed, status) VALUES (?, ?, ?, ?, ?, ?, 'DENIED')");
                    $unkn = "User Tidak Dikenal";
                    $stmt_log->bind_param("ssssss", $unkn, $user_token, $user_device, $subject, $purpose, $detailed);
                    $stmt_log->execute();
                    throw new Exception('Hardware Binding Gagal: Perangkat tidak terdaftar');
                }

                // Simpan JTI & Log & Buka Pintu
                $stmt_jti_add = $db->prepare("INSERT INTO door_jti_cache (jti, expires_at) VALUES (?, FROM_UNIXTIME(?))");
                $stmt_jti_add->bind_param("si", $jti, $expires_at);
                $stmt_jti_add->execute();

                $stmt_log_ok = $db->prepare("INSERT INTO door_logs (username, token_id, device_id, subject, purpose, detailed, status) VALUES (?, ?, ?, ?, ?, ?, 'SUCCESS')");
                $stmt_log_ok->bind_param("ssssss", $user['username'], $user_token, $user_device, $subject, $purpose, $detailed);
                $stmt_log_ok->execute();
                
                $db->query("UPDATE door_commands SET command = 0 WHERE id = 1"); 
                $db->query("UPDATE door_brute_force SET attempts = 0 WHERE device_id = '$user_device'");

                $db->commit();
                send_json(['status' => 'success', 'message' => 'Akses diterima, pintu terbuka.', 'user_name' => $user['username']]);
            } catch (Exception $e) {
                $db->rollback();
                send_json(['status' => 'error', 'message' => $e->getMessage()]);
            }
        }
        break;

    case 'command':
        if (!DB_ENABLED) send_json(['command' => 1, 'physical_status' => 1, 'pir_motion' => 0, 'pir_online' => 1]);
        $consume = $_GET['consume'] ?? false;
        
        $physical = isset($_GET['physical']) ? (int)$_GET['physical'] : null;
        $pir_motion = isset($_GET['pir_motion']) ? (int)$_GET['pir_motion'] : null;
        $pir_online = isset($_GET['pir_online']) ? (int)$_GET['pir_online'] : null;
        $qr_trigger = isset($_GET['qr_trigger']) ? (int)$_GET['qr_trigger'] : null;

        // Simpan physical status ke DB
        if ($physical !== null) {
            $db->query("UPDATE door_commands SET physical_status = $physical WHERE id = 1");
        }

        // Tulis PIR data ke JSON buffer
        $buffer_file = '../storage/door_buffer.json';
        if (!is_dir('../storage')) {
            mkdir('../storage', 0775, true);
        }
        $door_data = file_exists($buffer_file) ? json_decode(file_get_contents($buffer_file), true) : [];
        if (!is_array($door_data)) $door_data = [];

        if ($pir_motion !== null) {
            $door_data['pir_motion'] = $pir_motion;
        }
        if ($pir_online !== null) {
            $door_data['pir_online'] = $pir_online;
            $door_data['last_seen'] = time();
        }
        if ($qr_trigger !== null) {
            $door_data['qr_trigger'] = $qr_trigger;
        }

        file_put_contents($buffer_file, json_encode($door_data, JSON_PRETTY_PRINT));

        $result = $db->query("SELECT command, physical_status FROM door_commands WHERE id = 1");
        $row = $result->fetch_assoc();
        
        $cmd_val = ($row && isset($row['command'])) ? (int)$row['command'] : 1;
        $phys_val = ($row && isset($row['physical_status'])) ? (int)$row['physical_status'] : 1;
        
        $response = [
            'command' => $cmd_val, 
            'physical_status' => $phys_val,
            'pir_motion' => (int)($door_data['pir_motion'] ?? 0),
            'pir_online' => (int)($door_data['pir_online'] ?? 1),
            'qr_trigger' => (int)($door_data['qr_trigger'] ?? 0),
            'em_lock_duration' => (int)($door_data['em_lock_duration'] ?? 5)
        ];

        if ($consume && $cmd_val === 0) {
            $db->query("UPDATE door_commands SET command = 1 WHERE id = 1");
        }
        send_json($response);
        break;

    case 'save_settings':
        $em_lock_duration = isset($_GET['em_lock_duration']) ? (int)$_GET['em_lock_duration'] : null;
        if ($em_lock_duration !== null) {
            $buffer_file = '../storage/door_buffer.json';
            if (!is_dir('../storage')) {
                mkdir('../storage', 0775, true);
            }
            $door_data = file_exists($buffer_file) ? json_decode(file_get_contents($buffer_file), true) : [];
            if (!is_array($door_data)) $door_data = [];
            $door_data['em_lock_duration'] = $em_lock_duration;
            file_put_contents($buffer_file, json_encode($door_data, JSON_PRETTY_PRINT));
            send_json(['status' => 'success']);
        }
        send_json(['status' => 'error', 'message' => 'Missing parameter']);
        break;

    default:
        send_json(['status' => 'error', 'message' => 'Invalid Action']);
}
?>