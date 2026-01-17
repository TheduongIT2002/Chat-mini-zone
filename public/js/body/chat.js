// Đảm bảo jQuery đã được load trước khi chạy code
(function($) {
    'use strict';

// Biến global để lưu translations
var translations = {};

/**
 * Load translations từ server với caching
 */
function loadTranslations() {
    $.ajax({
        url: '/translations',
        type: 'GET',
        cache: true,
        success: function(data) {
            translations = data;
            // Lưu vào localStorage với timestamp
            localStorage.setItem('translations', JSON.stringify(data));
            localStorage.setItem('translations_timestamp', Date.now());
            localStorage.setItem('translations_locale', $('html').attr('lang') || 'en');
        },
        error: function() {
            console.error('Failed to load translations');

            var cached = localStorage.getItem('translations');
            if (cached) {
                translations = JSON.parse(cached);
            } else {

                translations = {
                    'time_just_now': 'Just now',
                    'time_seconds_ago': ':seconds seconds ago',
                    'time_minute_ago': '1 minute ago',
                    'time_minutes_ago': ':minutes minutes ago',
                    'time_hour_ago': '1 hour ago',
                    'time_hours_ago': ':hours hours ago',
                    'time_day_ago': '1 day ago',
                    'time_days_ago': ':days days ago',
                    'time_week_ago': '1 week ago',
                    'time_weeks_ago': ':weeks weeks ago'
                };
            }
        }
    });
}

// Load translations khi trang được tải
$(document).ready(function() {
    var currentLocale = $('html').attr('lang') || 'en';
    var cachedLocale = localStorage.getItem('translations_locale');
    var cachedTime = localStorage.getItem('translations_timestamp');
    var cached = localStorage.getItem('translations');

    // Kiểm tra cache có hợp lệ không (< 1 giờ và cùng locale)
    var cacheAge = Date.now() - (parseInt(cachedTime) || 0);
    var cacheValid = cached && cachedLocale === currentLocale && cacheAge < 3600000; // 1 giờ

    if (cacheValid) {
        // Dùng cache
        translations = JSON.parse(cached);
    } else {
        // Load mới từ server
        loadTranslations();
    }

    // Khởi động real-time status updates
    if ($('.chat-user').length > 0) {
        // User status updates được xử lý bởi Firebase (đã thay thế Echo/Pusher)
        listenToUserStatusUpdates();
        
        startActivityHeartbeat();
        
        // Khởi động interval để kiểm tra và cập nhật icon xanh định kỳ
        startStatusCheckInterval();

        // Update activity khi user tương tác (scroll, click, type, etc.)
        $(document).on('scroll click keypress mousemove', function() {
            // Debounce: chỉ update sau 5 giây không hoạt động
            clearTimeout(window.activityTimeout);
            window.activityTimeout = setTimeout(function() {
                updateUserActivity();
            }, 5000);
        });

        // Cleanup khi rời trang
        $(window).on('beforeunload', function() {
            if (activityHeartbeatInterval) {
                clearInterval(activityHeartbeatInterval);
            }
            if (statusCheckInterval) {
                clearInterval(statusCheckInterval);
            }
        });
    }
});

$(document).on('click', '.chat-user', function() {
    $('.chat-user').removeClass('active');
    $(this).addClass('active');
});

/* Format thời gian hiển thị với đa ngôn ngữ */
function formatMessageTime(dateString) {
    var date = new Date(dateString);
    var now = new Date();
    var diffMs = now - date;
    var diffSeconds = Math.floor(diffMs / 1000);
    var diffMins = Math.floor(diffMs / 60000);
    var diffHours = Math.floor(diffMs / 3600000);
    var diffDays = Math.floor(diffMs / 86400000);
    var diffWeeks = Math.floor(diffMs / 604800000);

    if (diffSeconds < 60) {
        return translations.time_just_now || 'Just now';
    }

    if (diffMins === 1) {
        return translations.time_minute_ago || '1 minute ago';
    }

    if (diffMins < 60) {
        return (translations.time_minutes_ago || ':minutes minutes ago').replace(':minutes', diffMins);
    }

    if (diffHours === 1) {
        return translations.time_hour_ago || '1 hour ago';
    }

    if (diffHours < 24) {
        return (translations.time_hours_ago || ':hours hours ago').replace(':hours', diffHours);
    }

    if (diffDays === 1) {
        return translations.time_day_ago || '1 day ago';
    }

    if (diffDays < 7) {
        return (translations.time_days_ago || ':days days ago').replace(':days', diffDays);
    }

    if (diffWeeks === 1) {
        return translations.time_week_ago || '1 week ago';
    }

    if (diffWeeks < 4) {
        return (translations.time_weeks_ago || ':weeks weeks ago').replace(':weeks', diffWeeks);
    }

    // Format: dd/mm/yyyy HH:MM cho tin nhắn cũ hơn 4 tuần
    var day = ('0' + date.getDate()).slice(-2);
    var month = ('0' + (date.getMonth() + 1)).slice(-2);
    var year = date.getFullYear();
    var hours = ('0' + date.getHours()).slice(-2);
    var minutes = ('0' + date.getMinutes()).slice(-2);
    return day + '/' + month + '/' + year + ' ' + hours + ':' + minutes;
}

/* xử lý chọn ảnh */
function handleImageSelect(event) {
    var file = event.target.files[0];
    if (file) {
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#previewImg').attr('src', e.target.result);
            $('#imagePreview').show();
            // Disable message input khi có ảnh
            $('#input-message').prop('disabled', true);
        };
        reader.readAsDataURL(file);
    }
}

/* xóa preview ảnh */
function clearImagePreview() {
    $('#imageInput').val('');
    $('#imagePreview').hide();
    $('#previewImg').attr('src', '');
    $('#input-message').prop('disabled', false);
}

/* xử lý gửi tin nhắn */
function sendMessage() {
    var form = $("#formSendMessage");
    var message = form.find('input[name="message"]').val();
    var receiverId = form.find('input[name="receiver_id"]').val();
    var imageInput = document.getElementById('imageInput');
    var hasImage = imageInput && imageInput.files && imageInput.files.length > 0;

    if (message !== "" || hasImage) {
        var formData = new FormData();
        formData.append('receiver_id', receiverId);
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

        if (hasImage) {
            formData.append('image', imageInput.files[0]);
            formData.append('message_type', 'image');
            formData.append('message', '');
        } else {
            formData.append('message', message);
            formData.append('message_type', 'text');
        }

        $.ajax({
            type: "POST",
            url: routeSendMessage,
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $("#input-message").val('');
                clearImagePreview();

                // Hiển thị tin nhắn ngay lập tức cho người gửi
                var currentUserId = $('meta[name="user-id"]').attr('content');
                var currentUserAvatar = $('meta[name="user-avatar"]').attr('content');

                var messageContent = '';
                if (response.message.message_type === 'image') {
                    messageContent = `<img src="/${response.message.image}" alt="Image" class="chat-image" style="max-width: 300px; border-radius: 8px; cursor: pointer;" onclick="window.open('/${response.message.image}', '_blank')">`;
                } else {
                    messageContent = `<p>${response.message.message}</p>`;
                }

                var timeString = formatMessageTime(response.message.created_at);

                var html = `
                    <div class="chat chat-right">
                        <div class="chat-avatar">
                            <a class="avatar">
                                <img src="${currentUserAvatar}" class="circle" alt="avatar">
                            </a>
                        </div>
                        <div class="chat-body">
                            <div class="chat-text">
                                ${messageContent}
                            </div>
                            <div class="chat-time">${timeString}</div>
                        </div>
                    </div>`;
                $(".chats").append(html);
                $(".chat-area").animate({ scrollTop: $(".chat-area > .chats").height() }, 500);
            },
            error: function (xhr, status, error) {
                console.error("Error sending message:", error);
            }
        });
    }
}

