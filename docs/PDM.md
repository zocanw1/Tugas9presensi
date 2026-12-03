# Physical Data Model (PDM) — Tugas9presensi

## Pengertian

Physical Data Model (PDM) adalah representasi fisik database yang siap diimplementasikan pada DBMS tertentu. PDM memuat nama tabel, nama kolom, tipe data kolom, primary key, foreign key, indeks, dan relasi antar tabel (Kadir, 2021; Rosa & Shalahuddin, 2013).

DBMS yang digunakan: **MySQL 8.4** dengan charset `utf8mb4` dan collation `utf8mb4_unicode_ci`.

---

## Diagram PDM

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

---

## Detail Tabel Domain

### users

| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id | bigint unsigned | PK, auto increment | ID pengguna |
| name | varchar(255) | | Nama lengkap |
| email | varchar(255) | UK | Email login |
| email_verified_at | timestamp | nullable | Verifikasi email |
| password | varchar(255) | | Hash bcrypt |
| role | varchar(255) | | `admin` \| `walikelas` \| `siswa` |
| phone | varchar(255) | nullable | Nomor telepon |
| is_active | tinyint(1) | default 1 | Status aktif |
| remember_token | varchar(100) | nullable | Token remember me |
| created_at / updated_at | timestamp | nullable | Audit waktu |

### kelas

| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id | bigint unsigned | PK | ID kelas |
| nama_kelas | varchar(255) | UK | Nama kelas, mis. `XII SIJA 2` |
| wali_kelas_id | bigint unsigned | FK → users.id, nullOnDelete | Wali kelas |
| created_at / updated_at | timestamp | nullable | Audit waktu |

### gerbang

| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id | bigint unsigned | PK | ID gerbang |
| nama | varchar(255) | | Nama gerbang |
| kode | varchar(255) | UK | `SEL` / `UTR` |
| lokasi | varchar(255) | nullable | Lokasi fisik |
| is_active | tinyint(1) | default 1 | Gerbang aktif |
| created_at / updated_at | timestamp | nullable | Audit waktu |

### siswa

| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id | bigint unsigned | PK | ID siswa |
| user_id | bigint unsigned | FK → users.id, nullOnDelete | Akun login siswa |
| nis | varchar(255) | UK | Nomor induk siswa |
| nama | varchar(255) | | Nama siswa |
| kelas_id | bigint unsigned | FK → kelas.id, nullOnDelete | Kelas siswa |
| rfid_uid | varchar(255) | UK, nullable | UID kartu RFID |
| photo | varchar(255) | nullable | Foto siswa |
| created_at / updated_at | timestamp | nullable | Audit waktu |

### presensi

| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id | bigint unsigned | PK | ID presensi |
| siswa_id | bigint unsigned | FK → siswa.id, cascadeOnDelete | Siswa |
| gerbang_id | bigint unsigned | FK → gerbang.id, cascadeOnDelete | Gerbang |
| tanggal | date | | Tanggal presensi |
| waktu | datetime | | Jam presensi |
| jenis | varchar(255) | default `masuk` | `masuk` \| `pulang` |
| status | varchar(255) | default `hadir` | `hadir` \| `terlambat` \| `pulang` |
| created_at / updated_at | timestamp | nullable | Audit waktu |

Indeks: `(tanggal, jenis)`, `(siswa_id, tanggal)`.

### kartu_pendaftaran

| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id | bigint unsigned | PK | ID sesi pendaftaran |
| siswa_id | bigint unsigned | FK → siswa.id, cascadeOnDelete | Siswa tujuan |
| status | varchar(255) | default `menunggu` | `menunggu` \| `selesai` \| `dibatalkan` \| `kedaluwarsa` \| `gagal` |
| uid | varchar(255) | nullable | UID yang berhasil didaftarkan |
| expires_at | timestamp | nullable | Batas waktu tap |
| created_at / updated_at | timestamp | nullable | Audit waktu |

### pengaturan

| Kolom | Tipe | Kunci | Keterangan |
|---|---|---|---|
| id | bigint unsigned | PK | ID pengaturan |
| key | varchar(255) | UK | Nama kunci, mis. `mode_presensi` |
| value | varchar(255) | nullable | Nilai kunci |
| created_at / updated_at | timestamp | nullable | Audit waktu |

> `key` adalah kata terlarang di MySQL; Laravel mengutipnya otomatis.

---

## Tabel Infrastruktur Laravel

| Tabel | Fungsi |
|---|---|
| password_reset_tokens | Token reset password |
| sessions | Sesi login |
| cache | Cache aplikasi |
| cache_locks | Lock cache |
| jobs | Antrian job |
| job_batches | Batch job |
| failed_jobs | Job gagal |

---

## Relasi Antar Tabel

| Relasi | Kardinalitas | Kunci |
|---|---|---|
| users → siswa | 1 : N | siswa.user_id → users.id |
| users → kelas | 1 : N | kelas.wali_kelas_id → users.id |
| kelas → siswa | 1 : N | siswa.kelas_id → kelas.id |
| siswa → presensi | 1 : N | presensi.siswa_id → siswa.id |
| gerbang → presensi | 1 : N | presensi.gerbang_id → gerbang.id |
| siswa → kartu_pendaftaran | 1 : N | kartu_pendaftaran.siswa_id → siswa.id |

---

## Aturan Penghapusan (Delete Rule)

| Relasi | Aturan | Akibat |
|---|---|---|
| presensi.siswa_id | cascadeOnDelete | Hapus siswa → presensinya ikut terhapus |
| presensi.gerbang_id | cascadeOnDelete | Hapus gerbang → presensinya ikut terhapus |
| kartu_pendaftaran.siswa_id | cascadeOnDelete | Hapus siswa → sesi pendaftaran terhapus |
| siswa.user_id | nullOnDelete | Hapus user → siswa tetap ada, user_id null |
| siswa.kelas_id | nullOnDelete | Hapus kelas → siswa tetap ada, kelas_id null |
| kelas.wali_kelas_id | nullOnDelete | Hapus wali → kelas tetap ada, wali null |

---

## Sumber

- Kadir, 2021 — *Basis Data*, dalam modul PDM STMIK STIKOM Indonesia.
- Rosa & Shalahuddin, 2013 — *Membangun Aplikasi Berbasis Web*.
- Agile Modeling — *Physical Data Models (PDM)s: An Agile Introduction*.