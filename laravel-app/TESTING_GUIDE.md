# Testing Guide: Admin Middleware Protection

## Quick Test - Verify Middleware Works

### Method 1: Fresh Browser Window (Recommended for UI Testing)

1. **Clear browser cache completely:**
   - Chrome: `Ctrl+Shift+Delete` → Clear all cookies and site data
   - Firefox: `Ctrl+Shift+Delete` → Clear Cookies and Site Data
   - Edge: `Ctrl+Shift+Delete` → Clear browsing data

2. **Open a NEW browser window (don't use same window)**

3. **Type URL:** `http://127.0.0.1:8000/admin/`

4. **Expected Result:** ✅ You should be redirected to `http://127.0.0.1:8000/admin/login`

### Method 2: Incognito/Private Window (Easiest)

1. **Open private/incognito window** (doesn't use stored cookies)
2. **Type URL:** `http://127.0.0.1:8000/admin/`
3. **Expected Result:** ✅ Redirected to login page

### Method 3: Fresh HTTP Request (For Developers)

**Windows PowerShell:**
```powershell
# Test /admin/ route
(Invoke-WebRequest -Uri "http://127.0.0.1:8000/admin/" -UseBasicParsing -MaximumRedirection 0).StatusCode

# Test /admin/events route  
(Invoke-WebRequest -Uri "http://127.0.0.1:8000/admin/events" -UseBasicParsing -MaximumRedirection 0).StatusCode

# Both should return 302
```

**Expected Output:** `302` (redirect status code)

**Linux/Mac Terminal:**
```bash
# Test /admin/ route
curl -I http://127.0.0.1:8000/admin/

# Test /admin/events route
curl -I http://127.0.0.1:8000/admin/events/

# Both should show: HTTP/1.1 302 Found
# With header: Location: http://127.0.0.1:8000/admin/login
```

---

## Full Workflow Test

### Test 1: Verify Protection Without Authentication

```
1. Clear browser cookies
2. Try to access: http://127.0.0.1:8000/admin/
3. ✅ Should redirect to http://127.0.0.1:8000/admin/login
```

### Test 2: Login and Access Dashboard

```
1. On login page, enter credentials:
   - Email: admin@amikom.ac.id
   - Password: password

2. Click "Masuk" (Login)

3. ✅ Should see Admin Dashboard with:
   - Main menu sidebar
   - Dashboard statistics
   - Recent transactions
```

### Test 3: Access Other Protected Routes

```
After login, you should access all these routes without redirect:

1. http://127.0.0.1:8000/admin/events
   ✅ Event management page

2. http://127.0.0.1:8000/admin/categories  
   ✅ Category management page

3. http://127.0.0.1:8000/admin/partners
   ✅ Partner management page

4. http://127.0.0.1:8000/admin/transactions
   ✅ Transactions report page
```

### Test 4: Verify Logout Protection

```
1. Click "Keluar" (Logout) button

2. You should be redirected to: http://127.0.0.1:8000/

3. Try to access: http://127.0.0.1:8000/admin/
   ✅ Should redirect to login page again
```

### Test 5: Test Non-Admin User Access (If Available)

```
If you have a non-admin user account:

1. Login with non-admin credentials

2. Try to access: http://127.0.0.1:8000/admin/
   ✅ Should see 403 Forbidden error
   Message: "Anda tidak memiliki akses ke halaman ini. Hanya admin yang diizinkan."
```

---

## Debug Mode: View Middleware Logs

To see middleware execution logs:

```powershell
# View last 10 log entries
cd c:\laragon\www\laravel-app
Get-Content storage/logs/laravel.log -Tail 10

# Search for middleware logs
Get-Content storage/logs/laravel.log | Select-String "IsAdmin"
```

**Expected Debug Output:**
```
[2026-06-08 13:57:51] local.DEBUG: IsAdmin Middleware: Checking auth for admin/events  
[2026-06-08 13:57:51] local.DEBUG: IsAdmin Middleware: User not authenticated, redirecting to login
```

---

## Troubleshooting

### Issue: Still seeing admin dashboard without login

**Solution:**
1. Your browser still has active session cookies
2. Clear all cookies for `127.0.0.1:8000`
3. Close ALL browser windows
4. Open a NEW browser window or use incognito mode

### Issue: "View [admin.dashboard] not found"

**Solution:**
1. Run: `php artisan view:clear`
2. Refresh browser

### Issue: Getting 404 on admin routes

**Solution:**
1. Run: `php artisan route:cache` then `php artisan route:clear`
2. Verify routes with: `php artisan route:list | Select-String admin`

---

## Verification Checklist

- [ ] Unauthenticated requests redirect to login
- [ ] Login with admin@amikom.ac.id / password succeeds
- [ ] Dashboard is accessible after login
- [ ] Can navigate between admin sections (Events, Categories, Partners, Transactions)
- [ ] Logout redirects to home page
- [ ] Protected routes are blocked again after logout
- [ ] Debug logs show middleware is being called

**All checked?** ✅ Admin middleware protection is working perfectly!