var currentChatChannel = null;
var activityHeartbeatInterval = null;
// Lưu trữ lastActiveAt của các user để kiểm tra real-time
var userLastActiveTimes = {};
// Lưu lastActiveAt cho mỗi user để kiểm tra real-time
var userLastActiveTimes = {};
// Interval để kiểm tra và cập nhật icon xanh định kỳ
var statusCheckInterval = null;

/* Format thời gian hoạt động gần nhất */
function formatLastActiveTime(dateString) {
    if (!dateString) return '--';

    var date = new Date(dateString);
    var now = new Date();
    var diffMs = now - date;
    var diffSeconds = Math.floor(diffMs / 1000);
    var diffMins = Math.floor(diffMs / 60000);
    var diffHours = Math.floor(diffMs / 3600000);
    var diffDays = Math.floor(diffMs / 86400000);

    if (diffSeconds < 60) {
        return 'Vừa xong';
    }

    if (diffMins < 60) {
        return diffMins + ' phút trước';
    }

    if (diffHours < 24) {
        return diffHours + ' giờ trước';
    }

    if (diffDays == 1) {
        var hours = ('0' + date.getHours()).slice(-2);
        var minutes = ('0' + date.getMinutes()).slice(-2);
        return 'Hôm qua ' + hours + ':' + minutes;
    }

    if (diffDays < 7) {
        return diffDays + ' ngày trước';
    }

    // Format: dd/mm HH:mm
    var day = ('0' + date.getDate()).slice(-2);
    var month = ('0' + (date.getMonth() + 1)).slice(-2);
    var hours = ('0' + date.getHours()).slice(-2);
    var minutes = ('0' + date.getMinutes()).slice(-2);
    return day + '/' + month + ' ' + hours + ':' + minutes;
}


