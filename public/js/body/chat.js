
$(document).on('click', '.chat-user', function() {
    $('.chat-user').removeClass('active');
    $(this).addClass('active');
});
/* xử lý gửi tin nhắn */
function sendMessage() {
    var form = $("#formSendMessage");
    var message = form.find('input[name="message"]').val();
    var receiverId = form.find('input[name="receiver_id"]').val();

    if (message !== "") {
        $.ajax({
            type: "POST",
            url: routeSendMessage,
            data: {
                message: message,
                receiver_id: receiverId,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
             
                $("#input-message").val('');
                
                // Hiển thị tin nhắn ngay lập tức cho người gửi
                var currentUserId = $('meta[name="user-id"]').attr('content');
                var currentUserAvatar = $('meta[name="user-avatar"]').attr('content');
                
                var html = `
                    <div class="chat chat-right">
                        <div class="chat-avatar">
                            <a class="avatar">
                                <img src="${currentUserAvatar}" class="circle" alt="avatar">
                            </a>
                        </div>
                        <div class="chat-body">
                            <div class="chat-text">
                                <p>${message}</p>
                            </div>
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
                
                var html = `
                    <div class="chat">
                        <div class="chat-avatar">
                            <a class="avatar">
                                <img src="${avatarPath}" class="circle" alt="avatar">
                            </a>
                        </div>
                        <div class="chat-body">
                            <div class="chat-text">
                                <p>${data.message}</p>
                            </div>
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

/* lắng nghe user đang on hay off và cập nhật UI */
Echo.private('users')
    .listen('UserOnlineStatusChanged', (data) => {
        console.log(`User ${data.user_id} is now ${data.is_online ? 'online' : 'offline'}`);
        // Update trạng thái trên UI
        updateUserStatusUI(data.user_id, data.is_online);
    });

function updateUserStatusUI(userId, isOnline) {
    var user = $('#user-status-' + userId);

    if (isOnline) {
        $('#avatar-status-' + userId ).addClass('avatar-online');
        user.text('Đang hoạt động');
    } else {
        $('#avatar-status-' + userId).removeClass('avatar-online');
        user.text('Không hoạt động');
    }
}


