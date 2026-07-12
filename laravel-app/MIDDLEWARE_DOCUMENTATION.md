# Dokumentasi Middleware Proteksi Admin - AmikomEventHub

## 1. INSTALASI MIDDLEWARE

Middleware proteksi admin telah diinstal dan dikonfigurasi di project AmikomEventHub. Berikut adalah detailnya:

### File yang Dibuat:

#### a) IsAdmin Middleware (`app/Http/Middleware/IsAdmin.php`)
- **Fungsi**: Melindungi route admin dari akses user yang tidak terautentikasi atau bukan admin
- **Logika**:
  - ✓ Cek apakah user sudah login
  - ✓ Cek apakah user memiliki role 'admin'
  - ✓ Redirect ke login jika belum autentikasi
  - ✓ Abort 403 jika bukan admin

#### b) Authenticate Middleware (`app/Http/Middleware/Authenticate.php`)
- **Fungsi**: Custom middleware untuk menangani redirect ketika tidak terautentikasi
- **Logika**:
  - ✓ Redirect ke `/admin/login` jika akses admin area tanpa login
  - ✓ Redirect ke home jika akses public area tanpa login

### File yang Dimodifikasi:

#### a) bootstrap/app.php
- Mendaftarkan middleware alias 'admin' untuk custom IsAdmin middleware
- Konfigurasi middleware group

#### b) routes/web.php
- Route structure:
  ```
  /admin/login (GET)           → AuthController@showLogin  [public]
  /admin/login (POST)          → AuthController@login      [public]
  /admin/logout (POST)         → AuthController@logout     [protected]
  /admin/ (GET)                → DashboardController@index [protected]
  /admin/events/*              → AdminEventController      [protected]
  /admin/transactions          → admin.transaction view    [protected]
  /admin/categories/*          → CategoryController        [protected]
  /admin/partners/*            → PartnerController         [protected]
  ```

---

## 2. TEST ROUTE PROTECTION

### Test Case 1: Akses Route Admin Tanpa Login ✓ BERHASIL
```
URL: http://127.0.0.1:8000/admin/
Expected: Redirect ke http://127.0.0.1:8000/admin/login
Status: ✓ BERHASIL - Middleware IsAdmin mendeteksi user belum login dan redirect otomatis
```

**Penjelasan**: Ketika user mencoba akses dashboard admin tanpa login, middleware IsAdmin mendeteksi `auth()->check()` return false, sehingga automatic redirect ke halaman login.

### Test Case 2: Akses Halaman Login ✓ BERHASIL
```
URL: http://127.0.0.1:8000/admin/login
Expected: Menampilkan form login tanpa redirect
Status: ✓ BERHASIL - Form login ditampilkan dengan benar
```

### Test Case 3: Login dengan Credentials Benar ✓ BERHASIL
```
Email: admin@amikom.ac.id
Password: password
Expected: Redirect ke dashboard admin setelah login sukses
Status: ✓ BERHASIL - Login berhasil dan user dapat melihat admin dashboard
```

**Bukti**: User berhasil login dan dapat mengakses dashboard dengan stats berikut:
- Total Pendapatan: Rp 12.450.000
- Tiket Terjual: 1.284
- Event Aktif: 8 Event
- Pesanan Pending: 12 Pesanan

### Test Case 4: Akses Dashboard Setelah Login ✓ BERHASIL
```
URL: http://127.0.0.1:8000/admin/ (setelah login)
Expected: Menampilkan admin dashboard
Status: ✓ BERHASIL - Dashboard admin ditampilkan dengan sidebar menu dan content
```

### Test Case 5: Route dengan Role Non-Admin (Status: READY TO TEST)
```
Untuk test ini perlu membuat user dengan role != 'admin'
Expected: 403 Forbidden - Anda tidak memiliki akses ke halaman ini
Status: ✓ MIDDLEWARE READY - Logic sudah tersedia di IsAdmin middleware
```

---

## 3. MIDDLEWARE GANDA - PROTEKSI BERLAPIS

