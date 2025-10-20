# ⚡ Quick Start - Notification System

## 🚀 Các Lệnh Cần Chạy Ngay

### 1. Chạy Migration
```bash
php artisan migrate
```

### 2. Clear Cache
```bash
php artisan config:cache
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

### 3. Build Assets (nếu chưa có Pusher setup)
```bash
npm install
npm run dev
```

### 4. (Optional) Chạy Queue Worker
```bash
php artisan queue:work
```

## ⚙️ Cấu Hình .env

Đảm bảo trong file `.env` có:

```env
BROADCAST_DRIVER=pusher

PUSHER_APP_ID=your_app_id
PUSHER_APP_KEY=your_app_key
PUSHER_APP_SECRET=your_app_secret
PUSHER_APP_CLUSTER=your_cluster

MIX_PUSHER_APP_KEY="${PUSHER_APP_KEY}"
MIX_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}"
```

## 📝 Chưa Có Pusher Account?

1. Truy cập: https://pusher.com/
2. Đăng ký tài khoản miễn phí
3. Tạo app mới → Channels
4. Copy credentials vào `.env`
5. Chạy: `php artisan config:cache`
6. Chạy: `npm run dev`

## ✅ Kiểm Tra Hoạt Động

1. Đăng nhập vào 2 tài khoản khác nhau (2 browser/incognito)
2. Tài khoản A gửi tin nhắn cho tài khoản B
3. Tài khoản B sẽ thấy thông báo ngay lập tức! 🎉

## 🎯 Các Tính Năng

- ✅ Thông báo tin nhắn mới
- ✅ Thông báo comment mới
- ✅ Badge đếm số thông báo chưa đọc
- ✅ Dropdown hiển thị danh sách thông báo
- ✅ Toast popup khi có thông báo mới
- ✅ Browser notification (nếu user cho phép)
- ✅ Real-time với Pusher
- ✅ Đánh dấu đã đọc/chưa đọc
- ✅ Xóa thông báo

## 🐛 Nếu Có Lỗi

**Echo is not defined:**
```bash
npm install
npm run dev
php artisan cache:clear
```

**Notifications không hiển thị:**
- Kiểm tra Pusher credentials trong `.env`
- Kiểm tra browser console (F12) để xem lỗi
- Đảm bảo đã chạy migration

**Database error:**
```bash
php artisan migrate:fresh  # Cẩn thận: Xóa toàn bộ data
# Hoặc
php artisan migrate:rollback
php artisan migrate
```

## 📚 Xem Hướng Dẫn Chi Tiết

Đọc file `NOTIFICATION_SETUP_GUIDE.md` để biết thêm chi tiết!

---

**Happy Coding! 🎉**


