$(document).ready(function() {

    if (typeof Echo !== 'undefined') {
        Echo.join('chat')
            .here((users) => {
                const usersList = $('#users');
                if (isFriend(users)) {

                }
                users.forEach((user) => {
                    const listItem = $('<li></li>')
                        .addClass('collection-item right-sidebar-chat-item sidenav-trigger display-flex avatar pl-5 pb-0')
                        .attr('id', user.id) // Add user id as id attribute
                        .attr('data-target', 'slide-out-chat')
                        .append($('<span></span>')
                            .addClass('avatar-status avatar-online avatar-50')
                            .append($('<img>').attr('src', 'template/body/images/avatar/avatar-7.png').attr('alt', 'avatar'))
                            .append($('<i></i>')))
                        .append($('<div></div>')
                            .addClass('user-content')
                            .append($('<h6></h6>').addClass('line-height-0').text(user.name)))
                        .append($('<span></span>').addClass('secondary-content medium-small').text('Online'));

                    usersList.append(listItem);
                });
            })
            .joining((user) => {
                const listItem = $('#users').find(`#${user.id}`);
                listItem.find('.medium-small').text('Online');
            })
            .leaving((user) => {
                const listItem = $('#users').find(`#${user.id}`);
                listItem.find('.medium-small').text('Offline');
            })
            .listen('MessageSent', (e) => {
                // Code xử lý khi nhận được tin nhắn mới
            });
    }
});

