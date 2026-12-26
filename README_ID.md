# Flashlite

<img src="./flashlite.png" alt="Flashlite logo" height="120">

**Flashlite** adalah framework PHP ringan yang didistribusikan sebagai paket Composer. Flashlite membantu Anda membangun aplikasi web dengan routing, middleware, controller, repository, konfigurasi, serta CLI untuk mempercepat pekerjaan pengembangan.

## Persyaratan

- PHP dengan dukungan CLI. Versi PHP minimum yang didukung **8.1**.
- [Composer](https://getcomposer.org/) untuk mengelola dependensi.

## Unduh

Saat ini Flashlite hanya tersedia berupa `.zip`.
Anda bisa mengunduh nya pada repository https://github.com/sterisma/flashlite

## Instalasi

Buat direktori aplikasi PHP Anda sendiri:

```bash
mkdir my-app
cd my-app
```

Inisiasi aplikasi PHP Anda dengan Composer:

```bash
composer init
```

> Anda akan diminta mengisi beberapa informasi terkait aplikasi Anda.

Setelahnya Composer akan membuat file `composer.json` kurang lebih isinya akan seperti ini.

```json
{
  "name": "yourname/my-app",
  "autoload": {
    "psr-4": {
      "App\\": "src/"
    }
  },
  "require": {}
}
```

Tambahkan parameter konfigurasi `repositories` di paling akhir sehingga akan menjadi seperti ini:

```json
{
  "name": "yourname/my-app",
  "autoload": {
    "psr-4": {
      "App\\": "src/"
    }
  },
  "require": {},
  "repositories": [
    {
      "type": "path",
      "url": "../path/to/your/flashlite",
      "options": {
        "symlink": false,
        "reference": "none"
      }
    }
  ]
}
```
Kemudian Flashlite bisa diinstal menggunakan perintah:

```bash
composer require sterisma/flashlite
```
## Flashlite Console

Pada repositori pengembangan Flashlite, CLI tersedia melalui `bin/flash`.

```bash
php ./vendor/bin/flash list
````

**Persyaratan integrasi paket:** CLI yang didistribusikan harus menggunakan direktori kerja **proyek pengguna** sebagai root proyek, bukan direktori instalasi library.

## Mulai Cepat

Setelah Flashlite terpasang dan CLI tersedia, jalankan perintah berikut dari root aplikasi:

```bash
php ./vendor/bin/flash init
php ./vendor/bin/flash serve
```

Buka [http://localhost:8100](http://localhost:8100).

Perintah `init` membuat front controller `public/index.php` dari stub bawaan Flashlite. Aplikasi yang dihasilkan mendaftarkan `$app->sayHello()` sebagai welcome route agar Anda dapat memeriksa apakah framework sudah berjalan sebelum membuat route sendiri.

Untuk menggunakan document root khusus:

```bash
php ./vendor/bin/flash init web
php ./vendor/bin/flash serve --root=web
```

Perintah `init` **tidak menimpa** file `index.php` yang sudah ada.

> Contoh di atas mengasumsikan paket Composer mengekspos executable CLI. Jika versi yang terpasang belum melakukannya, gunakan path executable yang benar. Di repositori sumber Flashlite, perintah yang setara adalah `php ./bin/flash`.

## Struktur Aplikasi

Aplikasi yang menggunakan Flashlite dapat disusun seperti berikut:

```text
my-app/
├── src/
│   ├── Routes/
│   ├── Views/
│   └── storage/
│       └── logs/
├── public/
│   └── index.php
├── vendor/
│   ├── autoload.php
│   └── bin/flash
├── composer.json
└── composer.lock
```

Saat ini, `flash init` **hanya membuat direktori document root yang dipilih beserta `index.php`**. Direktori aplikasi lain pada contoh di atas perlu dibuat sesuai kebutuhan; tidak semuanya dibuat otomatis.

## Bootstrap Aplikasi

Front controller yang dihasilkan mengikuti pola berikut:

```php
<?php

declare(strict_types=1);

use Sterisma\Flashlite\Application\Flashlite;
use Sterisma\Flashlite\Middlewares\CorsMiddleware;

require dirname(__DIR__) . '/vendor/autoload.php';

$app = new Flashlite(dirname(__DIR__));

$app->config(
    'app.debug',
    filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN)
);
$app->config(
    'log.enable',
    filter_var($_ENV['LOG_ENABLE'] ?? false, FILTER_VALIDATE_BOOLEAN)
);
$app->config('logger.path', dirname(__DIR__) . '/src/storage/logs/app.log');
$app->config('view.path', dirname(__DIR__) . '/src/Views');

