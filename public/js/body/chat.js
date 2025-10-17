
// Biến global để lưu translations
var translations = {};

/**
 * Load translations từ server với caching
 */
function loadTranslations() {
    $.ajax({
        url: '/translations',
        type: 'GET',
        cache: true, // Enable browser caching
        success: function(data) {
            translations = data;
            // Lưu vào localStorage với timestamp
            localStorage.setItem('translations', JSON.stringify(data));
            localStorage.setItem('translations_timestamp', Date.now());
            localStorage.setItem('translations_locale', $('html').attr('lang') || 'en');
        },
        error: function() {
            console.error('Failed to load translations');
            // Thử load từ localStorage
            var cached = localStorage.getItem('translations');
            if (cached) {
                translations = JSON.parse(cached);
            } else {
                // Fallback to English if failed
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
    
    // Check if cache is valid (< 1 hour old và cùng locale)
    var cacheAge = Date.now() - (parseInt(cachedTime) || 0);
    var cacheValid = cached && cachedLocale === currentLocale && cacheAge < 3600000; // 1 giờ
    
    if (cacheValid) {
        // Dùng cache
        translations = JSON.parse(cached);
        console.log('Loaded translations from cache');
    } else {
        // Load mới từ server
        loadTranslations();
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
            formData.append('message', ''); // Empty message for image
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

/* hiển thị khung chat khi click  vào  user */
function loadChat(userId) {
    // Leave channel cũ nếu có
    if (currentChatChannel) {
        Echo.leave(currentChatChannel);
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

    // Tạo channel đồng nhất giữa hai người
    var chatId = senderId < receiverId
        ? `chat.${senderId}.${receiverId}`
        : `chat.${receiverId}.${senderId}`;

   
    
    // Lưu tên channel để có thể leave sau này
    currentChatChannel = chatId;

    Echo.private(chatId)
        .listen('MessageSent', (data) => {
            console.log('Received message:', data);
            var currentUserId = $('meta[name="user-id"]').attr('content');
            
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
        })
        .error((error) => {
            console.error('Error connecting to chat channel:', error);
        });
}

