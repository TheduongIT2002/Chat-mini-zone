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
        console.log('🔥 Initializing User Presence System...');

        // Wait for Firebase to be ready
        await this.waitForFirebase();

        // Set current user as online
        await window.firebaseManager.setUserOnline(currentUserId, true);

        console.log('✅ User Presence System initialized');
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
        window.firebaseManager.listenForUserStatus(userId, (status) => {
            if (status.online) {
                this.onlineUsers.add(userId);
                this.updateUserUI(userId, true);
            } else {
                this.onlineUsers.delete(userId);
                this.updateUserUI(userId, false);
            }

            if (typeof callback === 'function') {
                callback(status);
            }
        });

        this.statusListeners.set(userId, true);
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
        // Update all elements with data-user-id attribute
        const elements = document.querySelectorAll(`[data-user-id="${userId}"]`);
        
        elements.forEach(element => {
            const statusBadge = element.querySelector('.user-status-badge');
            
            if (statusBadge) {
                if (isOnline) {
                    statusBadge.classList.remove('bg-secondary');
                    statusBadge.classList.add('bg-success');
                    statusBadge.setAttribute('title', 'Online');
                } else {
                    statusBadge.classList.remove('bg-success');
                    statusBadge.classList.add('bg-secondary');
                    statusBadge.setAttribute('title', 'Offline');
                }
            }
        });

        // Update chat list items
        const chatListItem = document.querySelector(`.chat-list-item[data-user-id="${userId}"]`);
        if (chatListItem) {
            const avatar = chatListItem.querySelector('.avatar-wrapper');
            if (avatar) {
                let onlineBadge = avatar.querySelector('.online-badge');
                
                if (isOnline) {
                    if (!onlineBadge) {
                        onlineBadge = document.createElement('span');
                        onlineBadge.className = 'online-badge';
                        avatar.appendChild(onlineBadge);
                    }
                } else {
                    if (onlineBadge) {
                        onlineBadge.remove();
                    }
                }
            }
        }
    }

    /**
     * Stop watching all users
     */
    stopAll() {
        this.statusListeners.forEach((value, userId) => {
            window.firebaseManager.stopListening(`presence_${userId}`);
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

console.log('🔥 Firebase Presence module loaded');

