# CloudStorageUTS

**Web-Based Cloud Storage Application Using Google Drive API**

[![PHP](https://img.shields.io/badge/PHP-Backend-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Google Drive API](https://img.shields.io/badge/Google-Drive%20API-4285F4?logo=googledrive&logoColor=white)](https://developers.google.com/drive)
[![Status](https://img.shields.io/badge/Status-Hosted-success)](https://cloudstorageuts.rf.gd/)

## Live Demo

**Website:** https://cloudstorageuts.rf.gd/

**GitHub Repository:** https://github.com/FerdinandJeconio/cloudstorage-uts

## Project Description

CloudStorageUTS merupakan aplikasi cloud storage berbasis web yang mengintegrasikan Google Drive API sebagai layanan penyimpanan file.

Aplikasi ini dirancang untuk membantu pengguna mengelola file melalui antarmuka web, mulai dari mengunggah, melihat, mengunduh, hingga menghapus file.

## Features

- Dashboard untuk mengakses aplikasi.
- Upload file ke Google Drive.
- Menampilkan daftar file.
- Download file.
- Menghapus file.
- Integrasi Google Drive API.
- Autentikasi Google OAuth 2.0.

## Technologies Used

| Teknologi | Kegunaan |
|---|---|
| PHP | Backend aplikasi |
| HTML | Struktur halaman web |
| CSS | Tampilan antarmuka |
| Composer | Dependency management |
| Google Drive API | Integrasi penyimpanan file |
| Google OAuth 2.0 | Autentikasi Google |

## Project Structure

```text
CloudStorageUTS/
├── config/
│   ├── .htaccess
│   └── config.php
├── css/
│   └── style.css
├── includes/
│   └── sidebar.php
├── dashboard.php
├── delete.php
├── download.php
├── files.php
├── index.php
├── logout.php
├── oauth2callback.php
├── upload-page.php
├── upload.php
├── composer.json
├── composer.lock
├── .htaccess
└── README.md
```

## Installation

### Requirements

- PHP
- Composer
- Google Cloud Project
- Google Drive API enabled
- Google OAuth 2.0 credentials

### Setup

1. Clone repository:

```bash
git clone https://github.com/FerdinandJeconio/cloudstorage-uts.git
```

2. Masuk ke direktori proyek:

```bash
cd cloudstorage-uts
```

3. Install dependencies:

```bash
composer install
```

4. Buat OAuth 2.0 credentials melalui Google Cloud Console.

5. Simpan file `credentials.json` di lokasi privat di luar repository.

6. Atur environment variable `GOOGLE_CREDENTIALS_PATH` agar menunjuk ke lokasi file credentials.

7. Atur `GOOGLE_REDIRECT_URI` sesuai alamat aplikasi dan daftarkan URI tersebut pada konfigurasi OAuth Google.

8. Jalankan aplikasi melalui web server PHP yang sudah dikonfigurasi.

## Security

- File kredensial Google tidak disimpan di repository publik.
- Gunakan environment variable untuk konfigurasi sensitif.
- Jangan mengunggah access token, refresh token, atau password.
- Gunakan HTTPS pada lingkungan production.

## Developer

**Ferdinand Jeconio**

Project: CloudStorageUTS

GitHub: https://github.com/FerdinandJeconio

---

*CloudStorageUTS — Web-Based Cloud Storage Using Google Drive API.*