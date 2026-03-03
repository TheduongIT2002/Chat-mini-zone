@extends('templates.pages.vue-master')

@section('content')
<!-- Vue Newsfeed App Container -->
<div id="newsfeed-vue-app"></div>

<!-- Meta tags để Vue có thể truy cập thông tin user và routes -->
<meta name="user-id" content="{{ auth()->id() }}">
<meta name="user-name" content="{{ auth()->user()->name }}">
<meta name="user-avatar" content="{{ auth()->user()->avatar }}">
<meta name="user-user-id" content="{{ auth()->user()->user_id }}">
<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
    // Set routes và user data vào window để Vue components có thể sử dụng
    window.currentUser = {
        id: {{ auth()->id() }},
        name: @json(auth()->user()->name),
        avatar: @json(auth()->user()->avatar),
        user_id: @json(auth()->user()->user_id),
    };
    
    window.routeNewsfeed = @json(route('posts.newsfeed'));
    window.routeProfile = @json(route('users.profile'));
    window.routeChat = @json(route('users.chat'));
    window.routeNotifications = @json(route('notifications.index'));
    window.routeHome = @json(route('home'));
</script>
@endsection

@push('js')
<script src="{{ mix('js/app.js') }}"></script>
@endpush

@push('css')
<link rel="stylesheet" href="{{ mix('css/app.css') }}">
@endpush