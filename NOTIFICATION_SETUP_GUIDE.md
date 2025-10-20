# 🔔 Hướng Dẫn Cài Đặt Hệ Thống Thông Báo Real-time

## 📋 Tổng Quan

Hệ thống thông báo real-time đã được tích hợp vào dự án **Chat-mini-zone**, hỗ trợ:
- ✅ Thông báo khi có tin nhắn mới
- ✅ Thông báo khi có comment trên bài viết
- ✅ Real-time broadcasting qua Pusher
- ✅ Browser notifications
- ✅ Toast notifications đẹp mắt
- ✅ Đếm số lượng thông báo chưa đọc
- ✅ Đánh dấu đã đọc/chưa đọc
- ✅ Xóa thông báo

## 🚀 Các Bước Cài Đặt

### Bước 1: Chạy Migration

Tạo bảng notifications trong database:

```bash
php artisan migrate
```

Migration sẽ tạo bảng `notifications` với các trường:
- `id` - ID thông báo
- `user_id` - Người nhận thông báo
- `sender_id` - Người gửi thông báo
- `type` - Loại thông báo (message, comment, like, follow, share)
- `message` - Nội dung thông báo
- `link` - Link đến trang liên quan
- `data` - Dữ liệu bổ sung (JSON)
- `is_read` - Đã đọc chưa
- `read_at` - Thời gian đọc
- `created_at`, `updated_at`

### Bước 2: Cấu Hình Pusher

Trong file `.env`, đảm bảo đã cấu hình Pusher:

```env
BROADCAST_DRIVER=pusher

PUSHER_APP_ID=your_app_id
PUSHER_APP_KEY=your_app_key
PUSHER_APP_SECRET=your_app_secret
PUSHER_APP_CLUSTER=your_cluster

MIX_PUSHER_APP_KEY="${PUSHER_APP_KEY}"
MIX_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}"
```

**Lưu ý:** Nếu chưa có tài khoản Pusher:
1. Đăng ký tại: https://pusher.com/
2. Tạo app mới
3. Copy credentials vào file `.env`

### Bước 3: Build JavaScript Assets

Vì đã thêm code JavaScript mới, cần compile lại assets:

```bash
npm install
npm run dev
```

Hoặc cho production:

```bash
npm run prod
```

### Bước 4: Clear Cache

```bash
php artisan config:cache
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

### Bước 5: Chạy Queue Worker (Optional nhưng khuyến khích)

Để xử lý notifications nhanh hơn với queue:

```bash
php artisan queue:work
```

Hoặc chạy queue worker trong background với supervisor (production).

### Bước 6: Kiểm Tra Broadcasting Config

Trong `config/broadcasting.php`, đảm bảo Pusher được cấu hình đúng:

```php
'pusher' => [
    'driver' => 'pusher',
    'key' => env('PUSHER_APP_KEY'),
    'secret' => env('PUSHER_APP_SECRET'),
    'app_id' => env('PUSHER_APP_ID'),
    'options' => [
        'cluster' => env('PUSHER_APP_CLUSTER'),
        'useTLS' => true,
    ],
],
```

## 📁 Các File Đã Được Tạo/Cập Nhật

### Backend Files

#### Models
- ✅ `app/Models/Notification.php` - Model cho notifications
- ✅ `app/Models/User.php` - Thêm relationships

#### Services
- ✅ `app/Services/NotificationService.php` - Service xử lý logic notifications
- ✅ `app/Services/PostService.php` - Cập nhật để trigger events

#### Controllers
- ✅ `app/Http/Controllers/NotificationController.php` - API endpoints cho notifications

#### Events
- ✅ `app/Events/NotificationSent.php` - Event broadcast notification
- ✅ `app/Events/CommentAdded.php` - Event khi có comment mới

#### Listeners
- ✅ `app/Listeners/CreateMessageNotification.php` - Tạo notification khi có tin nhắn
- ✅ `app/Listeners/CreateCommentNotification.php` - Tạo notification khi có comment

#### Migrations
- ✅ `database/migrations/2025_10_19_000000_create_notifications_table.php`

#### Routes
- ✅ `routes/web.php` - Thêm notification routes
- ✅ `routes/channels.php` - Thêm notification channel

#### Providers
- ✅ `app/Providers/EventServiceProvider.php` - Đăng ký events và listeners

### Frontend Files

#### JavaScript
- ✅ `public/js/notifications.js` - Class NotificationManager xử lý notifications

#### CSS
- ✅ `public/css/notifications.css` - Styles cho notification UI

#### Blade Views
- ✅ `resources/views/components/notification-bell.blade.php` - Component notification bell
- ✅ `resources/views/templates/pages/partials/header.blade.php` - Cập nhật header
- ✅ `resources/views/templates/pages/partials/head.blade.php` - Include CSS
- ✅ `resources/views/templates/pages/partials/script.blade.php` - Include JS

## 🎯 Cách Sử Dụng

### 1. Thông Báo Tự Động

Hệ thống sẽ tự động tạo thông báo khi:
- Có người gửi tin nhắn cho bạn
- Có người comment vào bài viết của bạn

### 2. API Endpoints

#### Lấy danh sách thông báo
```
GET /notifications
```

#### Lấy số lượng chưa đọc
```
GET /notifications/unread-count
```

#### Đánh dấu một thông báo đã đọc
```
POST /notifications/{id}/mark-as-read
```

#### Đánh dấu tất cả đã đọc
```
POST /notifications/mark-all-as-read
```

#### Xóa một thông báo
```
DELETE /notifications/{id}
```

#### Xóa tất cả thông báo
```
DELETE /notifications
```

### 3. Tạo Thông Báo Thủ Công (Nếu Cần)

Trong code của bạn, có thể tạo notification thủ công:

```php
use App\Services\NotificationService;

