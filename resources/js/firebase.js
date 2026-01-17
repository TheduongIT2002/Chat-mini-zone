/**
 * Firebase Realtime Database Integration
 * Thay thế Pusher/Echo cho WebRTC Call System
 */

import axios from 'axios';
import { initializeApp } from 'firebase/app';
import { getAuth, signInWithCustomToken, onAuthStateChanged } from 'firebase/auth';
import { getDatabase, ref, onValue, get, set, update, remove, push, onDisconnect, onChildAdded, query, limitToLast } from 'firebase/database';

class FirebaseManager {
    constructor() {
        this.app = null;
        this.auth = null;
        this.database = null;
        this.currentUser = null;
        this.listeners = new Map();
        this.presenceInterval = null; // Interval để cập nhật last_seen định kỳ
    }

    /**
     * Initialize Firebase with config from backend
     */
    async initialize() {
        try {
            console.log('🔥 Initializing Firebase...');

            // Get Firebase config from backend
            const configResponse = await axios.get('/firebase/config');
            const firebaseConfig = configResponse.data.config;

            if (!firebaseConfig || !firebaseConfig.databaseURL) {
                throw new Error('Firebase config không hợp lệ hoặc thiếu databaseURL. Kiểm tra FIREBASE_DATABASE_URL trong .env');
            }

            console.log('📋 Firebase config:', {
                projectId: firebaseConfig.projectId,
                databaseURL: firebaseConfig.databaseURL
            });

            // Initialize Firebase
            this.app = initializeApp(firebaseConfig);
            this.auth = getAuth(this.app);
            this.database = getDatabase(this.app);

            console.log('✅ Firebase initialized successfully');

            // Authenticate with custom token
            await this.authenticateUser();

            return true;
        } catch (error) {
            console.error('❌ Firebase initialization error:', error);
            console.error('💡 Kiểm tra:');
            console.error('   1. FIREBASE_DATABASE_URL trong .env có đúng không?');
            console.error('   2. Firebase Database đã được tạo trong Firebase Console chưa?');
            console.error('   3. Firebase credentials file có đúng không?');
            return false;
        }
    }

    /**
     * Authenticate user with custom token from Laravel
     */
    async authenticateUser() {
        try {
            console.log('🔑 Authenticating with Firebase...');

            // Get custom token from Laravel
            const tokenResponse = await axios.get('/firebase/token');
            const customToken = tokenResponse.data.token;

            if (!customToken) {
                throw new Error('No custom token received');
            }

            // Sign in with custom token
            const userCredential = await signInWithCustomToken(this.auth, customToken);
            this.currentUser = userCredential.user;

            console.log('✅ Firebase authentication successful', {
                uid: this.currentUser.uid
            });

            // Setup presence
            this.setupPresence();

            return true;
        } catch (error) {
            console.error('❌ Firebase authentication error:', error);
            return false;
        }
    }

    /**
     * Listen for incoming calls
     */
    listenForIncomingCalls(userId, callback) {
        try {
            const callsRef = ref(this.database, 'calls');

            const unsubscribe = onValue(callsRef, (snapshot) => {
                if (!snapshot.exists()) return;

                const calls = snapshot.val();
                
                // Filter calls where current user is receiver
                Object.keys(calls).forEach(callId => {
                    const call = calls[callId];
                    
                    if (call.receiver_id == userId && call.status === 'ringing') {
                        console.log('🔔 Incoming call detected:', call);
                        callback(call);
                    }
                });
            });

            this.listeners.set(`calls_${userId}`, unsubscribe);

            console.log('🔥 Listening for incoming calls for user:', userId);
        } catch (error) {
            console.error('Firebase listen error:', error);
        }
    }

