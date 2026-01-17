/**
 * Notification System
 * Handles real-time notifications via Pusher
 */

import axios from 'axios';

class NotificationManager {
    constructor() {
        this.userId = this.getCurrentUserId();
        this.notificationBadge = null;
        this.notificationDropdown = null;
        this.unreadCount = 0;
        
        this.init();
    }

    init() {
        if (!this.userId) {
            console.log('User not authenticated, skipping notification initialization');
            return;
        }

        this.notificationBadge = document.getElementById('notification-count');
        this.dropdownBadge = document.getElementById('dropdown-badge');
        this.notificationDropdown = document.getElementById('notifications-dropdown');
        this.notificationsList = document.getElementById('notifications-list');
        this.notificationsLoading = document.getElementById('notifications-loading');
        this.notificationsEmpty = document.getElementById('notifications-empty');
        
        // Load initial unread count
        this.loadUnreadCount();
        
        // Initialize Materialize dropdown
        this.initDropdown();
        
        // Subscribe to notification channel
        this.subscribeToNotifications();
        
        // Setup click handlers
        this.setupEventHandlers();
    }
    
    initDropdown() {
        // Initialize Materialize dropdown for notifications
        const dropdownElems = document.querySelectorAll('.notification-button');
        M.Dropdown.init(dropdownElems, {
            alignment: 'right',
            constrainWidth: false,
            coverTrigger: false,
            onOpenStart: () => {
                console.log('Dropdown opened, loading notifications...');
                this.loadDropdownNotifications();
            }
        });
    }

    getCurrentUserId() {
        // Try to get user ID from meta tag or data attribute
        const metaTag = document.querySelector('meta[name="user-id"]');
        if (metaTag) {
            return metaTag.content;
        }
        
        // Alternative: from a data attribute on body
        const userIdAttr = document.body.getAttribute('data-user-id');
        if (userIdAttr) {
            return userIdAttr;
        }
        
        return null;
    }

    subscribeToNotifications() {
        if (typeof Echo === 'undefined') {
            console.error('Laravel Echo is not defined. Make sure it is properly initialized.');
            return;
        }

       
        Echo.private(`notifications.${this.userId}`)
            .listen('.notification.new', (data) => {
                console.log('New notification received:', data);
                this.handleNewNotification(data);
            })
            .error((error) => {
                console.error('Error subscribing to notification channel:', error);
            });
    }

    handleNewNotification(data) {
        // Increment unread count
        this.unreadCount++;
        this.updateBadge(this.unreadCount);
        
        // Show browser notification if permitted
        this.showBrowserNotification(data);
        
        // Show toast notification using Materialize
        this.showMaterializeToast(data);
        
        // Add to dropdown if it's open
        if (this.notificationsList) {
            const notificationHTML = this.createDropdownNotificationHTML(data.notification);
            this.notificationsList.insertAdjacentHTML('afterbegin', notificationHTML);
            
            // Hide empty state if visible
            if (this.notificationsEmpty && this.notificationsEmpty.style.display !== 'none') {
                this.notificationsEmpty.style.display = 'none';
            }
        }
        
        // Play notification sound
        this.playNotificationSound();
    }
    
    showMaterializeToast(data) {
        const message = data.notification?.data?.message || data.message || 'New notification';
        M.toast({
            html: `<i class="material-icons left">notifications</i> ${message}`,
            classes: 'blue rounded',
            displayLength: 4000
        });
    }

    async loadUnreadCount() {
        try {
            const response = await axios.get('/notifications/unread-count');
            this.unreadCount = response.data.count;
            this.updateBadge(this.unreadCount);
        } catch (error) {
            console.error('Error loading unread count:', error);
        }
    }

    async loadNotifications() {
        try {
            const response = await axios.get('/notifications');
            this.renderNotifications(response.data.data);
        } catch (error) {
            console.error('Error loading notifications:', error);
        }
    }
    
