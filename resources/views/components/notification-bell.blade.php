<!-- Notification Bell Component -->
<div id="notification-container" class="notification-bell-wrapper">
    <button id="notification-bell" class="waves-effect waves-block waves-light notification-button" type="button">
        <i class="material-icons">notifications_none</i>
        <span id="notification-badge" class="notification-badge orange accent-3 d-none">0</span>
    </button>

    <!-- Notification Dropdown -->
    <div id="notification-dropdown-wrapper" class="d-none">
        <div class="notification-header">
            <h6>{{ __('Thông báo') }}</h6>
            <button id="mark-all-read-btn" type="button">
                <i class="material-icons" style="font-size: 16px;">done_all</i>
                {{ __('Đánh dấu đã đọc') }}
            </button>
        </div>
        
        <div id="notification-dropdown">
            <div class="notification-loading">
                <i class="material-icons">refresh</i>
                <p>{{ __('Đang tải...') }}</p>
            </div>
        </div>
        
        <div class="notification-footer" style="padding: 10px; text-align: center; border-top: 1px solid #f0f0f0;">
            <a href="{{ route('notifications.index') }}" class="waves-effect waves-light" style="color: #667eea; font-weight: 500;">
                {{ __('Xem tất cả thông báo') }}
            </a>
        </div>
    </div>
</div>

<!-- Store user ID for JavaScript -->
<meta name="user-id" content="{{ auth()->id() }}">

<style>
/* Notification Bell Styles */
.notification-bell-wrapper {
    position: relative;
    display: inline-block;
}

#notification-bell {
    position: relative;
    background: transparent;
    border: none;
    cursor: pointer;
    padding: 0;
    color: inherit;
}

#notification-bell .material-icons {
    font-size: 24px;
}

.notification-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    min-width: 18px;
    height: 18px;
    border-radius: 50%;
    font-size: 11px;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 5px;
    animation: pulse-badge 2s ease-in-out infinite;
}

@keyframes pulse-badge {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

#notification-dropdown-wrapper {
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    width: 380px;
    max-width: 90vw;
    background: white;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    z-index: 9999;
    max-height: 500px;
    display: flex;
    flex-direction: column;
}

.notification-header {
    padding: 15px 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-radius: 8px 8px 0 0;
}

.notification-header h6 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
}

#mark-all-read-btn {
    background: rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: white;
    padding: 5px 12px;
    border-radius: 4px;
    font-size: 12px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 5px;
    transition: all 0.3s ease;
}

#mark-all-read-btn:hover {
    background: rgba(255, 255, 255, 0.3);
}

#notification-dropdown {
    flex: 1;
    overflow-y: auto;
    max-height: 400px;
}

.notification-loading {
    text-align: center;
    padding: 40px 20px;
}

.notification-loading i {
    font-size: 36px;
    color: #667eea;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.notification-item {
    padding: 15px 20px;
    border-bottom: 1px solid #f0f0f0;
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
}

.notification-item:hover {
    background: #f8f9fa;
}

.notification-item:last-child {
    border-bottom: none;
}

.notification-unread {
    background: #f0f7ff;
}

.notification-unread:hover {
    background: #e6f2ff;
}

.notification-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #f0f0f0;
    font-size: 20px;
    flex-shrink: 0;
}

.notification-icon.text-primary {
    background: #e7f1ff;
    color: #007bff;
}

.notification-icon.text-info {
    background: #d1ecf1;
    color: #17a2b8;
}

.notification-icon.text-danger {
    background: #f8d7da;
    color: #dc3545;
}

.notification-icon.text-success {
    background: #d4edda;
    color: #28a745;
}

.notification-icon.text-warning {
    background: #fff3cd;
    color: #ffc107;
}

.notification-dot {
    position: absolute;
    top: 50%;
    right: 20px;
    transform: translateY(-50%);
    width: 8px;
    height: 8px;
    background: #007bff;
    border-radius: 50%;
}

.notification-actions {
    display: none;
    position: absolute;
    top: 50%;
    right: 10px;
    transform: translateY(-50%);
    background: white;
    padding: 5px;
    border-radius: 4px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    gap: 5px;
}

.notification-item:hover .notification-actions {
    display: flex;
}

.notification-actions button {
    padding: 5px 8px;
    background: transparent;
    border: none;
    cursor: pointer;
    color: #666;
    transition: color 0.2s ease;
}

.notification-actions button:hover {
    color: #007bff;
}

.notification-actions .delete-btn:hover {
    color: #dc3545;
}

.notification-footer {
    border-top: 1px solid #f0f0f0;
}

@media (max-width: 768px) {
    #notification-dropdown-wrapper {
        position: fixed;
        top: 70px !important;
        right: 10px;
        left: 10px;
        width: auto;
    }
}
</style>