$app->middleware(CorsMiddleware::class);
$app->sayHello();
$app->loadRoutesFromDirectory(dirname(__DIR__) . '/src/Routes');
$app->run();
```

Front controller tersebut:

1. Memuat autoloader Composer.
2. Membuat instance aplikasi Flashlite dengan root direktori aplikasi Anda.
3. Mengatur konfigurasi debugging, logging, dan lokasi view.
4. Mendaftarkan CORS middleware serta welcome route.
5. Memuat route aplikasi dan mulai menangani request.

Pastikan direktori `src/Routes` tersedia jika versi Flashlite yang digunakan mengharuskan direktori tersebut ada.

## Flashlite CLI

Flashlite menyediakan perintah untuk menginisialisasi aplikasi, menghasilkan komponen aplikasi, dan menjalankan development server lokal.

```bash
php ./vendor/bin/flash list
```

| Perintah          | Fungsi                                    |
| ----------------- | ----------------------------------------- |
| `list`            | Menampilkan daftar perintah yang tersedia |
| `init [root]`     | Membuat front controller aplikasi         |
| `config:database` | Menghasilkan konfigurasi database         |
| `make:controller` | Membuat controller                        |
| `make:repo`       | Membuat repository                        |
| `make:dto`        | Membuat DTO                               |
| `make:route`      | Membuat grup route                        |
| `make:view`       | Membuat view                              |
| `make:api`        | Menghasilkan scaffold API                 |
| `make:middleware` | Membuat middleware                        |
| `make:config`     | Membuat file konfigurasi khusus aplikasi  |
| `serve`           | Menjalankan PHP development server        |

### Inisialisasi Aplikasi

```bash
php ./vendor/bin/flash init
php ./vendor/bin/flash init .
php ./vendor/bin/flash init web
```

- `init` dan `init .` sama-sama menggunakan document root default `public`.
- Nama document root khusus harus berupa satu nama direktori yang hanya berisi huruf, angka, underscore, atau tanda hubung.
- File entry point yang sudah ada tidak akan ditimpa.

### Menjalankan Development Server

```bash
php ./vendor/bin/flash serve
php ./vendor/bin/flash serve --port=8000
php ./vendor/bin/flash serve --host=127.0.0.1 --port=8000 --root=web
```

| Opsi     | Default     | Keterangan             |
| -------- | ----------- | ---------------------- |
| `--host` | `localhost` | Alamat bind server     |
| `--port` | `8100`      | Port server            |
| `--root` | `public`    | Document root aplikasi |

Opsi mendukung format `--port=8000` maupun `--port 8000`. Nilai port yang valid adalah **1 sampai 65535**.

Untuk pengujian dari perangkat lain pada jaringan lokal tepercaya, Anda dapat menggunakan `--host=0.0.0.0`. **PHP built-in server hanya ditujukan untuk pengembangan, bukan lingkungan produksi.**

### Membuat Controller

```bash
php ./vendor/bin/flash make:controller User
php ./vendor/bin/flash make:controller UserController
```

Kedua perintah menghasilkan class `UserController`. Flashlite membaca konfigurasi PSR-4 pada `composer.json` aplikasi Anda untuk menentukan namespace dan lokasi file. Nama controller harus diawali huruf kapital dan hanya boleh mengandung huruf, angka, serta underscore.

Perintah `make:*` lainnya menghasilkan komponen aplikasi sesuai jenisnya. Parameter spesifik mengikuti implementasi command pada versi Flashlite yang terpasang.

## Autoloading Composer untuk Aplikasi Anda

Generator komponen Flashlite membaca mapping PSR-4 dari `composer.json` aplikasi Anda. Contoh konfigurasi:

```json
{
  "autoload": {
    "psr-4": {
      "App\\": "src/"
    }
  }
}
```

Contoh tersebut **hanya bagian autoload**, bukan keseluruhan isi `composer.json`. Pertahankan dependensi yang dibuat Composer saat instalasi, lalu jalankan:

```bash
composer dump-autoload
```

Namespace dan direktori aplikasi Anda boleh berbeda. Generator Flashlite menggunakan mapping PSR-4 pertama dari konfigurasi Composer proyek.

## Pemecahan Masalah

**`File already exists [...]`**  
Flashlite tidak akan menimpa file yang sudah ada. Pilih document root lain atau kelola file yang sudah ada secara manual.

**`Document root '...' does not exist.`**  
Buat direktori melalui `flash init <root>` atau pilih document root yang sudah tersedia.

**`composer.json not found`**  
Jalankan CLI dari root aplikasi yang memiliki file `composer.json`.

**`vendor/bin/flash` tidak ditemukan**  
Periksa apakah paket Flashlite yang terpasang mendeklarasikan executable melalui properti `bin` Composer. Path `bin/flash` dari repositori pengembangan tidak otomatis tersedia di aplikasi pengguna sebelum executable tersebut dipublikasikan dengan benar.

**Port sedang digunakan**  
Pilih port lain, misalnya `php ./vendor/bin/flash serve --port=8001`.

**Direktori route atau view tidak ditemukan**  
Buat direktori `src/Routes` dan `src/Views` yang dibutuhkan, atau sesuaikan path pada bootstrap aplikasi.

## Lisensi

Lihat file lisensi yang didistribusikan bersama paket Flashlite untuk mengetahui ketentuan penggunaannya.
