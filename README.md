# Tugas9presensi

Sistem presensi siswa berbasis kartu RFID (RC522 + ESP32) dengan backend Laravel 12.
Perangkat hanya membaca kartu, sedangkan web yang menentukan pencatatan datang atau pulang
melalui sakelar mode di dashboard admin.

---

## Daftar Isi

1. [Fitur](#fitur)
2. [Teknologi](#teknologi)
3. [Struktur Folder](#struktur-folder)
4. [Prasyarat](#prasyarat)
5. [Instalasi](#instalasi)
6. [Konfigurasi Database](#konfigurasi-database)
7. [Menjalankan Aplikasi](#menjalankan-aplikasi)
8. [Akun Default](#akun-default)
9. [Panduan Admin](#panduan-admin)
10. [Panduan Wali Kelas](#panduan-wali-kelas)
11. [Panduan Siswa](#panduan-siswa)
12. [Halaman Pantau](#halaman-pantau)
13. [Rekap dan Export](#rekap-dan-export)
14. [Perangkat ESP32](#perangkat-esp32)
15. [Endpoint API](#endpoint-api)
16. [Troubleshooting](#troubleshooting)
17. [Catatan Keamanan](#catatan-keamanan)
18. [Physical Data Model (PDM)](#physical-data-model-pdm)

---

## Fitur

- Pencatatan presensi RFID dua gerbang (Selatan dan Utara).
- Sakelar mode **Datang / Pulang** di dashboard admin; perangkat tidak perlu mengirim jenis.
- Pendaftaran kartu ke siswa lewat tap (tombol **Daftarkan kartu**, sistem menunggu tap 2 menit).
- Pencocokan gerbang fleksibel: `SEL`, `Selatan`, `Gerbang Selatan` semuanya dikenali.
- Dashboard admin: statistik harian, filter tanggal/gerbang/kelas, tabel presensi.
- Dashboard wali kelas: hanya melihat kelas yang diampu, plus halaman daftar siswa terpisah.
- Dashboard siswa: ringkasan bulanan dan riwayat presensi sendiri.
- Rekap presensi bulanan dan semester dengan persentase kehadiran.
- Export CSV harian, rekap bulanan, dan rekap semester.
- Halaman pantau publik: pusat navigasi + halaman terpisah per gerbang, diperbarui tiap detik.
- Zona waktu Asia/Jakarta (WIB).

---

## Teknologi

| Lapisan | Teknologi |
|---|---|
| Backend | Laravel 12, PHP 8.3 |
| Database | MySQL 8.4 (Laragon) |
| Frontend | Blade + CSS biasa (tanpa framework CSS) |
| Perangkat | ESP32 + RC522 (MicroPython) |
| Web server | Apache Laragon (port 80) |

---

## Struktur Folder

```
.
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/            # Dashboard, Siswa, Kartu, Rekap, Mode
│   │   ├── Api/TapController # Endpoint /api/tap
│   │   ├── Walikelas/        # Dashboard + Siswa
│   │   └── Siswa/            # Dashboard siswa
│   └── Models/               # User, Siswa, Kelas, Gerbang, Presensi, Pengaturan, KartuPendaftaran
├── database/
│   ├── migrations/           # Skema tabel
│   └── seeders/              # Kosong (data diisi manual)
├── firmware/                 # Script MicroPython ESP32
│   ├── mfrc522.py            # Driver RC522
│   ├── esp32_reader.py       # Reader Selatan (baca saja)
│   ├── esp32_reader_utara.py # Reader Utara (baca saja)
│   ├── esp32_presensi.py     # Presensi Selatan (kirim jenis)
│   ├── esp32_presensi_utara.py
│   ├── esp32_presensi_pulang.py
│   └── esp32_presensi_utara_pulang.py
├── resources/views/          # Halaman Blade
└── routes/web.php            # Rute aplikasi
```

---

## Prasyarat

- PHP 8.3 (sudah termasuk di Laragon).
- MySQL 8.x via Laragon, atau MariaDB.
- Composer.
- Laragon (Apache + MySQL + phpMyAdmin).
- ESP32 + modul RC522 + kartu RFID (untuk perangkat fisik).
- Thonny IDE (untuk upload MicroPython).

---

## Instalasi

1. **Buka Laragon**, pastikan Apache dan MySQL menyala.
2. **Hubungkan proyek ke Laragon** agar bisa diakses lewat Apache tanpa port.
   Buat junction dari folder `public` proyek ke `C:\laragon\www`:

   ```powershell
   cmd /c mklink /J "C:\laragon\www\polosan" "C:\path\ke\proyek\public"
   ```

   Setelah itu aplikasi dapat dibuka di `http://localhost/polosan`.

3. **Install dependensi PHP**:

   ```bash
   composer install
   ```

4. **Salin berkas lingkungan**:

   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

5. **Konfigurasi database** (lihat bagian berikutnya).
6. **Jalankan migrasi**:

   ```bash
   php artisan migrate
   ```

7. **Bersihkan cache bila mengubah `.env`**:

   ```bash
   php artisan config:clear
   php artisan view:cache
   ```

---

## Konfigurasi Database

Buat database lewat phpMyAdmin atau SQL:

```sql
CREATE DATABASE aoa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Isi `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aoa
DB_USERNAME=root
DB_PASSWORD=
```

Ubah zona waktu di `config/app.php`:

```php
'timezone' => 'Asia/Jakarta',
```

---

## Menjalankan Aplikasi

**Cara 1 — lewat Laragon (port 80, tanpa port di URL):**

```
http://<ip-laptop>/polosan
```

**Cara 2 — server bawaan Laravel:**

```bash
php artisan serve --host=0.0.0.0 --port=8001
```

Lalu buka `http://127.0.0.1:8001`.

---

## Akun Default

| Peran | Email | Password |
|---|---|---|
| Admin | admin@sekolah.sch.id | password |
| Wali Kelas XII SIJA 2 | wali@sekolah.sch.id | password |
| Wali Kelas X RPL 1 | wali_xrpl1@sekolah.sch.id | password |
| Siswa | rafif@sekolah.sch.id | password |

> Ganti password sebelum dipakai di lingkungan nyata.

---

## Panduan Admin

### 1. Menambah siswa
Buka **Data siswa → Tambah siswa**. Kolom RFID UID boleh dikosongkan bila kartu belum ada.

### 2. Mendaftarkan kartu
Di daftar siswa klik **Daftarkan kartu**. Halaman akan menunggu tap 2 menit.
Tempelkan kartu ke reader — kartu yang tap saat itu langsung terikat ke siswa tersebut.
Kartu yang sudah dipakai siswa lain akan ditolak.

### 3. Sakelar mode Datang / Pulang
Di dashboard admin ada **Sakelar mode presensi**:

- **Mode Datang** → tap berikutnya dicatat sebagai masuk.
- **Mode Pulang** → tap berikutnya dicatat sebagai pulang.

Perangkat reader tidak perlu diubah; web yang menentukan.

### 4. Memantau
Tabel Data presensi menampilkan Tanggal, Waktu, Nama, NIS, Kelas, Gerbang, Jenis, Status.
Filter tersedia untuk tanggal, gerbang, dan kelas.

---

## Panduan Wali Kelas

- **Presensi kelas**: hanya menampilkan siswa dari kelas yang diampu, lengkap dengan gerbang dan waktu.
- **Daftar siswa**: halaman terpisah (`walikelas/siswa`) berisi nama, NIS, kelas, dan kartu RFID.
- Filter tanggal dan siswa tersedia.

---

## Panduan Siswa

- Ringkasan bulanan: tap masuk, hari hadir, terlambat, tap pulang.
- Filter bulan.
- Riwayat presensi sendiri: tanggal, waktu, gerbang, jenis, status.

---

## Halaman Pantau

| Rute | Isi |
|---|---|
| `/pantau` | Pusat: dua kartu gerbang + total tap hari ini + tap terakhir |
| `/pantau/selatan` | Riwayat khusus Gerbang Selatan |
| `/pantau/utara` | Riwayat khusus Gerbang Utara |

Semua halaman diperbarui otomatis setiap 1 detik dan hanya merender ulang saat ada data baru.
Total tap menghitung semua tap (masuk + pulang).

---

## Rekap dan Export

- **Rekap bulanan**: pilih bulan → hadir, terlambat, pulang, persentase.
- **Rekap semester**: pilih tahun + semester (1: Juli–Desember, 2: Januari–Juni).
- **Export CSV** tersedia di:
  - Dashboard admin (harian, mengikuti filter).
  - Rekap bulanan.
  - Rekap semester.

Persentase dihitung dari jumlah hari sekolah (Senin–Jumat) pada periode tersebut.

---

## Perangkat ESP32

### Wiring RC522 → ESP32

| RC522 | ESP32 |
|---|---|
| SDA (SS) | GPIO 5 |
| SCK | GPIO 18 |
| MOSI | GPIO 23 |
| MISO | GPIO 19 |
| IRQ | tidak dipakai |
| GND | GND |
| RST | GPIO 22 |
| 3.3V | 3V3 |

> VCC modul RC522 **harus 3.3V**. Jangan pakai 5V.

### Konfigurasi skrip

Setiap skrip punya bagian konfigurasi di atas:

```python
SERVER_HOST = "192.168.137.1"        # IP laptop, tanpa port
SERVER_PATH = "/polosan/api/tap"
SERVER_HOST_CANDIDATES = [SERVER_HOST, "192.168.137.1", "192.168.1.6"]
GATE_KODE = "SEL"                    # atau "UTR"
```

`SERVER_HOST_CANDIDATES` membuat skrip otomatis mencoba IP lain bila IP utama gagal.
Cek IP laptop dengan `ipconfig`.

### Memilih skrip

| Skrip | Gerbang | Jenis |
|---|---|---|
| `esp32_reader.py` | Selatan | ditentukan web |
| `esp32_reader_utara.py` | Utara | ditentukan web |
| `esp32_presensi.py` | Selatan | masuk |
| `esp32_presensi_utara.py` | Utara | masuk |
| `esp32_presensi_pulang.py` | Selatan | pulang |
| `esp32_presensi_utara_pulang.py` | Utara | pulang |

Untuk sistem sakelar, cukup pakai `esp32_reader*.py`.

### Upload ke ESP32

1. Buka Thonny, pilih interpreter **MicroPython (ESP32)**.
2. Upload `firmware/mfrc522.py` ke root perangkat.
3. Upload skrip pilihan (mis. `esp32_reader.py`).
4. Jalankan, lalu tap kartu.

### UID kartu

UID ditampilkan di log, mis. `EBE9F153`. Nilai itu yang dipakai di kolom **RFID UID** pada Data Siswa.

---

## Endpoint API

### POST /api/tap

```json
{
  "rfid_uid": "EBE9F153",
  "gerbang_kode": "SEL",
  "jenis": "masuk"
}
```

- `rfid_uid` wajib.
- `gerbang_kode` wajib, fleksibel (`SEL`, `Selatan`, `Gerbang Selatan`).
- `jenis` opsional. Bila tidak dikirim, dipakai mode dari sakelar admin.

Respons contoh:

```json
{
  "ok": true,
  "message": "Presensi berhasil dicatat.",
  "data": {
    "nama": "Rafif",
    "nis": "3ir2834823423",
    "gerbang": "Gerbang Selatan",
    "waktu": "20:56:22",
    "jenis": "masuk",
    "status": "terlambat"
  }
}
```

### GET /pantau/data

Query opsional `?gerbang=SEL` atau `?gerbang=UTR` untuk memfilter satu gerbang.

---

## Troubleshooting

**Waktu tercatat salah / beda 3 menit**
Pastikan `config/app.php` memakai `Asia/Jakarta`, lalu `php artisan config:clear`.
Perbedaan menit biasanya karena record memang dibuat beberapa menit sebelumnya.

**ESP32 gagal kirim `[Errno 113] ECONNABORTED`**
IP laptop salah atau beda jaringan. Cek `ipconfig`, samakan `SERVER_HOST`.
ESP32 harus satu jaringan dengan laptop.

**Thonny: `Could not get raw-paste confirmation`**
Tekan Stop, hard-reset ESP32, lalu coba lagi. Jangan jalankan skrip `while True` saat upload.

**`ImportError: no module named 'mfrc522'`**
Upload `firmware/mfrc522.py` ke perangkat lebih dulu.

**RC522 versi `0x00` atau `0xFF`**
Periksa wiring dan pastikan VCC 3.3V.

**Halaman 404 / tidak bisa login**
Pastikan Apache Laragon nyala dan proyek sudah tertaut di `C:\laragon\www\polosan`.

---

## Catatan Keamanan

- Ganti semua password default sebelum produksi.
- Jangan commit berkas `.env` (sudah masuk `.gitignore`).
- Endpoint `/api/tap` tidak memakai autentikasi; batasi akses jaringan bila perlu.
- Data presensi dan identitas siswa bersifat pribadi — jaga akses database.

---

## Lisensi

Proyek ini dibuat untuk keperluan tugas/pembelajaran.

---

## Physical Data Model (PDM)

PDM menampilkan seluruh tabel database beserta kolom, tipe data, primary key, foreign key, dan relasi antar tabel.
DBMS: **MySQL 8.4** (`utf8mb4` / `utf8mb4_unicode_ci`).

```mermaid
erDiagram
    users ||--o{ siswa : "memiliki"
    users ||--o{ kelas : "menjadi wali"
    kelas ||--o{ siswa : "menampung"
    siswa ||--o{ presensi : "melakukan"
    gerbang ||--o{ presensi : "mencatat"
    siswa ||--o{ kartu_pendaftaran : "mendaftarkan"

    users {
        bigint id PK
        varchar name
        varchar email UK
        timestamp email_verified_at
        varchar password
        varchar role
        varchar phone
        tinyint is_active
        varchar remember_token
        timestamp created_at
        timestamp updated_at
    }

    kelas {
        bigint id PK
        varchar nama_kelas UK
        bigint wali_kelas_id FK
        timestamp created_at
        timestamp updated_at
    }

    gerbang {
        bigint id PK
        varchar nama
        varchar kode UK
        varchar lokasi
        tinyint is_active
        timestamp created_at
        timestamp updated_at
    }

    siswa {
        bigint id PK
        bigint user_id FK
        varchar nis UK
        varchar nama
        bigint kelas_id FK
        varchar rfid_uid UK
        varchar photo
        timestamp created_at
        timestamp updated_at
    }

    presensi {
        bigint id PK
        bigint siswa_id FK
        bigint gerbang_id FK
        date tanggal
        datetime waktu
        varchar jenis
        varchar status
        timestamp created_at
        timestamp updated_at
    }

    kartu_pendaftaran {
        bigint id PK
        bigint siswa_id FK
        varchar status
        varchar uid
        timestamp expires_at
        timestamp created_at
        timestamp updated_at
    }

    pengaturan {
        bigint id PK
        varchar key UK
        varchar value
        timestamp created_at
        timestamp updated_at
    }

    password_reset_tokens {
        varchar email PK
        varchar token
        timestamp created_at
    }

    sessions {
        varchar id PK
        bigint user_id
        varchar ip_address
        text user_agent
        longtext payload
        int last_activity
    }

    cache {
        varchar key PK
        mediumtext value
        int expiration
    }

    cache_locks {
        varchar key PK
        varchar owner
        int expiration
    }

    jobs {
        bigint id PK
        varchar queue
        longtext payload
        tinyint attempts
        int reserved_at
        int available_at
        int created_at
    }

    job_batches {
        varchar id PK
        varchar name
        int total_jobs
        int pending_jobs
        int failed_jobs
        longtext failed_job_ids
        mediumtext options
        int cancelled_at
        int created_at
        int finished_at
    }

    failed_jobs {
        bigint id PK
        varchar uuid UK
        text connection
        text queue
        longtext payload
        longtext exception
        timestamp failed_at
    }
```

### Relasi Antar Tabel

| Relasi | Kardinalitas | Kunci |
|---|---|---|
| users → siswa | 1 : N | siswa.user_id → users.id |
| users → kelas | 1 : N | kelas.wali_kelas_id → users.id |
| kelas → siswa | 1 : N | siswa.kelas_id → kelas.id |
| siswa → presensi | 1 : N | presensi.siswa_id → siswa.id |
| gerbang → presensi | 1 : N | presensi.gerbang_id → gerbang.id |
| siswa → kartu_pendaftaran | 1 : N | kartu_pendaftaran.siswa_id → siswa.id |

### Aturan Penghapusan

| Relasi | Aturan | Akibat |
|---|---|---|
| presensi.siswa_id | cascadeOnDelete | Hapus siswa → presensinya ikut terhapus |
| presensi.gerbang_id | cascadeOnDelete | Hapus gerbang → presensinya ikut terhapus |
| kartu_pendaftaran.siswa_id | cascadeOnDelete | Hapus siswa → sesi pendaftaran terhapus |
| siswa.user_id | nullOnDelete | Hapus user → siswa tetap ada, user_id null |
| siswa.kelas_id | nullOnDelete | Hapus kelas → siswa tetap ada, kelas_id null |
| kelas.wali_kelas_id | nullOnDelete | Hapus wali → kelas tetap ada, wali null |

Detail kolom per tabel tersedia di [`docs/PDM.md`](docs/PDM.md).