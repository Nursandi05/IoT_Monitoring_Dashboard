<?php
/**
 * feature/export_xlsx_pdf.php - Server-side export handler for XLSX and PDF.
 */
require_once '../vendor/autoload.php';
require_once '../config.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Dompdf\Dompdf;
use Dompdf\Options;

// Handle Database Disabled State
if (!DB_ENABLED) {
    die("Error: Database is disabled. Cannot export logs.");
}

$format = $_GET['format'] ?? 'xlsx';
$type = $_GET['type'] ?? 'sensor'; // sensor, door, alert
$start_date = $_GET['start'] ?? null;
$end_date = $_GET['end'] ?? null;

// Fetch Data based on type
$params = [];
$types = "";
$where = "";

if ($start_date && $end_date) {
    $where = " WHERE created_at BETWEEN ? AND ?";
    $params = [$start_date . ' 00:00:00', $end_date . ' 23:59:59'];
    $types = "ss";
}

if ($type === 'door') {
    $query = "SELECT * FROM door_logs" . $where . " ORDER BY created_at DESC";
    $title = "Door Access Logs";
} elseif ($type === 'alert') {
    $query = "SELECT * FROM system_alerts" . $where . " ORDER BY created_at DESC";
    $title = "System Alert Logs";
} else {
    $query = "SELECT * FROM sensor_logs" . $where . " ORDER BY created_at DESC";
    $title = "Sensor Monitoring Logs";
}

$stmt = $db->prepare($query);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$logs = $result->fetch_all(MYSQLI_ASSOC);

if ($format === 'xlsx') {
    exportXlsx($logs, $type, $title);
} elseif ($format === 'pdf') {
    exportPdf($logs, $type, $title, $start_date, $end_date);
}

/**
 * Export to Excel (XLSX)
 */
function exportXlsx($data, $type, $title) {
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle($title);

    if ($type === 'door') {
        $headers = ['Timestamp', 'Username', 'Subject', 'Purpose', 'Detailed Info', 'Session End', 'Status'];
        $cols = ['A', 'B', 'C', 'D', 'E', 'F', 'G'];
    } elseif ($type === 'alert') {
        $headers = ['Timestamp', 'Category', 'Node ID', 'Message', 'Status'];
        $cols = ['A', 'B', 'C', 'D', 'E'];
    } else {
        $headers = ['Timestamp', 'Room Temperature', 'Room Humidity', 'Room Smoke (PPM)', 'Server Tower Power (A)', 'Rack Temperature', 'Rack Humidity', 'Rack Smoke (PPM)', 'Server Rack Power (A)'];
        $cols = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I'];
    }

    foreach ($headers as $i => $header) {
        $sheet->setCellValue($cols[$i] . '1', $header);
        $sheet->getStyle($cols[$i] . '1')->getFont()->setBold(true);
    }

    $row = 2;
    foreach ($data as $item) {
        if ($type === 'door') {
            $sheet->setCellValue('A' . $row, $item['created_at']);
            $sheet->setCellValue('B' . $row, $item['username']);
            $sheet->setCellValue('C' . $row, $item['subject']);
            $sheet->setCellValue('D' . $row, $item['purpose']);
            $sheet->setCellValue('E' . $row, $item['detailed']);
            $sheet->setCellValue('F' . $row, $item['session_end']);
            $sheet->setCellValue('G' . $row, $item['status']);
        } elseif ($type === 'alert') {
            $sheet->setCellValue('A' . $row, $item['created_at']);
            $sheet->setCellValue('B' . $row, $item['category']);
            $sheet->setCellValue('C' . $row, $item['node_id']);
            $sheet->setCellValue('D' . $row, $item['message']);
            $sheet->setCellValue('E' . $row, $item['status']);
        } else {
            $sheet->setCellValue('A' . $row, $item['created_at']);
            $sheet->setCellValue('B' . $row, $item['room_temp']);
            $sheet->setCellValue('C' . $row, $item['room_humi']);
            $sheet->setCellValue('D' . $row, $item['room_smoke']);
            $sheet->setCellValue('E' . $row, $item['current2']);
            $sheet->setCellValue('F' . $row, $item['rack_temp']);
            $sheet->setCellValue('G' . $row, $item['rack_humi']);
            $sheet->setCellValue('H' . $row, $item['rack_smoke']);
            $sheet->setCellValue('I' . $row, $item['current1']);
        }
        $row++;
    }

    foreach ($cols as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="MTI_' . str_replace(' ', '_', $title) . '_' . date('Ymd_His') . '.xlsx"');
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}

/**
 * Export to PDF
 */
function exportPdf($data, $type, $title, $start, $end) {
    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $dompdf = new Dompdf($options);

    $html = '<html><head><style>
        body { font-family: sans-serif; font-size: 9pt; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 14pt; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: center; }
        th { background-color: #f2f2f2; font-weight: bold; }
    </style></head><body>
    <div class="header">
        <h1>RUMAH SAKIT SARI MULIA BANJARMASIN</h1>
        <p>Manajemen Teknologi Informasi - ' . $title . '</p>
        <p>Periode: ' . ($start ?: 'Semua') . ' s/d ' . ($end ?: 'Sekarang') . '</p>
    </div>
    <table><thead><tr>';

    if ($type === 'door') {
        $html .= '<th>Timestamp</th><th>Username</th><th>Subject</th><th>Purpose</th><th>Detailed Info</th><th>Session End</th><th>Status</th>';
    } elseif ($type === 'alert') {
        $html .= '<th>Timestamp</th><th>Category</th><th>Node</th><th>Message</th><th>Status</th>';
    } else {
        $html .= '<th>Timestamp</th><th>Room Temperature</th><th>Room Humidity</th><th>Room Smoke (PPM)</th><th>Server Tower Power (A)</th><th>Rack Temperature</th><th>Rack Humidity</th><th>Rack Smoke (PPM)</th><th>Server Rack Power (A)</th>';
    }

    $html .= '</tr></thead><tbody>';

    foreach ($data as $item) {
        $html .= '<tr>';
        if ($type === 'door') {
            $html .= '<td>'.$item['created_at'].'</td><td>'.$item['username'].'</td><td>'.$item['subject'].'</td><td>'.$item['purpose'].'</td><td>'.$item['detailed'].'</td><td>'.$item['session_end'].'</td><td>'.$item['status'].'</td>';
        } elseif ($type === 'alert') {
            $html .= '<td>'.$item['created_at'].'</td><td>'.$item['category'].'</td><td>'.$item['node_id'].'</td><td>'.$item['message'].'</td><td>'.$item['status'].'</td>';
        } else {
            $html .= '<td>'.$item['created_at'].'</td><td>'.$item['room_temp'].'°C</td><td>'.$item['room_humi'].'%</td><td>'.$item['room_smoke'].' PPM</td><td>'.$item['current2'].' A</td><td>'.$item['rack_temp'].'°C</td><td>'.$item['rack_humi'].'%</td><td>'.$item['rack_smoke'].' PPM</td><td>'.$item['current1'].' A</td>';
        }
        $html .= '</tr>';
    }

    $html .= '</tbody></table></body></html>';

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', $type === 'sensor' ? 'landscape' : 'portrait');
    $dompdf->render();
    $dompdf->stream("MTI_" . str_replace(' ', '_', $title) . "_" . date('Ymd_His') . ".pdf", ["Attachment" => true]);
    exit;
}
