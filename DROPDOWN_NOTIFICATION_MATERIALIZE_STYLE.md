# 🔔 DROPDOWN NOTIFICATION - MATERIALIZE STYLE

## ✅ Hoàn Tất Implementation

### 📋 **Bố Cục Mới (Giống Template Bạn Cung Cấp)**

```html
<ul class="dropdown-content" id="notifications-dropdown">
    <li>
        <h6>NOTIFICATIONS
            <span class="new badge orange accent-3">5</span>
        </h6>
    </li>
    <li class="divider"></li>
    
    <li>
        <a class="black-text" href="#!">
            <span class="material-icons icon-bg-circle cyan small">add_shopping_cart</span>
            A new order has been placed!
        </a>
        <time class="media-meta grey-text darken-2">2 hours ago</time>
    </li>
    
    <li>
        <a class="black-text" href="#!">
            <span class="material-icons icon-bg-circle red small">stars</span>
            Completed the task
        </a>
        <time class="media-meta grey-text darken-2">3 days ago</time>
    </li>
    
    <!-- More notifications... -->
</ul>
```

---

## 🎨 **Thiết Kế Giao Diện**

### **1. Header với Badge:**
```
🔔 [5] ← Icon chuông với badge số thông báo chưa đọc
```

### **2. Dropdown Structure:**
```
┌──────────────────────────────────────┐
│ NOTIFICATIONS              [5]       │ ← Header + Badge
├──────────────────────────────────────┤
│ 🛒 A new order has been placed! [New]│ ← Notification (icon tròn màu cyan)
│    2 hours ago                       │ ← Time
├──────────────────────────────────────┤
│ ⭐ Completed the task                │ ← Notification (icon tròn màu red)
│    3 days ago                        │
├──────────────────────────────────────┤
│ ⚙️ Settings updated                  │ ← Notification (icon tròn màu teal)
│    4 days ago                        │
├──────────────────────────────────────┤
│                                      │
│    [ Xem Tất Cả Thông Báo ]         │ ← Button chuyển đến trang full
│                                      │
└──────────────────────────────────────┘
```

---

## 🎯 **Các Thay Đổi Chính**

### **1. HTML Structure (`header.blade.php`)**

#### **Header Icon:**
```html
<li>
    <a class="waves-effect waves-block waves-light notification-button" 
       href="javascript:void(0);"
       data-target="notifications-dropdown">
        <i class="material-icons">notifications_none
            <small class="notification-badge orange accent-3" id="notification-count">0</small>
        </i>
    </a>
</li>
```

#### **Dropdown:**
```html
<ul class="dropdown-content" id="notifications-dropdown">
    <!-- Header -->
    <li>
        <h6>NOTIFICATIONS
            <span class="new badge orange accent-3" id="dropdown-badge">0</span>
        </h6>
    </li>
    <li class="divider"></li>
    
    <!-- Loading State -->
    <li id="notifications-loading">
        <div class="preloader-wrapper small active">...</div>
    </li>
    
    <!-- Empty State -->
    <li id="notifications-empty" class="display-none">
        <i class="material-icons grey-text">notifications_none</i>
        <p class="grey-text">No notifications yet</p>
    </li>
    
    <!-- Notifications List -->
    <div id="notifications-list">
        <!-- JS renders here -->
    </div>
    
    <!-- View All Button -->
    <li class="divider"></li>
    <li style="text-align: center; padding: 10px;">
        <a href="{{ route('users.notifications') }}" 
           class="waves-effect waves-light btn-small blue">
            Xem Tất Cả Thông Báo
        </a>
    </li>
</ul>
```

---

### **2. JavaScript (`notifications.js`)**

#### **A. createDropdownNotificationHTML():**
```javascript
createDropdownNotificationHTML(notification) {
    const isUnread = !notification.is_read;
    const iconData = this.getNotificationIconMaterial(notification.type);
    const timeAgo = this.formatTimeAgo(notification.created_at);
    const message = notification.data?.message || notification.message || 'New notification';
    const colorClass = this.getColorClass(notification.type);
    
    return `
        <li data-notification-id="${notification.id}">
            <a class="black-text" href="#!" style="display: block; padding: 12px 20px;">
                <span class="material-icons icon-bg-circle ${colorClass} small">
                    ${iconData.icon}
                </span>
                ${message}
                ${isUnread ? '<span class="new badge orange accent-3">New</span>' : ''}
            </a>
            <time class="media-meta grey-text darken-2" datetime="${notification.created_at}" 
                  style="display: block; padding: 0 20px 12px 20px; font-size: 12px;">
                ${timeAgo}
            </time>
        </li>
    `;
}
```