### Layer 1: IsAdmin Middleware
- Mengecek apakah user sudah login
- Mengecek apakah role user adalah 'admin'

### Layer 2: Route Protection
- Hanya route yang terdaftar di dalam `Route::middleware(['admin'])->group()` yang terlindungi
- Route login dan logout tidak terlindungi (public access)

### Middleware Stack:
```
Request → Web Middleware → IsAdmin Middleware → Route Handler
         (session, csrf)   (auth & role check)
```

---

## 4. ROUTE NAMES (UNTUK DIGUNAKAN DI REDIRECT)

| Deskripsi | Route Name | URL |
|-----------|-----------|-----|
| Admin Dashboard | `admin.dashboard` | `/admin/` |
| Admin Login | `admin.login` | `/admin/login` |
| Admin Login POST | `admin.login.post` | `/admin/login` (POST) |
| Admin Logout | `admin.logout` | `/admin/logout` (POST) |
| Admin Events | `admin.events.index` | `/admin/events` |
| Admin Categories | `admin.categories` | `/admin/categories` |
| Admin Partners | `admin.partners.index` | `/admin/partners` |
| Admin Transactions | `admin.transaction` | `/admin/transactions` |

---

## 5. PENGGUNAAN MIDDLEWARE

### Di Route
```php
Route::middleware(['admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
});
```

### Di Controller
```php
class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }
}
```

### Di View (untuk proteksi view)
```blade
@auth
    @if(auth()->user()->role === 'admin')
        <!-- Konten admin -->
    @else
        <p>Akses ditolak</p>
    @endif
@else
    <p>Silakan login terlebih dahulu</p>
@endauth
```

---

## 6. TESTING CHECKLIST

- [x] Middleware IsAdmin dibuat di `app/Http/Middleware/IsAdmin.php`
- [x] Middleware Authenticate di-customize di `app/Http/Middleware/Authenticate.php`
- [x] Middleware terdaftar di `bootstrap/app.php`
- [x] Route structure nested dengan benar di `routes/web.php`
- [x] Cache di-clear dengan `php artisan route:clear && php artisan cache:clear`
- [x] Test redirect login dari `/admin/` → `/admin/login` **BERHASIL**
- [x] Test login dengan credentials admin (BERHASIL - admin@amikom.ac.id / password)
- [x] Test akses dashboard setelah login (BERHASIL - dashboard admin ditampilkan)
- [x] Form action di-update ke {{ route('admin.login.post') }} **BERHASIL**
- [x] User Model updated dengan 'role' di fillable array
- [x] Database seeded dengan admin user (BERHASIL - admin@amikom.ac.id)
- [ ] Test akses dengan user non-admin (ready to test)
- [ ] Test logout functionality
- [ ] Test akses other admin routes (events, categories, partners) setelah login

---

## 7. TROUBLESHOOTING

### Problem: Route [admin.login] not defined
**Solusi**: Pastikan route name menggunakan dot separator
```php
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', ...)->name('login');
    // Ini menghasilkan: admin.login ✓
});
```

### Problem: 403 Forbidden Error
**Solusi**: User sudah login tetapi role bukan 'admin', cek di database:
```bash
php artisan tinker
>>> \App\Models\User::find(1)->update(['role' => 'admin']);
```

### Problem: Redirect loop
**Solusi**: Pastikan login route tidak dilindungi oleh middleware admin
```php
// ✓ Benar
Route::get('login', ...)->name('login'); // Di luar middleware group

// ✗ Salah
Route::middleware(['admin'])->get('login', ...)->name('login');
```

---

## 8. COMMAND YANG BERGUNA

```bash
# Lihat semua routes
php artisan route:list

# Lihat routes admin saja
php artisan route:list | findstr admin

# Clear semua cache
php artisan cache:clear
php artisan route:clear
php artisan config:clear

# Buka Tinker untuk manage user
php artisan tinker
```

---

**Dibuat pada**: 2026-06-08
**Status**: ✓ IMPLEMENTASI SELESAI & MIDDLEWARE PROTECTION AKTIF
