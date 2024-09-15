<aside id="right-sidebar-nav">
    <div id="slide-out-right" class="slide-out-right-sidenav sidenav rightside-navigation">
        <div class="row">
            <div class="slide-out-right-title">
                <div class="col s12 border-bottom-1 pb-0 pt-1">
                    <div class="row">
                        <div class="col s2 pr-0 center">
                            <i class="material-icons vertical-text-middle"><a href="#"
                                                                              class="sidenav-close">clear</a></i>
                        </div>
                        <div class="col s10 pl-0">
                            <ul class="tabs">
                                <li class="tab col s4 p-0">
                                    <a href="#messages" class="active">
                                        <span>Messages</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="slide-out-right-body row pl-3">
                <div id="messages" class="col s12 pb-0">
                    <div class="collection border-none mb-0">
                        <input class="header-search-input mt-4 mb-2" type="text" name="Search"
                               placeholder="Search Messages"/>
                        <ul class="collection right-sidebar-chat p-0 mb-0" id="users">
                            <li class="collection-item right-sidebar-chat-item sidenav-trigger display-flex avatar pl-5 pb-0"
                                data-target="slide-out-chat">
                                                    <span class="avatar-status avatar-online avatar-50"><img
                                                            src="template/body/images/avatar/avatar-7.png"
                                                            alt="avatar"/>
                                                        <i></i>
                                                    </span>
                                <div class="user-content">
                                    <h6 class="line-height-0">Elizabeth Elliott</h6>
                                    <p id="user-status"
                                       class="medium-small blue-grey-text text-lighten-3 pt-3">
                                        online</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide Out Chat -->
    <ul id="slide-out-chat" class="sidenav slide-out-right-sidenav-chat">
        <li class="center-align pt-2 pb-2 sidenav-close chat-head">
            <a href="#!"><i class="material-icons mr-0">chevron_left</i>Elizabeth Elliott</a>
        </li>
        <li class="chat-body">
            <ul class="collection">
                <li class="collection-item display-flex avatar pl-5 pb-0" data-target="slide-out-chat">
                                        <span class="avatar-status avatar-online avatar-50"><img
                                                src="template/body/images/avatar/avatar-7.png" alt="avatar"/>
                                        </span>
                    <div class="user-content speech-bubble">
                        <p class="medium-small">hello!</p>
                    </div>
                </li>
                <li class="collection-item display-flex avatar justify-content-end pl-5 pb-0"
                    data-target="slide-out-chat">
                    <div class="user-content speech-bubble-right">
                        <p class="medium-small">How can we help? We're here for you!</p>
                    </div>
                </li>

                <li class="collection-item display-grid width-100 center-align">
                    <p>8:20 a.m.</p>
                </li>

                <li class="collection-item display-flex avatar pl-5 pb-0" data-target="slide-out-chat">
                                        <span class="avatar-status avatar-online avatar-50"><img
                                                src="template/body/images/avatar/avatar-7.png" alt="avatar"/>
                                        </span>
                    <div class="user-content speech-bubble">
                        <p class="medium-small">Ohh! very nice</p>
                    </div>
                </li>
                <li class="collection-item display-flex avatar justify-content-end pl-5 pb-0"
                    data-target="slide-out-chat">
                    <div class="user-content speech-bubble-right">
                        <p class="medium-small">Thank you.</p>
                    </div>
                </li>
                <li class="collection-item display-flex avatar pl-5 pb-0" data-target="slide-out-chat">
                                        <span class="avatar-status avatar-online avatar-50"><img
                                                src="template/body/images/avatar/avatar-7.png" alt="avatar"/>
                                        </span>
                    <div class="user-content speech-bubble">
                        <p class="medium-small">How can I purchase it?</p>
                    </div>
                </li>
            </ul>
        </li>
        <li class="center-align chat-footer">
            <form class="col s12" action="javascript:void(0);">
                <div class="input-field">
                    <input id="input-message" name="message" type="text" class="message"/>
                    <input type="hidden" id="chat-id" value="1">
                    <label for="icon_prefix">Type here..</label>
                    <a id="send-message"><i class="material-icons prefix">send</i></a>
                </div>
            </form>
        </li>
    </ul>
</aside>
<script>
    $('#send-message').on('click', function () {
        var message = $('#input-message').val();
        var chatId = $('#chat-id').val();
        $.ajax({
            url: '{{ route('chat.message') }}',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            data: {
                message: message,
                chat_id: chatId
            },
            success: function (response) {
                var messageHtml = `
                <li class="collection-item display-flex avatar justify-content-end pl-5 pb-0">
                    <div class="user-content speech-bubble-right">
                        <p class="medium-small">${response.message.message}</p>
                    </div>
                </li>
            `;
                $('#slide-out-chat .collection').append(messageHtml);
                $('#input-message').val('');
            }
        });
    });
</script>
