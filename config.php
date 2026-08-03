<?php
/**
 * config.php - Configuration for database connectivity.
 */

define('DB_ENABLED', false);
$db = null;

if (DB_ENABLED) {
    $db_host = "";
    $db_user = "";
    $db_pass = "";
    $db_name = "db_monitor_server";

    $db = new mysqli($db_host, $db_user, $db_pass, $db_name);
    if ($db->connect_error) {
        die('Database Connection Failed: ' . $db->connect_error);
    }
    // Aktifkan pelaporan error MySQL agar try-catch berfungsi
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
}

date_default_timezone_set('Asia/Makassar');

// Kunci Keamanan - Kita akan selalu hash ini menjadi 32-byte di skrip API
define('SECRET_KEY', 'zzz'); #isi keynya disini

// Helper getallheaders untuk server non-Apache
if (!function_exists('getallheaders')) {
    function getallheaders() {
        $headers = [];
        foreach ($_SERVER as $name => $value) {
            if (substr($name, 0, 5) == 'HTTP_') {
                $headers[str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))))] = $value;
            }
        }
        return $headers;
    }
}

function send_json($data) {
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}