function updateUserStatus(userId, isOnline, lastActiveAt) {
    // Lưu lastActiveAt để kiểm tra real-time sau này
    if (lastActiveAt) {
        userLastActiveTimes[userId] = lastActiveAt;
    }
    
    // Tính toán isOnline dựa trên lastActiveAt nếu có (user được coi là online nếu hoạt động trong vòng 5 phút)
    var actualIsOnline = isOnline;
    if (lastActiveAt) {
        var lastActive = new Date(lastActiveAt);
        var now = new Date();
        var diffMs = now - lastActive;
        var diffMinutes = Math.floor(diffMs / 60000);
        // User được coi là online nếu hoạt động trong vòng 5 phút
        actualIsOnline = diffMinutes < 5;
    }
    
    // Update status text
    var statusElement = $('#user-status-' + userId);
    if (statusElement.length) {
        statusElement.text(actualIsOnline ? 'Đang hoạt động' : 'không hoạt động');
    }

    // Update icon xanh (avatar-online class)
    var avatarStatusElement = $('#avatar-status-' + userId);
    if (avatarStatusElement.length) {
        if (actualIsOnline) {
            avatarStatusElement.addClass('avatar-online');
        } else {
            avatarStatusElement.removeClass('avatar-online');
        }
    }

    // Update time
    var timeElement = $('#user-time-' + userId);
    if (timeElement.length && lastActiveAt) {
        timeElement.find('span').text(formatLastActiveTime(lastActiveAt));
    }
}


function startActivityHeartbeat() {
    // Clear interval cũ nếu có
    if (activityHeartbeatInterval) {
        clearInterval(activityHeartbeatInterval);
    }


    updateUserActivity();


    activityHeartbeatInterval = setInterval(function() {
        updateUserActivity();
    }, 30000);
}

/* Gọi API để update activity */
function updateUserActivity() {
    $.ajax({
        url: '/users/update-activity',
        type: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {

        },
        error: function(xhr, status, error) {
            console.error('Error updating activity:', error);
        }
    });
}

/* Khởi động interval để kiểm tra và cập nhật icon xanh định kỳ dựa trên lastActiveAt */
function startStatusCheckInterval() {
    // Clear interval cũ nếu có
    if (statusCheckInterval) {
        clearInterval(statusCheckInterval);
    }
    
    // Kiểm tra và cập nhật icon xanh mỗi 30 giây
    statusCheckInterval = setInterval(function() {
        checkAndUpdateUserStatuses();
    }, 30000); // 30 giây
    
    // Chạy ngay lập tức lần đầu
    checkAndUpdateUserStatuses();
}

/* Kiểm tra và cập nhật icon xanh cho tất cả users dựa trên lastActiveAt */
function checkAndUpdateUserStatuses() {
    var now = new Date();
    
    // Lặp qua tất cả users trong chat list
    $('.chat-user').each(function() {
        var onclickAttr = $(this).attr('onclick');
        if (onclickAttr) {
            var match = onclickAttr.match(/loadChat\((\d+)\)/);
            if (match && match[1]) {
                var userId = match[1];
                var lastActiveAt = userLastActiveTimes[userId];
                
                if (lastActiveAt) {
                    var lastActive = new Date(lastActiveAt);
                    var diffMs = now - lastActive;
                    var diffMinutes = Math.floor(diffMs / 60000);
                    
                    // User được coi là online nếu hoạt động trong vòng 5 phút
                    var actualIsOnline = diffMinutes < 5;
                    
                    // Update icon xanh
                    var avatarStatusElement = $('#avatar-status-' + userId);
                    if (avatarStatusElement.length) {
                        if (actualIsOnline) {
                            avatarStatusElement.addClass('avatar-online');
                        } else {
                            avatarStatusElement.removeClass('avatar-online');
                        }
                    }
                    
                    // Update status text
                    var statusElement = $('#user-status-' + userId);
                    if (statusElement.length) {
                        statusElement.text(actualIsOnline ? 'Đang hoạt động' : 'không hoạt động');
                    }
                }
            }
        }
    });
}

