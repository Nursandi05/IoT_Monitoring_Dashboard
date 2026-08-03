# MTI Monitoring & Security Protocol (RS Sari Mulia)

Sistem infrastruktur terpadu untuk monitoring kondisi ruang server secara real-time dan pengendalian akses pintu yang aman bagi tim IT RS Sari Mulia Banjarmasin.

---

## 🌟 Fitur Utama (Core Features)

### 📈 Telemetri & Analitik Real-time
*   **Grafik Tren 24 Jam**: Memantau fluktuasi suhu dan asap setiap jam dengan kalkulasi statistik otomatis (Avg/Min/Max).
*   **Precision Current Monitoring**: Menggunakan library `EmonLib` dan filter *Simple Moving Average* (SMA) untuk pembacaan arus listrik AC (SCT013) yang sangat akurat.
*   **Hardware Health Monitoring**: Antarmuka khusus untuk mengecek status fisik koneksi setiap sensor secara instan.

### 🛡️ Keamanan Akses Pintu (Production Grade)
*   **Dynamic Encrypted QR**: Handshake pintu menggunakan enkripsi **AES-256-GCM** dengan IV dinamis dan kadaluarsa otomatis dalam 30 detik.
*   **Device Identity Binding**: Memastikan hanya HP staf resmi dengan ID Hardware terdaftar yang bisa membuka pintu.
*   **Real-time Admin Alerts**: Notifikasi popup langsung di Dasbor saat staf melakukan pemindaian pintu (Lengkap dengan Nama Staf).
*   **Audit Sesi**: Pencatatan durasi staf berada di dalam ruangan menggunakan kombinasi pindaian masuk dan sensor PIR untuk deteksi keluar.

### 📄 Pelaporan & Manajemen Log
*   **Unified Log Manager**: Tab tunggal untuk mengakses riwayat sensor, log keamanan pintu, dan peringatan sistem.
*   **Multi-format Reporting**: Ekspor data audit ke **Excel (XLSX)** dan **PDF** dengan tata letak profesional siap cetak.

---

## 🏗️ Struktur Sistem (Project Map)

```text
monitoring_server/
├── api/                # Core Logic: Ingestion, QR System, Retrieval
├── dashboard/          # Frontend: Modular Components (Grid, Header, Modals)
├── device/             # Firmware: Master Node v2.1 (ESP32)
├── storage/            # Data Layer: Protected JSON Buffers
├── assets/             # Styling: Custom CSS & Resources
├── config.php          # Security: API Keys & DB Credentials
└── README.md           # This Documentation
```

---

## 📟 Backend API Reference

| Endpoint | Action (`act`) | Deskripsi |
| :--- | :--- | :--- |
| `iot_logging.php` | `push` / `pull` | Kirim (IoT) dan Ambil (Dash) data sensor |
| `door_system.php` | `generate` | Buat QR Code terenkripsi |
| `door_system.php` | `validate` | Verifikasi pindaian dari aplikasi Flutter |
| `door_system.php` | `command` | Polling perintah oleh ESP32 Pintu |
| `door_system.php` | `exit` | Tutup sesi audit saat staf keluar ruangan |
| `get_logs.php` | `sensor`/`door` | Ambil data riwayat dari database |

---

## 🛠️ Panduan Instalasi (Production Ready)

### 1. Konfigurasi Server
*   Import file `database.sql` ke MySQL server Anda.
*   Buka `config.php`, ganti timezone ke `Asia/Makassar`.
*   Tentukan `API_KEY` dan `SECRET_KEY` yang unik untuk keamanan.

### 2. Otomatisasi (Cron Job)
Tambahkan baris berikut pada Crontab server agar database terisi setiap 10 menit secara otomatis:
```bash
*/10 * * * * curl -s -H "X-API-KEY: [YOUR_KEY_HERE]" http://localhost/monitoring_server/api/save_sensor_logs.php
```

### 3. Konfigurasi Hardware (ESP32)
*   **Library Wajib**: `DHT sensor library`, `ArduinoJson`, `EmonLib`.
*   Gunakan kode dari folder `/device` versi v2.1.
*   Ganti `serverUrl` dan `apiKey` pada firmware agar sesuai dengan IP server Anda.

---

## 🔒 Catatan Keamanan
*   Folder `/storage` telah dilindungi oleh `.htaccess` untuk mencegah kebocoran data mentah.
*   Header `X-API-KEY` wajib disertakan pada setiap *request* API.
*   Pastikan server menggunakan HTTPS di lingkungan publik untuk enkripsi lalu lintas data tambahan.

---

## 👨‍💻 Developer & Credits
- **Lead Developer**: **Muhammad Nursandi** (Universitas Sari Mulia - UNISM)
- **Institution**: Dikembangkan untuk **RS Sari Mulia Banjarmasin - Tim IT MTI**.
- **Technology**: Sistem ini menggunakan integrasi IoT berbasis ESP32, PHP Backend, dan Flutter Mobile, dengan optimasi library `EmonLib` (Savjee Edition) untuk akurasi pembacaan energi.

---
**RS Sari Mulia Banjarmasin - Tim Manajemen Teknologi Informasi**
*Reliability, Security, Transparency.*
