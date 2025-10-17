<div class="chat-header">
    <div class="row valign-wrapper">
        <div class="col media-image online pr-0">
            <img src="{{ $user->avatar == 'uploads/image/avatar_default.png' ? asset($user->avatar) : asset('storage/'.$user->avatar) }}" alt="" class="circle z-depth-2 responsive-img avatar-online">
        </div>
        <div class="col">
            <p class="m-0 blue-grey-text text-darken-4 font-weight-700">{{ $user->name }}</p>
            <p class="m-0 chat-text truncate">{{$user->is_online  ? __('body.online') : __('body.offline')}}</p>
        </div>
    </div>
    <span class="option-icon">
        <span class="favorite">
            <i class="material-icons">star_outline</i>
        </span>
        <i class="material-icons">delete</i>
        <i class="material-icons">more_vert</i>
    </span>
</div>
<div class="chat-area ps ps--active-y">
    <div class="chats">
        @foreach($messages as $message)
            <div class="chat {{ $message->sender_id === auth()->id() ? 'chat-right' : '' }}">
                <div class="chat-avatar">
                    <a class="avatar">
                        <img src="{{ $message->sender->avatar == 'uploads/image/avatar_default.png' ? asset($message->sender->avatar) : asset('storage/'.$message->sender->avatar) }}" class="circle" alt="avatar">
                    </a>
                </div>
                <div class="chat-body">
                        <div class="chat-text">
                            @if($message->message_type === 'image')
                                <img src="{{ asset($message->image) }}" alt="Image" class="chat-image" style="max-width: 300px; border-radius: 8px; cursor: pointer;" onclick="window.open('{{ asset($message->image) }}', '_blank')">
                            @else
                                <p>{{ $message->message }}</p>
                            @endif
                        </div>
                        <div class="chat-time">{{ $message->created_at->diffForHumans() }}</div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="chat-footer">
    <form onsubmit="event.preventDefault(); return sendMessage()"
          id="formSendMessage" action="javascript:void(0);"
          class="chat-input">
        <i class="material-icons mr-2">face</i>
        <i class="material-icons mr-2 image-upload-trigger" onclick="document.getElementById('imageInput').click()" style="cursor: pointer;" title="Upload Image">image</i>
        <input type="file" id="imageInput" name="image" accept="image/*" style="display: none;" onchange="handleImageSelect(event)">
        <input id="input-receiver-id" name="receiver_id" type="hidden">
        <input id="input-message" name="message" type="text"
               placeholder="{{ __('body.type_message') }}" class="message mb-0">
        <a class="btn waves-effect waves-light send"
           onclick="sendMessage();">{{ __('body.send') }}</a>
    </form>
    <div id="imagePreview" style="display: none; margin-top: 10px; position: relative;">
        <img id="previewImg" src="" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: 8px;">
        <i class="material-icons" onclick="clearImagePreview()" style="position: absolute; top: 5px; right: 5px; cursor: pointer; background: rgba(0,0,0,0.6); color: white; border-radius: 50%; padding: 2px;">close</i>
    </div>
</div>

<script>
    $(document).ready(function () {
        "use strict";

        // Sidenav
        if ($(window).width() > 900) {
            $("#chat-sidenav").removeClass("sidenav");
        }

        // Pefectscrollbar for sidebar and chat area
        if ($(".sidebar-chat").length > 0) {
            var ps_sidebar_chat = new PerfectScrollbar(".sidebar-chat", {
                theme: "dark"
            });
        }

        if ($(".chat-area").length > 0) {
            var ps_chat_area = new PerfectScrollbar(".chat-area", {
                theme: "dark"
            });
        }


    });
</script>
