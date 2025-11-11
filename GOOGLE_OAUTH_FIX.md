# 🔧 Hướng dẫn khắc phục lỗi Google OAuth 404

## ✅ **ĐÃ SỬA:**

1. ✅ **Sửa route callback** - Từ `auth/google/callback` → `google/callback` (vì đã có prefix `auth`)
2. ✅ **Cải thiện error handling** - Thêm try-catch và logging
3. ✅ **Cải thiện redirect** - Dùng route name thay vì URL string

---

## 🚀 **BƯỚC TIẾP THEO:**

### **BƯỚC 1: Kiểm tra file `.env`**

Mở file `.env` và kiểm tra có các dòng sau:

```env
GOOGLE_CLIENT_ID=your-client-id.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=your-client-secret
GOOGLE_REDIRECT=http://127.0.0.1:8000/auth/google/callback
```

**⚠️ QUAN TRỌNG:** 
- `GOOGLE_REDIRECT` phải **CHÍNH XÁC** là: `http://127.0.0.1:8000/auth/google/callback`
- Nếu bạn dùng domain khác (ví dụ: `http://localhost:8000`), thì cập nhật cho đúng!

---

### **BƯỚC 2: Kiểm tra Google Cloud Console**

1. **Vào Google Cloud Console:**
   - https://console.cloud.google.com/
   - Chọn project của bạn

2. **Vào APIs & Services → Credentials:**
   - https://console.cloud.google.com/apis/credentials

3. **Kiểm tra OAuth 2.0 Client ID:**
   - Click vào OAuth client ID của bạn
   - Kiểm tra **"Authorized redirect URIs"**

4. **Thêm Redirect URI:**
   ```
   http://127.0.0.1:8000/auth/google/callback
   ```
   
   **Nếu bạn dùng localhost:**
   ```
   http://localhost:8000/auth/google/callback
   ```

5. **Lưu lại** (Save)

---

### **BƯỚC 3: Clear cache Laravel**

```bash
php artisan config:cache
php artisan route:cache
php artisan cache:clear
```

---

### **BƯỚC 4: Test lại**

1. Truy cập: `http://127.0.0.1:8000/auth/login`
2. Click nút **"Đăng nhập bằng Google"**
3. Chọn tài khoản Google
4. Xem có redirect về đúng không

---

## 🔴 **CÁC LỖI PHỔ BIẾN:**

### ❌ **Lỗi: "redirect_uri_mismatch"**

**Nguyên nhân:** Redirect URI trong Google Console không khớp với `.env`

**Cách fix:**
1. Kiểm tra `GOOGLE_REDIRECT` trong `.env`
2. Kiểm tra "Authorized redirect URIs" trong Google Console
3. Đảm bảo **CHÍNH XÁC** giống nhau (kể cả `http` vs `https`, `localhost` vs `127.0.0.1`)

**Ví dụ:**
- ✅ Đúng: Cả 2 đều là `http://127.0.0.1:8000/auth/google/callback`
- ❌ Sai: `.env` là `http://localhost:8000` nhưng Google Console là `http://127.0.0.1:8000`

---

### ❌ **Lỗi: "invalid_client"**

**Nguyên nhân:** Client ID hoặc Client Secret sai

**Cách fix:**
1. Vào Google Cloud Console → Credentials
2. Copy **Client ID** và **Client Secret** mới
3. Cập nhật vào `.env`
4. Chạy: `php artisan config:cache`

---

### ❌ **Lỗi: "access_denied"**

**Nguyên nhân:** User từ chối cấp quyền

**Cách fix:**
- User cần click **"Allow"** khi Google hỏi quyền truy cập

---

### ❌ **Lỗi: 404 Not Found**

**Nguyên nhân:** Route không tồn tại

**Cách fix:**
1. Chạy: `php artisan route:list --name=google`
2. Kiểm tra có route `auth.google-callback` không
3. Nếu không có → Chạy: `php artisan route:cache`

---

## 📝 **CHECKLIST:**

- [ ] File `.env` có `GOOGLE_CLIENT_ID`
- [ ] File `.env` có `GOOGLE_CLIENT_SECRET`
- [ ] File `.env` có `GOOGLE_REDIRECT=http://127.0.0.1:8000/auth/google/callback`
- [ ] Google Console có "Authorized redirect URIs" = `http://127.0.0.1:8000/auth/google/callback`
- [ ] Đã chạy `php artisan config:cache`
- [ ] Đã chạy `php artisan route:cache`
- [ ] Route `auth.google-callback` tồn tại (check bằng `php artisan route:list`)

---

## 🧪 **TEST NHANH:**

### **Test 1: Kiểm tra route**

```bash
php artisan route:list --name=google
```

**Kết quả mong đợi:**
```
GET|HEAD  auth/google/callback  auth.login-google-callback  › AuthController@loginGoogleCallback
GET|HEAD  auth/login/google     auth.login-google          › AuthController@loginGoogle
```

### **Test 2: Kiểm tra config**

```bash
php artisan tinker
```

```php
config('services.google.client_id')
config('services.google.client_secret')
config('services.google.redirect')
```

**Kết quả mong đợi:**
- Tất cả đều có giá trị (không phải `null`)

---

## 🆘 **VẪN CHƯA ĐƯỢC?**

### **Debug steps:**

1. **Kiểm tra Laravel logs:**
   ```bash
   tail -f storage/logs/laravel.log
   ```
   Thử đăng nhập lại và xem log có lỗi gì không

2. **Kiểm tra Google Console:**
   - Vào "OAuth consent screen"
   - Đảm bảo app đã được publish hoặc bạn đã thêm test user

3. **Test với Postman/curl:**
   ```bash
   curl "http://127.0.0.1:8000/auth/login/google"
   ```
   Xem có redirect đến Google không

4. **Kiểm tra browser console:**
   - Mở F12 → Network tab
   - Xem request đến `/auth/google/callback` có lỗi gì không

---

## 📞 **Liên hệ:**

Nếu vẫn chưa fix được, gửi cho mình:

1. **Screenshot lỗi** (404 page hoặc error message)
2. **Laravel logs** (từ `storage/logs/laravel.log`)
3. **Output của:** `php artisan route:list --name=google`
4. **File `.env`** (chỉ phần Google OAuth, ẩn Client Secret)
5. **Screenshot Google Console** (Authorized redirect URIs)

---

## 🎉 **Sau khi fix:**

Bạn sẽ thấy:
- ✅ Click "Đăng nhập bằng Google" → Redirect đến Google
- ✅ Chọn tài khoản → Redirect về `/auth/google/callback`
- ✅ Tự động đăng nhập và redirect đến `/users/profile`

**Chúc bạn sớm fix được!** 🚀

