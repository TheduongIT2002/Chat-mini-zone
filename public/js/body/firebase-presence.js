/**
 * Firebase User Presence System
 * Track online/offline status of users
 */

class UserPresence {
    constructor() {
        this.onlineUsers = new Set();
        this.statusListeners = new Map();
    }

    /**
     * Initialize presence system
     */
    async initialize() {
        
        // Wait for Firebase to be ready
        await this.waitForFirebase();

        // Set current user as online
        await window.firebaseManager.setUserOnline(currentUserId, true);

 
    }

    /**
     * Wait for Firebase to be initialized
     */
    waitForFirebase() {
        return new Promise((resolve) => {
            const checkFirebase = setInterval(() => {
                if (window.firebaseManager && window.firebaseManager.currentUser) {
                    clearInterval(checkFirebase);
                    resolve();
                }
            }, 100);
        });
    }

    /**
     * Watch user online status
     */
    watchUser(userId, callback) {
        // Hàm helper để tính toán và cập nhật status
        var updateStatus = (status) => {
            // Chuyển đổi last_seen từ timestamp (milliseconds) sang ISO string
            var lastActiveAt = null;
            if (status && status.last_seen) {
                lastActiveAt = new Date(status.last_seen).toISOString();
            }
            
            // Tính toán isOnline: phải online VÀ hoạt động trong vòng 5 phút
            var isOnline = false;
            if (status && status.online && status.last_seen) {
                var now = Date.now();
                var lastSeen = status.last_seen;
                var diffMinutes = (now - lastSeen) / 60000; // Chuyển sang phút
                isOnline = diffMinutes < 5; // Online nếu hoạt động trong vòng 5 phút
            }
            
            // Gọi updateUserStatus với lastActiveAt để tính toán chính xác isOnline
            if (typeof window.updateUserStatus === 'function') {
                window.updateUserStatus(userId, isOnline, lastActiveAt);
            }
            
            // Cập nhật internal state
            if (isOnline) {
                this.onlineUsers.add(userId);
            } else {
                this.onlineUsers.delete(userId);
            }
            
            // Cập nhật UI
            this.updateUserUI(userId, isOnline);
            
            if (typeof callback === 'function') {
                callback(status);
            }
        };
        
        // Lắng nghe real-time updates từ Firebase
        window.firebaseManager.listenForUserStatus(userId, updateStatus);
        
        // Thêm interval để kiểm tra định kỳ (phòng trường hợp Firebase không cập nhật kịp)
        // Interval này sẽ kiểm tra last_seen và tự động ẩn icon xanh nếu quá 5 phút
        var checkInterval = setInterval(function() {
            // Kiểm tra lại status hiện tại từ Firebase
            if (window.firebaseManager && typeof window.firebaseManager.getUserStatus === 'function') {
                window.firebaseManager.getUserStatus(userId).then(function(status) {
                    updateStatus(status);
                }).catch(function(error) {
                    console.error('Error checking user status:', error);
                });
            } else if (userLastActiveTimes[userId]) {
                // Fallback: Kiểm tra lastActiveAt đã lưu
                var lastActiveAt = userLastActiveTimes[userId];
                var lastActive = new Date(lastActiveAt);
                var now = new Date();
                var diffMs = now - lastActive;
                var diffMinutes = Math.floor(diffMs / 60000);
                
                // Nếu quá 5 phút, tự động ẩn icon xanh
                if (diffMinutes >= 5) {
                    updateStatus({ online: false, last_seen: lastActive.getTime() });
                }
            }
        }, 10000); // Kiểm tra mỗi 10 giây
        
        // Lưu interval để có thể clear sau
        this.statusListeners.set(userId, {
            listener: true,
            interval: checkInterval
        });
    }

    /**
     * Check if user is online
     */
    isUserOnline(userId) {
        return this.onlineUsers.has(userId.toString());
    }

    /**
     * Update UI to show online/offline status
     */
    updateUserUI(userId, isOnline) {
        // Update avatar status icon xanh trong chat list
        var avatarStatusElement = $('#avatar-status-' + userId);
        if (avatarStatusElement.length) {
            if (isOnline) {
                avatarStatusElement.addClass('avatar-online');
            } else {
                avatarStatusElement.removeClass('avatar-online');
            }
        }
        
        // Update status text
        var statusElement = $('#user-status-' + userId);
        if (statusElement.length) {
            statusElement.text(isOnline ? 'Đang hoạt động' : 'không hoạt động');
        }
    }

    /**
     * Stop watching a specific user
     */
    stopWatching(userId) {
        var listenerData = this.statusListeners.get(userId);
        if (listenerData) {
            // Clear interval nếu có
            if (listenerData.interval) {
                clearInterval(listenerData.interval);
            }
            // Stop Firebase listener
            if (window.firebaseManager) {
                window.firebaseManager.stopListening(`presence_${userId}`);
            }
            this.statusListeners.delete(userId);
        }
    }

    /**
     * Stop watching all users
     */
    stopAll() {
        this.statusListeners.forEach((listenerData, userId) => {
            // Clear interval nếu có
            if (listenerData.interval) {
                clearInterval(listenerData.interval);
            }
            // Stop Firebase listener
            if (window.firebaseManager) {
                window.firebaseManager.stopListening(`presence_${userId}`);
            }
        });
        this.statusListeners.clear();
        this.onlineUsers.clear();
    }
}

// Create singleton instance
const userPresence = new UserPresence();

// Initialize when DOM is ready
$(document).ready(function() {
    // Wait a bit for Firebase to initialize first
    setTimeout(() => {
        userPresence.initialize();
    }, 1000);
});

// Export for use in other modules
window.userPresence = userPresence;



