# Chat Aplication Laravel

Project ini berisi fitur sesuai gambar tugas:

- User Authentication: register, login, logout memakai Laravel Breeze.
- WebSocket Integration: realtime chat memakai Laravel Reverb + Laravel Echo.
- Private Chat: pilih user di sidebar lalu kirim pesan pribadi.
- Group Chat: tombol Group Chat memakai room `general`.
- User Presence Tracking: status online/offline sederhana.

## Cara Menjalankan Project

### 1. Buka terminal di folder project

```powershell
cd "C:\Users\My HP\chat-aplication"
```

### 2. Install dependency PHP

```powershell
composer install
composer require laravel/reverb
```

Jika folder `vendor` sudah ada, tetap jalankan `composer require laravel/reverb` supaya command WebSocket tersedia.

### 3. Install dependency JavaScript

```powershell
npm install
```

### 4. Buat APP_KEY jika belum ada

```powershell
php artisan key:generate
```

### 5. Pilih Database

#### Opsi A: SQLite, paling mudah

File `database/database.sqlite` sudah disiapkan. Pastikan `.env` berisi:

```env
DB_CONNECTION=sqlite
```

Lalu jalankan:

```powershell
php artisan migrate
```

#### Opsi B: MySQL/XAMPP

Aktifkan Apache dan MySQL di XAMPP. Buat database bernama:

```text
chat_aplication
```

Ubah `.env` menjadi:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=chat_aplication
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan:

```powershell
php artisan config:clear
php artisan migrate
```

### 6. Jalankan program dengan 3 terminal

Terminal 1:

```powershell
php artisan serve
```

Terminal 2:

```powershell
npm run dev
```

Terminal 3:

```powershell
php artisan reverb:start
```

### 7. Buka browser

```text
http://127.0.0.1:8000/register
```

Buat 2 akun berbeda. Login akun pertama di browser biasa, login akun kedua di incognito/browser lain. Buka:

```text
http://127.0.0.1:8000/chat
```

Tes Group Chat dan Private Chat.

## Solusi Error Umum

### Missing APP_KEY

```powershell
php artisan key:generate
php artisan config:clear
```

### Database SQLite tidak ada

```powershell
New-Item database/database.sqlite
php artisan migrate
```

### npm tidak bisa di PowerShell

```powershell
Set-ExecutionPolicy RemoteSigned -Scope CurrentUser
npm -v
```

### phpMyAdmin error mysqli

Aktifkan `extension=mysqli` dan `extension=pdo_mysql` di file `php.ini`, lalu restart Apache.