    /**
     * Listen for call status changes
     */
    listenForCallStatus(callId, callback) {
        try {
            const callRef = ref(this.database, `calls/${callId}`);

            const unsubscribe = onValue(callRef, (snapshot) => {
                if (!snapshot.exists()) {
                    callback({ status: 'deleted' });
                    return;
                }

                const call = snapshot.val();
                console.log('🔥 Call status updated:', call);
                callback(call);
            });

            this.listeners.set(`call_status_${callId}`, unsubscribe);
        } catch (error) {
            console.error('Firebase listen error:', error);
        }
    }

    /**
     * Listen for WebRTC signals (offer/answer/ICE candidates)
     */
    listenForSignals(callId, callback) {
        try {
            const signalsRef = ref(this.database, `signals/${callId}`);

            const unsubscribe = onValue(signalsRef, (snapshot) => {
                if (!snapshot.exists()) return;

                const signals = snapshot.val();
                
                // Get the latest signal
                const signalKeys = Object.keys(signals);
                const latestSignalKey = signalKeys[signalKeys.length - 1];
                const latestSignal = signals[latestSignalKey];

                // Only process signals from other users
                if (latestSignal.sender_id != this.currentUser.uid) {
                    console.log('🔥 Signal received:', latestSignal);
                    callback(latestSignal);
                }
            });

            this.listeners.set(`signals_${callId}`, unsubscribe);

            console.log('🔥 Listening for signals for call:', callId);
        } catch (error) {
            console.error('Firebase listen error:', error);
        }
    }

    /**
     * Create call notification
     */
    async createCall(callId, callData) {
        try {
            const callRef = ref(this.database, `calls/${callId}`);
            
            await set(callRef, {
                call_id: callId,
                caller_id: callData.caller_id,
                receiver_id: callData.receiver_id,
                caller_name: callData.caller_name,
                caller_avatar: callData.caller_avatar,
                type: callData.type,
                status: 'ringing',
                created_at: Date.now(),
                updated_at: Date.now(),
            });

            console.log('🔥 Call created in Firebase:', callId);
            return true;
        } catch (error) {
            console.error('Firebase create call error:', error);
            return false;
        }
    }

    /**
     * Update call status
     */
    async updateCallStatus(callId, status) {
        try {
            const callRef = ref(this.database, `calls/${callId}`);
            
            await update(callRef, {
                status: status,
                updated_at: Date.now(),
            });

            console.log('🔥 Call status updated:', { callId, status });
            return true;
        } catch (error) {
            console.error('Firebase update status error:', error);
            return false;
        }
    }

    /**
     * Delete call
     */
    async deleteCall(callId) {
        try {
            const callRef = ref(this.database, `calls/${callId}`);
            await remove(callRef);

            console.log('🔥 Call deleted from Firebase:', callId);
            return true;
        } catch (error) {
            console.error('Firebase delete call error:', error);
            return false;
        }
    }

    /**
     * Send WebRTC signal
     */
    async sendSignal(callId, type, data) {
        try {
            const signalsRef = ref(this.database, `signals/${callId}`);
            
            await push(signalsRef, {
                sender_id: this.currentUser.uid,
                type: type,
                data: data,
                timestamp: Date.now(),
            });

            console.log('🔥 Signal sent:', { callId, type });
            return true;
        } catch (error) {
            console.error('Firebase send signal error:', error);
            return false;
        }
    }

    /**
     * Clear all signals for a call
     */
    async clearSignals(callId) {
        try {
            const signalsRef = ref(this.database, `signals/${callId}`);
            await remove(signalsRef);

            console.log('🔥 Signals cleared for call:', callId);
            return true;
        } catch (error) {
            console.error('Firebase clear signals error:', error);
            return false;
        }
    }