/* Listen real-time status updates - Đã chuyển sang Firebase */
/* User status updates hiện được xử lý bởi firebase-presence.js */
function listenToUserStatusUpdates() {
    // Lưu lastActiveAt ban đầu từ server cho tất cả users trong chat list
    $('.chat-user').each(function() {
        var userId = $(this).data('user-id');
        var lastActiveAt = $(this).data('last-active');
        
        if (userId && lastActiveAt) {
            // Lưu lastActiveAt ban đầu từ server
            userLastActiveTimes[userId] = lastActiveAt;
        }
    });
    
    // Đã chuyển sang Firebase - xem firebase-presence.js
    // Watch users từ chat list qua Firebase presence system
    if (window.userPresence && $('.chat-user').length > 0) {
        $('.chat-user').each(function() {
            var userId = $(this).data('user-id');
            if (userId) {
                window.userPresence.watchUser(userId);
            }
        });
    }
}

/* hiển thị khung chat khi click  vào  user */
function loadChat(userId) {
    // Rời khỏi channel cũ nếu có
    if (currentChatChannel) {
        // Chuyển đổi chatId từ format Laravel (1.2) sang format Firebase (1_2)
        var firebaseChatId = currentChatChannel.replace(/\./g, '_');
        if (window.firebaseManager && typeof window.firebaseManager.stopChatListener === 'function') {
            window.firebaseManager.stopChatListener(firebaseChatId);
        }
        currentChatChannel = null;
    }

    $.ajax({
        type: "GET",
        url: routeLoadChat.replace(':userId', userId),
        success: function (data) {
            $('.chat-content-area').html(data);
            $(".chat-area").scrollTop($(".chat-area > .chats").height());
            $("#input-receiver-id").val(userId);
            listenToChatChannel();
        },
        error: function (xhr, status, error) {
            console.error("Error loading chat:", error);
        }
    });
}


/* sau khi hiển thị khung chat sẽ lắng nghe tin nhắn */
function listenToChatChannel() {
    var senderId = $('meta[name="user-id"]').attr('content');
    var receiverId = $('#input-receiver-id').val();
    // Tạo channel đồng nhất giữa hai người (format cho Laravel DB)
    var chatId = senderId < receiverId
        ? `${senderId}.${receiverId}`
        : `${receiverId}.${senderId}`;

    // Firebase không cho phép dấu chấm (.) trong key, nên chuyển "1.2" thành "1_2"
    var firebaseChatId = chatId.replace(/\./g, '_');

    // Lưu chatId hiện tại để dừng listener khi chuyển sang chat khác
    currentChatChannel = chatId;

    // Đợi FirebaseManager sẵn sàng
    waitForFirebaseManager()
        .then(function () {
            // Dừng listener cũ (phòng ngừa) - sử dụng format Firebase
            if (window.firebaseManager && typeof window.firebaseManager.stopChatListener === 'function') {
                window.firebaseManager.stopChatListener(firebaseChatId);
            }

            // Lắng nghe tin nhắn từ Firebase RTDB (thay thế Pusher/Echo)
            window.firebaseManager.listenForChatMessages(firebaseChatId, function (data) {
                var currentUserId = $('meta[name="user-id"]').attr('content');

                // Bỏ qua tin nhắn do người dùng hiện tại gửi (đã append khi AJAX success)
                if (data.sender_id != currentUserId) {
                    // Xử lý avatar path
                    var avatarPath = data.sender_avatar;
                    if (avatarPath && !avatarPath.startsWith('http') && !avatarPath.startsWith('/')) {
                        if (avatarPath.startsWith('uploads/')) {
                            avatarPath = '/' + avatarPath;
                        } else {
                            avatarPath = '/storage/' + avatarPath;
                        }
                    }

                    // Xử lý message content (text hoặc image)
                    var messageContent = '';
                    if (data.message_type === 'image' && data.image) {
                        var imagePath = data.image.startsWith('/') ? data.image : '/' + data.image;
                        messageContent = `<img src="${imagePath}" alt="Image" class="chat-image" style="max-width: 300px; border-radius: 8px; cursor: pointer;" onclick="window.open('${imagePath}', '_blank')">`;
                    } else {
                        messageContent = `<p>${data.message}</p>`;
                    }

                    var timeString = formatMessageTime(data.created_at);

                    var html = `
                    <div class="chat">
                        <div class="chat-avatar">
                            <a class="avatar">
                                <img src="${avatarPath}" class="circle" alt="avatar">
                            </a>
                        </div>
                        <div class="chat-body">
                            <div class="chat-text">
                                ${messageContent}
                            </div>
                            <div class="chat-time">${timeString}</div>
                        </div>
                    </div>`;
                    $(".chats").append(html);
                    $(".chat-area").animate({ scrollTop: $(".chat-area > .chats").height() }, 500);
                }
            }, { limit: 50 });
        })
        .catch(function (err) {
            console.error('❌ FirebaseManager chưa sẵn sàng:', err);
            console.error('💡 Hướng dẫn: Kiểm tra console để xem lỗi Firebase initialization. Có thể do:');
            console.error('   1. FIREBASE_DATABASE_URL trong .env không đúng');
            console.error('   2. Firebase Database chưa được tạo trong Firebase Console');
            console.error('   3. Firebase credentials file không đúng');
            
            // Vẫn cho phép user gửi tin nhắn (backend vẫn hoạt động)
            // Chỉ không có real-time listener thôi
        });

}

