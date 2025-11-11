@extends('templates.pages.master')

@section('content')
<div class="row">
    <div class="col s12">
        <div class="container">
            <div class="section">
                <!-- Page Header -->
                <div class="row">
                    <div class="col s12">
                        <div class="card gradient-45deg-light-blue-cyan">
                            <div class="card-content white-text">
                                <h4 class="card-title white-text">
                                    <i class="material-icons left">notifications</i>
                                    {{ __('body.notifications') }}
                                </h4>
                                <p>{{ __('body.manage_your_notifications') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notifications Actions -->
                <div class="row">
                    <div class="col s12">
                        <div class="card">
                            <div class="card-content">
                                <div class="row mb-0">
                                    <div class="col s12 m6">
                                        <h6 class="mt-0">
                                            <i class="material-icons tiny">info_outline</i>
                                            <span id="unread-count-text">{{ __('body.loading') }}...</span>
                                        </h6>
                                    </div>
                                    <div class="col s12 m6 right-align">
                                        <button class="btn waves-effect waves-light blue" id="mark-all-read-btn" style="margin-right: 10px;">
                                            <i class="material-icons left">done_all</i>
                                            {{ __('body.mark_all_as_read') }}
                                        </button>
                                        <button class="btn waves-effect waves-light red" id="delete-all-btn">
                                            <i class="material-icons left">delete_sweep</i>
                                            {{ __('body.delete_all') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notifications List -->
                <div class="row">
                    <div class="col s12">
                        <div class="card">
                            <div class="card-content">
                                <div id="notifications-container">
                                    <!-- Loading state -->
                                    <div class="center-align" id="loading-state">
                                        <div class="preloader-wrapper active">
                                            <div class="spinner-layer spinner-blue-only">
                                                <div class="circle-clipper left">
                                                    <div class="circle"></div>
                                                </div>
                                                <div class="gap-patch">
                                                    <div class="circle"></div>
                                                </div>
                                                <div class="circle-clipper right">
                                                    <div class="circle"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <p class="grey-text">{{ __('body.loading_notifications') }}...</p>
                                    </div>

                                    <!-- Empty state -->
                                    <div class="center-align" id="empty-state" style="display: none; padding: 40px 20px;">
                                        <i class="material-icons large grey-text text-lighten-2">notifications_none</i>
                                        <h6 class="grey-text">{{ __('body.no_notifications') }}</h6>
                                        <p class="grey-text text-lighten-1">{{ __('body.no_notifications_desc') }}</p>
                                    </div>

                                    <!-- Notifications will be loaded here -->
                                    <ul class="collection" id="notifications-list" style="display: none;">
                                        <!-- Notifications will be dynamically inserted here -->
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
/* Notification Item Styles */
.notification-item {
    cursor: pointer;
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
    padding: 15px 20px !important;
}

.notification-item:hover {
    background-color: #f5f5f5 !important;
}

.notification-item.unread {
    background-color: #e3f2fd;
    border-left-color: #2196F3;
}

.notification-icon {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.notification-icon.blue-bg {
    background-color: #e3f2fd;
    color: #2196F3;
}

.notification-icon.green-bg {
    background-color: #e8f5e9;
    color: #4CAF50;
}

.notification-icon.orange-bg {
    background-color: #fff3e0;
    color: #FF9800;
}

.notification-icon.red-bg {
    background-color: #ffebee;
    color: #f44336;
}

.notification-content {
    flex: 1;
    margin-left: 15px;
}

.notification-title {
    font-weight: 500;
    margin: 0 0 5px 0;
    color: #424242;
}

.notification-message {
    color: #757575;
    font-size: 14px;
    margin: 0;
}

.notification-time {
    font-size: 12px;
    color: #9e9e9e;
    margin-top: 5px;
}

.notification-actions {
    display: flex;
    gap: 5px;
}

.notification-actions .btn-small {
    height: 30px;
    line-height: 30px;
    padding: 0 10px;
}

/* Responsive */
@media only screen and (max-width: 600px) {
    .notification-actions {
        margin-top: 10px;
    }
}
</style>
@endpush

@push('js')
<script>
// Notification page functionality
let currentPage = 1;
let hasMorePages = false;

// Load notifications on page load
$(document).ready(function() {
    loadNotifications();
    
    // Mark all as read
    $('#mark-all-read-btn').click(function() {
        markAllAsRead();
    });
    
    // Delete all notifications
    $('#delete-all-btn').click(function() {
        deleteAllNotifications();
    });
});

// Load notifications
function loadNotifications(page = 1) {
    $('#loading-state').show();
    $('#empty-state').hide();
    $('#notifications-list').hide();
    
    $.ajax({
        url: '/notifications',
        method: 'GET',
        data: { page: page },
        success: function(response) {
            $('#loading-state').hide();
            
            if (response.data && response.data.data.length > 0) {
                renderNotifications(response.data.data);
                updateUnreadCount();
                hasMorePages = response.data.current_page < response.data.last_page;
                currentPage = response.data.current_page;
            } else {
                $('#empty-state').show();
            }
        },
        error: function(xhr, status, error) {
            $('#loading-state').hide();
            M.toast({html: '{{ __('body.error_loading_notifications') }}', classes: 'red'});
            console.error('Error loading notifications:', error);
        }
    });
}

// Render notifications
function renderNotifications(notifications) {
    const list = $('#notifications-list');
    list.empty();
    
    notifications.forEach(function(notification) {
        const item = createNotificationItem(notification);
        list.append(item);
    });
    
    list.show();
}

// Create notification item HTML
function createNotificationItem(notification) {
    const isUnread = !notification.read_at;
    const iconClass = getNotificationIconClass(notification.type);
    const iconBgClass = getNotificationIconBg(notification.type);
    const timeAgo = formatTimeAgo(notification.created_at);
    
    return `
        <li class="collection-item notification-item ${isUnread ? 'unread' : ''}" data-id="${notification.id}">
            <div style="display: flex; align-items: center;">
                <div class="notification-icon ${iconBgClass}">
                    <i class="material-icons">${iconClass}</i>
                </div>
                <div class="notification-content">
                    <p class="notification-title">${notification.message}</p>
                    <p class="notification-message">${notification.data?.comment_preview || notification.data?.message_preview || ''}</p>
                    <p class="notification-time">
                        <i class="material-icons tiny">schedule</i> ${timeAgo}
                    </p>
                </div>
                <div class="notification-actions">
                    ${isUnread ? `<button class="btn-small blue waves-effect waves-light mark-read-btn" data-id="${notification.id}">
                        <i class="material-icons">done</i>
                    </button>` : ''}
                    <button class="btn-small red waves-effect waves-light delete-btn" data-id="${notification.id}">
                        <i class="material-icons">delete</i>
                    </button>
                </div>
            </div>
        </li>
    `;
}

// Get notification icon based on type
function getNotificationIconClass(type) {
    const icons = {
        'like': 'favorite',
        'comment': 'comment',
        'follow': 'person_add',
        'mention': 'alternate_email',
        'share': 'share',
        'default': 'notifications'
    };
    return icons[type] || icons.default;
}

// Get notification icon background color
function getNotificationIconBg(type) {
    const colors = {
        'like': 'red-bg',
        'comment': 'blue-bg',
        'follow': 'green-bg',
        'mention': 'orange-bg',
        'share': 'blue-bg',
        'default': 'blue-bg'
    };
    return colors[type] || colors.default;
}

// Format time ago
function formatTimeAgo(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const seconds = Math.floor((now - date) / 1000);
    
    if (seconds < 60) return '{{ __('body.just_now') }}';
    if (seconds < 3600) return Math.floor(seconds / 60) + ' {{ __('body.minutes_ago') }}';
    if (seconds < 86400) return Math.floor(seconds / 3600) + ' {{ __('body.hours_ago') }}';
    if (seconds < 604800) return Math.floor(seconds / 86400) + ' {{ __('body.days_ago') }}';
    return date.toLocaleDateString();
}

// Update unread count text
function updateUnreadCount() {
    $.ajax({
        url: '/notifications/unread-count',
        method: 'GET',
        success: function(response) {
            if (response.count > 0) {
                $('#unread-count-text').text(`{{ __('body.you_have') }} ${response.count} {{ __('body.unread_notifications') }}`);
            } else {
                $('#unread-count-text').text('{{ __('body.all_notifications_read') }}');
            }
        }
    });
}

// Mark single notification as read
$(document).on('click', '.mark-read-btn', function(e) {
    e.stopPropagation();
    const id = $(this).data('id');
    
    $.ajax({
        url: `/notifications/${id}/mark-as-read`,
        method: 'POST',
        data: { _token: '{{ csrf_token() }}' },
        success: function(response) {
            M.toast({html: '{{ __('body.marked_as_read') }}', classes: 'green'});
            loadNotifications(currentPage);
        },
        error: function(xhr, status, error) {
            M.toast({html: '{{ __('body.error_marking_read') }}', classes: 'red'});
        }
    });
});

// Delete single notification
$(document).on('click', '.delete-btn', function(e) {
    e.stopPropagation();
    const id = $(this).data('id');
    
    if (confirm('{{ __('body.confirm_delete_notification') }}')) {
        $.ajax({
            url: `/notifications/${id}`,
            method: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                M.toast({html: '{{ __('body.notification_deleted') }}', classes: 'green'});
                loadNotifications(currentPage);
            },
            error: function(xhr, status, error) {
                M.toast({html: '{{ __('body.error_deleting_notification') }}', classes: 'red'});
            }
        });
    }
});

// Mark all as read
function markAllAsRead() {
    $.ajax({
        url: '/notifications/mark-all-as-read',
        method: 'POST',
        data: { _token: '{{ csrf_token() }}' },
        success: function(response) {
            M.toast({html: '{{ __('body.all_marked_as_read') }}', classes: 'green'});
            loadNotifications(currentPage);
        },
        error: function(xhr, status, error) {
            M.toast({html: '{{ __('body.error_marking_all_read') }}', classes: 'red'});
        }
    });
}

// Delete all notifications
function deleteAllNotifications() {
    if (confirm('{{ __('body.confirm_delete_all_notifications') }}')) {
        $.ajax({
            url: '/notifications',
            method: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                M.toast({html: '{{ __('body.all_notifications_deleted') }}', classes: 'green'});
                loadNotifications(1);
            },
            error: function(xhr, status, error) {
                M.toast({html: '{{ __('body.error_deleting_all') }}', classes: 'red'});
            }
        });
    }
}

// Click on notification item
$(document).on('click', '.notification-item', function() {
    const id = $(this).data('id');
    const isUnread = $(this).hasClass('unread');
    
    // Mark as read if unread
    if (isUnread) {
        $.ajax({
            url: `/notifications/${id}/mark-as-read`,
            method: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                // Optionally redirect to notification link if available
                if (response.data && response.data.data && response.data.data.url) {
                    window.location.href = response.data.data.url;
                }
            }
        });
    }
});
</script>
@endpush