$notificationService = app(NotificationService::class);

$notificationService->createNotification([
    'user_id' => $receiverId,
    'sender_id' => auth()->id(),
    'type' => 'message', // hoặc 'comment', 'like', 'follow', 'share'
    'message' => 'Tin nhắn thông báo',
    'link' => '/link-to-page',
    'data' => ['extra' => 'data']
]);
```

## 🔧 Customize

### Thêm Loại Thông Báo Mới

1. **Trong NotificationService.php**, thêm method mới:

```php
public function createLikeNotification($like, $post)
{
    return $this->createNotification([
        'user_id' => $post->user_id,
        'sender_id' => $like->user_id,
        'type' => 'like',
        'message' => auth()->user()->name . ' đã thích bài viết của bạn',
        'link' => route('posts.show', $post->id),
    ]);
}
```

2. **Tạo Event mới** (nếu cần):

```php
php artisan make:event PostLiked
```

3. **Tạo Listener**:

```php
php artisan make:listener CreateLikeNotification --event=PostLiked
```

4. **Đăng ký trong EventServiceProvider**

### Customize Icon & Color

Trong `app/Models/Notification.php`, chỉnh sửa các methods:

```php
public function getIconAttribute()
{
    $icons = [
        'message' => 'fa-envelope',
        'comment' => 'fa-comment',
        'like' => 'fa-heart',
        'your_new_type' => 'fa-icon-name',
    ];
    return $icons[$this->type] ?? 'fa-bell';
}
```

## 🐛 Troubleshooting

### Thông báo không hiển thị

1. **Kiểm tra Pusher credentials** trong `.env`
2. **Kiểm tra console browser** để xem log errors
3. **Chắc chắn đã chạy** `npm run dev` sau khi thêm code mới
4. **Kiểm tra** broadcasting config: `php artisan config:cache`

### Echo không được định nghĩa

1. Kiểm tra file `resources/js/bootstrap.js` có import Echo không
2. Chạy lại `npm run dev`
3. Clear browser cache

### Notifications không được lưu vào database

1. Kiểm tra migration đã chạy chưa: `php artisan migrate:status`
2. Kiểm tra EventServiceProvider đã đăng ký listeners chưa
3. Xem Laravel logs: `storage/logs/laravel.log`

### Queue không chạy

1. Đảm bảo queue worker đang chạy: `php artisan queue:work`
2. Hoặc đổi sang sync driver trong `.env`: `QUEUE_CONNECTION=sync`

## 📱 Browser Notifications

Để bật browser notifications:
1. User cần cho phép notifications trong browser
2. Hệ thống sẽ tự động request permission khi load trang
3. Nếu user từ chối, toast notifications vẫn hoạt động

## 🎨 Customize Styles

File CSS: `public/css/notifications.css`

Các class chính:
- `.notification-bell-wrapper` - Container của bell icon
- `.notification-badge` - Badge số lượng chưa đọc
- `#notification-dropdown-wrapper` - Dropdown chứa notifications
- `.notification-item` - Mỗi notification item
- `.notification-unread` - Item chưa đọc
- `.notification-toast` - Toast notification popup

## 📊 Performance Tips

1. **Pagination**: API notifications đã hỗ trợ pagination (mặc định 20/page)
2. **Caching**: Có thể cache unread count trong Redis
3. **Queue**: Sử dụng queue để không block request
4. **Clean old notifications**: Chạy command định kỳ:

```bash
php artisan tinker
>>> app(\App\Services\NotificationService::class)->deleteOldNotifications(30);
```

Hoặc tạo scheduled task trong `app/Console/Kernel.php`:

```php
$schedule->call(function () {
    app(\App\Services\NotificationService::class)->deleteOldNotifications(30);
})->daily();
```

## 🎉 Hoàn Thành!

Hệ thống thông báo real-time đã sẵn sàng sử dụng! 

Nếu gặp vấn đề, check:
1. Laravel logs: `storage/logs/laravel.log`
2. Browser console (F12)
3. Pusher dashboard để xem events

Chúc bạn code vui vẻ! 🚀