    /**
     * Setup user presence (online/offline)
     */
    setupPresence() {
        try {
            const userId = this.currentUser.uid;
            const presenceRef = ref(this.database, `presence/${userId}`);

            // Set user online
            set(presenceRef, {
                online: true,
                last_seen: Date.now(),
            });

            // Set user offline on disconnect
            onDisconnect(presenceRef).set({
                online: false,
                last_seen: Date.now(),
            });

            // Clear interval cũ nếu có
            if (this.presenceInterval) {
                clearInterval(this.presenceInterval);
            }

            // Cập nhật last_seen định kỳ mỗi 30 giây khi user đang online
            this.presenceInterval = setInterval(() => {
                try {
                    update(presenceRef, {
                        last_seen: Date.now(),
                    });
                } catch (error) {
                    console.error('Firebase update last_seen error:', error);
                }
            }, 30000); // 30 giây

            console.log('🔥 Presence setup complete for user:', userId);
        } catch (error) {
            console.error('Firebase presence error:', error);
        }
    }

    /**
     * Listen for user online status
     */
    listenForUserStatus(userId, callback) {
        try {
            const presenceRef = ref(this.database, `presence/${userId}`);

            const unsubscribe = onValue(presenceRef, (snapshot) => {
                if (!snapshot.exists()) {
                    callback({ online: false, last_seen: null });
                    return;
                }

                const status = snapshot.val();
                // Đảm bảo last_seen luôn có giá trị
                if (!status.last_seen && status.online) {
                    status.last_seen = Date.now();
                }
                callback(status);
            });

            this.listeners.set(`presence_${userId}`, unsubscribe);
        } catch (error) {
            console.error('Firebase listen presence error:', error);
        }
    }

    /**
     * Get current user status (one-time read)
     */
    async getUserStatus(userId) {
        try {
            const presenceRef = ref(this.database, `presence/${userId}`);
            const snapshot = await get(presenceRef);

            if (!snapshot.exists()) {
                return { online: false, last_seen: null };
            }

            const status = snapshot.val();
            // Đảm bảo last_seen luôn có giá trị
            if (!status.last_seen && status.online) {
                status.last_seen = Date.now();
            }
            return status;
        } catch (error) {
            console.error('Firebase get user status error:', error);
            return { online: false, last_seen: null };
        }
    }

    /**
     * Stop listening to a specific reference
     */
    stopListening(key) {
        if (this.listeners.has(key)) {
            const unsubscribe = this.listeners.get(key);
            if (typeof unsubscribe === 'function') {
                unsubscribe();
            }
            this.listeners.delete(key);
            console.log('🔥 Stopped listening:', key);
        }
    }

    /**
     * Stop all listeners
     */
    stopAllListeners() {
        this.listeners.forEach((unsubscribe, key) => {
            if (typeof unsubscribe === 'function') {
                unsubscribe();
            }
        });
        this.listeners.clear();
        console.log('🔥 All listeners stopped');
    }

    /**
     * Listen for chat messages (Realtime Database)
     * Path: chats/{chatId}/messages/{messageId}
     */
    listenForChatMessages(chatId, callback, options = {}) {
        try {
            const limit = options.limit || 50;
            const messagesRef = ref(this.database, `chats/${chatId}/messages`);
            const messagesQuery = query(messagesRef, limitToLast(limit));

            const unsubscribe = onChildAdded(messagesQuery, (snapshot) => {
                if (!snapshot.exists()) return;
                const message = snapshot.val();
                callback(message);
            });

            this.listeners.set(`chat_${chatId}`, unsubscribe);
            console.log('🔥 Listening for chat messages:', chatId);
        } catch (error) {
            console.error('Firebase listen chat error:', error);
        }
    }

    stopChatListener(chatId) {
        this.stopListening(`chat_${chatId}`);
    }
}

// Create singleton instance
const firebaseManager = new FirebaseManager();

// Export for use in other modules
window.firebaseManager = firebaseManager;

export default firebaseManager;

// Auto-initialize once on page load so other scripts (chat/presence/call) can rely on it.
if (typeof window !== 'undefined') {
    window.__firebaseManagerInitStarted = window.__firebaseManagerInitStarted || false;

    const startInit = async () => {
        if (window.__firebaseManagerInitStarted) return;
        window.__firebaseManagerInitStarted = true;
        await firebaseManager.initialize();
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', startInit);
    } else {
        startInit();
    }
}