#### **B. getColorClass() - Màu Sắc Theo Loại:**
```javascript
getColorClass(type) {
    const colors = {
        'like': 'red',           // ❤️ Đỏ
        'comment': 'cyan',       // 💬 Xanh dương
        'follow': 'green',       // 👤 Xanh lá
        'mention': 'amber',      // @ Cam
        'message': 'purple',     // 📧 Tím
        'share': 'deep-orange',  // 🔗 Cam đậm
    };
    return colors[type] || 'teal';
}
```

#### **C. updateBadge() - Cập Nhật 2 Badges:**
```javascript
updateBadge(count) {
    const displayCount = count > 99 ? '99+' : count;
    
    // Update header badge
    if (this.notificationBadge) {
        if (count > 0) {
            this.notificationBadge.textContent = displayCount;
            this.notificationBadge.style.display = 'inline-block';
        } else {
            this.notificationBadge.style.display = 'none';
        }
    }
    
    // Update dropdown badge
    if (this.dropdownBadge) {
        if (count > 0) {
            this.dropdownBadge.textContent = displayCount;
            this.dropdownBadge.style.display = 'inline-block';
        } else {
            this.dropdownBadge.style.display = 'none';
        }
    }
}
```

#### **D. setupEventHandlers() - Xử Lý Click:**
```javascript
setupEventHandlers() {
    if (this.notificationsList) {
        this.notificationsList.addEventListener('click', (e) => {
            const notificationItem = e.target.closest('li[data-notification-id]');
            if (notificationItem) {
                const notificationId = notificationItem.dataset.notificationId;
                
                // Check if has "New" badge (unread)
                const newBadge = notificationItem.querySelector('.new.badge');
                const isUnread = newBadge !== null;
                
                if (isUnread && notificationId) {
                    this.markAsReadFromDropdown(notificationId);
                    // Remove "New" badge
                    if (newBadge) {
                        newBadge.remove();
                    }
                }
                
                // Navigate to notification URL if available
                const notificationUrl = notificationItem.dataset.url;
                if (notificationUrl && notificationUrl !== '#!') {
                    window.location.href = notificationUrl;
                }
            }
        });
    }
}
```

---

### **3. CSS (`notifications.css`)**

#### **A. Icon Tròn với Background Màu:**
```css
/* Icon with circular background */
.icon-bg-circle {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    width: 40px !important;
    height: 40px !important;
    border-radius: 50% !important;
    margin-right: 12px !important;
    vertical-align: middle !important;
}

.icon-bg-circle.small {
    width: 36px !important;
    height: 36px !important;
    font-size: 20px !important;
}
```

#### **B. Màu Sắc Material Design:**
```css
.icon-bg-circle.cyan { 
    background-color: #e0f7fa !important; 
    color: #00bcd4 !important; 
}
.icon-bg-circle.red { 
    background-color: #ffebee !important; 
    color: #f44336 !important; 
}
.icon-bg-circle.teal { 
    background-color: #e0f2f1 !important; 
    color: #009688 !important; 
}
.icon-bg-circle.deep-orange { 
    background-color: #fbe9e7 !important; 
    color: #ff5722 !important; 
}
.icon-bg-circle.amber { 
    background-color: #fff8e1 !important; 
    color: #ffc107 !important; 
}
.icon-bg-circle.green { 
    background-color: #e8f5e9 !important; 
    color: #4CAF50 !important; 
}
.icon-bg-circle.purple { 
    background-color: #f3e5f5 !important; 
    color: #9C27B0 !important; 
}
```

#### **C. Dropdown Styling:**
```css
#notifications-dropdown {
    padding: 0 !important;
}

#notifications-dropdown li {
    cursor: pointer;
    transition: background 0.2s ease;
}

#notifications-dropdown li:hover {
    background: #f5f5f5 !important;
}

#notifications-dropdown h6 {
    padding: 15px 20px;
    margin: 0;
    font-weight: 600;
    font-size: 14px;
    letter-spacing: 0.5px;
}

/* Media meta (time) styling */
.media-meta {
    font-size: 12px;
    display: block;
}

/* Badge in dropdown header */
#dropdown-badge {
    float: right;
    margin-left: 10px;
}
```

---

## 🎭 **Mapping Notification Type → Icon & Color**

| Type       | Icon                | Color       | Background       |
|------------|---------------------|-------------|------------------|
| `like`     | `favorite` ❤️        | Red         | Light Red        |
| `comment`  | `comment` 💬         | Cyan        | Light Cyan       |
| `follow`   | `person_add` 👤      | Green       | Light Green      |
| `mention`  | `alternate_email` @  | Amber       | Light Amber      |
| `message`  | `mail` 📧            | Purple      | Light Purple     |
| `share`    | `share` 🔗           | Deep Orange | Light Deep Orange|
| Default    | `notifications` 🔔   | Teal        | Light Teal       |

