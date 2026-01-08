# PHP Security Labs (Local Only)
Tiga lab kecil untuk praktikum:
1) CSRF (MiniBank)
2) File Upload (ProfileApp)
3) Brute Force (AuthLab)

## Prasyarat
- PHP 8.1+ (disarankan 8.2/8.3)
- Ekstensi: pdo_sqlite, fileinfo, gd (untuk re-encode image di upload FIX)
  - cek: `php -m | egrep "pdo_sqlite|fileinfo|gd"`

## Cara menjalankan (PHP built-in server)
Masuk ke folder lab yang ingin dijalankan, lalu:

### CSRF
```bash
cd csrf
php init_db.php
php -S 127.0.0.1:8001 -t public public/router.php
```
Buka http://127.0.0.1:8001

### File Upload
```bash
cd upload
php init_db.php
php -S 127.0.0.1:8002 -t public public/router.php
```

### Brute Force
```bash
cd bruteforce
php init_db.php
php -S 127.0.0.1:8003 -t public public/router.php
```

## Mode VULN vs FIX
Di setiap lab ada `config.php`:
- `MODE = 'vuln'` untuk melihat kerentanan
- `MODE = 'fixed'` untuk melihat mitigasi + retest

Ubah MODE, lalu refresh browser.

> Catatan: Ini untuk lingkungan lokal/kelas saja.