function waitForFirebaseManager() {
    return new Promise(function (resolve, reject) {
        var attempts = 0;
        var maxAttempts = 100; // ~10 giây

        var timer = setInterval(function () {
            attempts++;
            
            // Kiểm tra FirebaseManager có tồn tại không
            if (!window.firebaseManager) {
                if (attempts >= maxAttempts) {
                    clearInterval(timer);
                    console.error('❌ FirebaseManager không tồn tại sau ' + maxAttempts + ' lần thử');
                    reject(new Error('FirebaseManager không tồn tại'));
                    return;
                }
                return; // Tiếp tục đợi
            }

            // Kiểm tra database đã được khởi tạo chưa
            if (!window.firebaseManager.database) {
                if (attempts >= maxAttempts) {
                    clearInterval(timer);
                    console.error('❌ Firebase Database chưa được khởi tạo. Kiểm tra FIREBASE_DATABASE_URL trong .env');
                    reject(new Error('Firebase Database chưa được khởi tạo'));
                    return;
                }
                return; // Tiếp tục đợi
            }

            // Kiểm tra hàm listenForChatMessages có tồn tại không
            if (typeof window.firebaseManager.listenForChatMessages !== 'function') {
                if (attempts >= maxAttempts) {
                    clearInterval(timer);
                    console.error('❌ FirebaseManager.listenForChatMessages không tồn tại');
                    reject(new Error('listenForChatMessages không tồn tại'));
                    return;
                }
                return; // Tiếp tục đợi
            }

            // Tất cả đều OK
            clearInterval(timer);
            console.log('✅ FirebaseManager đã sẵn sàng sau ' + attempts + ' lần thử');
            resolve(true);
        }, 100);
    });
}

// Expose các function cần thiết ra window để có thể gọi từ HTML (onclick, etc.)
window.loadChat = loadChat;
window.sendMessage = sendMessage;
window.handleImageSelect = handleImageSelect;
window.clearImagePreview = clearImagePreview;
window.formatMessageTime = formatMessageTime;
window.formatLastActiveTime = formatLastActiveTime;
window.updateUserStatus = updateUserStatus;
window.startActivityHeartbeat = startActivityHeartbeat;
window.updateUserActivity = updateUserActivity;
window.listenToUserStatusUpdates = listenToUserStatusUpdates;
window.listenToChatChannel = listenToChatChannel;
window.waitForFirebaseManager = waitForFirebaseManager;

// End IIFE - đảm bảo jQuery được truyền vào
})(typeof jQuery !== 'undefined' ? jQuery : window.$ || window.jQuery);