---

## 🔄 **Flow Hoạt Động**

### **1. User Click Icon Chuông:**
```
Click icon → Materialize Dropdown.open
           ↓
      onOpenStart callback
           ↓
   loadDropdownNotifications()
           ↓
   GET /notifications?per_page=5
           ↓
   Render 5 notifications mới nhất
           ↓
   Update badges (header + dropdown)
```

### **2. User Click Notification:**
```
Click notification item
         ↓
  Check có "New" badge?
         ↓ (Yes)
  markAsReadFromDropdown(id)
         ↓
  POST /notifications/{id}/mark-as-read
         ↓
  Remove "New" badge
         ↓
  Update badge count (-1)
         ↓
  Navigate to URL (if available)
```

### **3. Real-time Update (Pusher):**
```
New notification event
         ↓
  handleNewNotification()
         ↓
  Badge +1
         ↓
  Show Materialize Toast
         ↓
  If dropdown is open → prepend notification
```

---

## 📝 **API Endpoints**

| Endpoint                                  | Method | Description                     |
|-------------------------------------------|--------|---------------------------------|
| `/notifications?per_page=5`               | GET    | Lấy 5 notifications mới nhất    |
| `/notifications/{id}/mark-as-read`        | POST   | Đánh dấu notification đã đọc    |
| `/notifications/mark-all-as-read`         | POST   | Đánh dấu tất cả đã đọc          |
| `/notifications/unread-count`             | GET    | Lấy số lượng chưa đọc           |
| `/users/notifications`                    | GET    | Trang notifications đầy đủ      |

---

## 🧪 **Test Checklist**

- [ ] **Badge hiển thị đúng số notifications chưa đọc**
- [ ] **Click icon chuông → Hiện dropdown**
- [ ] **Dropdown load 5 notifications mới nhất**
- [ ] **Notifications chưa đọc có badge "New" màu cam**
- [ ] **Icon tròn với màu background theo loại**
- [ ] **Time hiển thị dạng "2 hours ago"**
- [ ] **Click notification → Đánh dấu đã đọc → Remove "New" badge**
- [ ] **Badge giảm số khi đánh dấu đã đọc**
- [ ] **Nút "Xem tất cả" → Chuyển đến `/users/notifications`**
- [ ] **Hover notification → Background màu xám nhạt**
- [ ] **Real-time: Notification mới → Badge +1 + Toast hiện**
- [ ] **Dropdown badge đồng bộ với header badge**

---

## 🚀 **Cách Sử Dụng**

### **1. Refresh Trang:**
```bash
Ctrl + F5 (hoặc Cmd + Shift + R trên Mac)
```

### **2. Xem Notifications:**
- Click vào icon chuông 🔔
- Dropdown hiện ra với 5 notifications mới nhất
- Click vào notification để đánh dấu đã đọc

### **3. Xem Tất Cả:**
- Click nút "Xem Tất Cả Thông Báo" ở cuối dropdown
- Chuyển sang trang `/users/notifications` với danh sách đầy đủ

### **4. Test Real-time:**
- Để user khác like/comment bài của bạn
- Badge sẽ tăng số real-time
- Toast notification sẽ hiện góc phải màn hình

---

## 📂 **Files Đã Thay Đổi**

1. ✅ `resources/views/templates/pages/partials/header.blade.php`
   - Cập nhật dropdown structure với header + badge
   - Thêm "View All" button

2. ✅ `public/js/notifications.js`
   - `createDropdownNotificationHTML()` - Render theo bố cục mới
   - `getColorClass()` - Map type → Materialize color class
   - `updateBadge()` - Cập nhật cả 2 badges
   - `setupEventHandlers()` - Xử lý click với "New" badge

3. ✅ `public/template/body/css/custom/notifications.css`
   - `.icon-bg-circle` - Icon tròn với background màu
   - Materialize color classes (cyan, red, teal, etc.)
   - Dropdown header styling
   - Media meta (time) styling

4. ✅ `lang/en/body.php` & `lang/vi/body.php`
   - Translation đã có sẵn từ trước

---

## 🎉 **Kết Quả**

✅ Dropdown notifications với Materialize style native  
✅ Icon tròn với background màu theo loại  
✅ Badge "New" màu cam cho notifications chưa đọc  
✅ Time hiển thị dạng "2 hours ago"  
✅ Click notification → Đánh dấu đã đọc  
✅ Nút "Xem tất cả" chuyển đến trang full  
✅ Real-time update qua Pusher  
✅ 2 badges đồng bộ (header + dropdown)  
✅ Hover effect mượt mà  
✅ Responsive design  

---

**Bây giờ hãy refresh trang và test thử nhé!** 🚀

Nếu có vấn đề gì, hãy cho tôi biết! 😊