    async loadDropdownNotifications() {
        if (!this.notificationsList) return;
        
        // Show loading
        if (this.notificationsLoading) {
            this.notificationsLoading.style.display = 'block';
        }
        if (this.notificationsEmpty) {
            this.notificationsEmpty.style.display = 'none';
        }
        this.notificationsList.innerHTML = '';
        
        try {
            const response = await axios.get('/notifications', {
                params: { per_page: 5 } // Only load 5 latest notifications
            });
            
            console.log('API Response:', response.data);
            
           
            const notifications = response.data.data?.data || response.data.data || response.data || [];
            
            // Hide loading state
            if (this.notificationsLoading) {
                this.notificationsLoading.style.display = 'none';
            }
            
            if (notifications.length === 0) {
                if (this.notificationsEmpty) {
                    this.notificationsEmpty.style.display = 'block';
                }
                return;
            }
            
            // Hide empty state if there are notifications
            if (this.notificationsEmpty) {
                this.notificationsEmpty.style.display = 'none';
            }
            
            // Render notifications
            notifications.forEach(notification => {
                console.log('Rendering notification:', notification);
                const notificationHTML = this.createDropdownNotificationHTML(notification);
                this.notificationsList.insertAdjacentHTML('beforeend', notificationHTML);
            });
            
        } catch (error) {
            console.error('Error loading dropdown notifications:', error);
            if (this.notificationsLoading) {
                this.notificationsLoading.style.display = 'none';
            }
            if (this.notificationsEmpty) {
                this.notificationsEmpty.style.display = 'block';
            }
        }
    }
    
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
                <time class="media-meta grey-text darken-2" datetime="${notification.created_at}" style="display: block; padding: 0 20px 12px 20px; font-size: 12px;">
                    ${timeAgo}
                </time>
            </li>
        `;
    }
    
    getColorClass(type) {
        const colors = {
            'like': 'red',
            'comment': 'cyan',
            'follow': 'green',
            'mention': 'amber',
            'message': 'purple',
            'share': 'deep-orange',
        };
        return colors[type] || 'teal';
    }
    
    getNotificationIconMaterial(type) {
        const icons = {
            'like': { icon: 'favorite', color: '#f44336' },
            'comment': { icon: 'comment', color: '#2196F3' },
            'follow': { icon: 'person_add', color: '#4CAF50' },
            'mention': { icon: 'alternate_email', color: '#FF9800' },
            'message': { icon: 'mail', color: '#9C27B0' },
            'share': { icon: 'share', color: '#FF5722' },
        };
        return icons[type] || { icon: 'notifications', color: '#757575' };
    }
    
    formatTimeAgo(dateString) {
        const date = new Date(dateString);
        const now = new Date();
        const seconds = Math.floor((now - date) / 1000);
        
        if (seconds < 60) return 'Vừa xong';
        if (seconds < 3600) return Math.floor(seconds / 60) + ' phút trước';
        if (seconds < 86400) return Math.floor(seconds / 3600) + ' giờ trước';
        return Math.floor(seconds / 86400) + ' ngày trước';
    }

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

    renderNotifications(notificationsData) {
        if (!this.notificationDropdown) return;

        const notifications = notificationsData.data || notificationsData;
        
        if (notifications.length === 0) {
            this.notificationDropdown.innerHTML = `
                <div class="notification-item text-center p-3">
                    <p class="text-muted mb-0">Không có thông báo nào</p>
                </div>
            `;
            return;
        }

        let html = '';
        notifications.forEach(notification => {
            html += this.createNotificationHTML(notification);
        });

        this.notificationDropdown.innerHTML = html;
    }

    createNotificationHTML(notification) {
        const isUnread = !notification.is_read;
        const unreadClass = isUnread ? 'notification-unread' : '';
        const iconClass = this.getNotificationIcon(notification.type);
        const colorClass = this.getNotificationColor(notification.type);
        
        return `
            <div class="notification-item ${unreadClass}" data-notification-id="${notification.id}">
                <div class="d-flex">
                    <div class="notification-icon ${colorClass} me-3">
                        <i class="fa ${iconClass}"></i>
                    </div>
                    <div class="flex-grow-1">
                        <p class="mb-1">${notification.message}</p>
                        <small class="text-muted">${notification.time_ago || notification.created_at}</small>
                    </div>
                    ${isUnread ? '<div class="notification-dot"></div>' : ''}
                </div>
                <div class="notification-actions">
                    <button class="btn btn-sm btn-link mark-read-btn" data-id="${notification.id}">
                        <i class="fa fa-check"></i>
                    </button>
                    <button class="btn btn-sm btn-link delete-btn" data-id="${notification.id}">
                        <i class="fa fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
    }

    prependNotificationToDropdown(notification) {
        if (!this.notificationDropdown) return;
        
        const notificationHTML = this.createNotificationHTML(notification);
        this.notificationDropdown.insertAdjacentHTML('afterbegin', notificationHTML);
    }

    getNotificationIcon(type) {
        const icons = {
            'message': 'fa-envelope',
            'comment': 'fa-comment',
            'like': 'fa-heart',
            'follow': 'fa-user-plus',
            'share': 'fa-share',
        };
        return icons[type] || 'fa-bell';
    }

    getNotificationColor(type) {
        const colors = {
            'message': 'text-primary',
            'comment': 'text-info',
            'like': 'text-danger',
            'follow': 'text-success',
            'share': 'text-warning',
        };
        return colors[type] || 'text-secondary';
    }

    async markAsRead(notificationId) {
        try {
            await axios.post(`/notifications/${notificationId}/mark-as-read`);
            this.unreadCount = Math.max(0, this.unreadCount - 1);
            this.updateBadge(this.unreadCount);
            
            // Update UI
            const notificationElement = document.querySelector(`[data-notification-id="${notificationId}"]`);
            if (notificationElement) {
                notificationElement.classList.remove('notification-unread');
                const dot = notificationElement.querySelector('.notification-dot');
                if (dot) dot.remove();
            }
        } catch (error) {
            console.error('Error marking notification as read:', error);
        }
    }

    async markAllAsRead() {
        try {
            await axios.post('/notifications/mark-all-as-read');
            this.unreadCount = 0;
            this.updateBadge(0);
            
            // Update UI
            document.querySelectorAll('.notification-unread').forEach(el => {
                el.classList.remove('notification-unread');
                const dot = el.querySelector('.notification-dot');
                if (dot) dot.remove();
            });
        } catch (error) {
            console.error('Error marking all notifications as read:', error);
        }
    }

    async deleteNotification(notificationId) {
        try {
            await axios.delete(`/notifications/${notificationId}`);
            
            // Remove from UI
            const notificationElement = document.querySelector(`[data-notification-id="${notificationId}"]`);
            if (notificationElement) {
                notificationElement.remove();
            }
            
            // Reload notifications if empty
            const remainingNotifications = document.querySelectorAll('.notification-item').length;
            if (remainingNotifications === 0) {
                this.loadNotifications();
            }
        } catch (error) {
            console.error('Error deleting notification:', error);
        }
    }

    setupEventHandlers() {
        // Click on notification in dropdown - mark as read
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
    
    async markAsReadFromDropdown(notificationId) {
        try {
            await axios.post(`/notifications/${notificationId}/mark-as-read`);
            this.unreadCount = Math.max(0, this.unreadCount - 1);
            this.updateBadge(this.unreadCount);
            
            // Update UI in dropdown
            const notificationElement = document.querySelector(`[data-notification-id="${notificationId}"]`);
            if (notificationElement) {
                notificationElement.classList.remove('unread-notification');
                notificationElement.style.background = '';
                const dot = notificationElement.querySelector('span[style*="border-radius: 50%"]');
                if (dot) dot.remove();
            }
        } catch (error) {
            console.error('Error marking notification as read:', error);
        }
    }

    toggleNotificationDropdown() {
        const dropdownWrapper = document.getElementById('notification-dropdown-wrapper');
        if (dropdownWrapper) {
            dropdownWrapper.classList.toggle('d-none');
            
            // Reload notifications when opening
            if (!dropdownWrapper.classList.contains('d-none')) {
                this.loadNotifications();
            }
        }
    }

    showBrowserNotification(data) {
        if (!("Notification" in window)) {
            return;
        }

        if (Notification.permission === "granted") {
            new Notification(data.message, {
                icon: data.sender?.avatar || '/uploads/image/avatar_default.png',
                body: 'Click để xem chi tiết',
                tag: `notification-${data.id}`
            });
        } else if (Notification.permission !== "denied") {
            Notification.requestPermission().then(permission => {
                if (permission === "granted") {
                    this.showBrowserNotification(data);
                }
            });
        }
    }

    showToastNotification(data) {
        // Create toast element
        const toast = document.createElement('div');
        toast.className = 'notification-toast';
        toast.innerHTML = `
            <div class="d-flex align-items-center">
                <div class="notification-icon ${data.color} me-3">
                    <i class="fa ${data.icon}"></i>
                </div>
                <div class="flex-grow-1">
                    <strong>${data.message}</strong>
                </div>
                <button type="button" class="btn-close ms-2" aria-label="Close"></button>
            </div>
        `;

        // Add to document
        let toastContainer = document.getElementById('toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toast-container';
            toastContainer.className = 'toast-container';
            document.body.appendChild(toastContainer);
        }

        toastContainer.appendChild(toast);

        // Show toast
        setTimeout(() => toast.classList.add('show'), 10);

        // Close button handler
        const closeBtn = toast.querySelector('.btn-close');
        closeBtn.addEventListener('click', () => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        });

        // Auto remove after 5 seconds
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 5000);
    }

    playNotificationSound() {
        // Optional: Play notification sound
        try {
            const audio = new Audio('/sounds/notification.mp3');
            audio.volume = 0.3;
            audio.play().catch(e => console.log('Could not play notification sound:', e));
        } catch (e) {
            console.log('Notification sound not available');
        }
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.notificationManager = new NotificationManager();
});

// Request notification permission on page load
if ("Notification" in window && Notification.permission === "default") {
    Notification.requestPermission();
}

