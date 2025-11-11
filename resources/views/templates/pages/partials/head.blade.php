@php
    $pageTitle = (isset($page_title)) ? $page_title : 'Chat Zone';
@endphp
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="Materialize is a Material Design Admin Template,It's modern, responsive and based on Material Design by Google.">
    <meta name="keywords" content="materialize, admin template, dashboard template, flat admin template, responsive admin template, eCommerce dashboard, analytic dashboard">
    <meta name="author" content="ThemeSelect">
    <title>{{'Chat Zone - '.$pageTitle}}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-id" content="{{ auth()->user()->id ?? "" }}">
    <meta name="user-avatar" content="{{ auth()->check() ? (auth()->user()->avatar == 'uploads/image/avatar_default.png' ? asset(auth()->user()->avatar) : asset('storage/'.auth()->user()->avatar)) : '' }}">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{asset('uploads/logo/icon-logo.png')}}" />
    <link rel="apple-touch-icon" sizes="57x57" href="{{asset('uploads/favicon/apple-icon-57x57.png')}}" />
    <link rel="apple-touch-icon" sizes="72x72" href="{{asset('uploads/favicon/apple-icon-72x72.png')}}" />
    <link rel="apple-touch-icon" sizes="76x76" href="{{asset('uploads/favicon/apple-icon-76x76.png')}}" />
    <link rel="apple-touch-icon" sizes="114x114" href="{{asset('uploads/favicon/apple-icon-114x114.png')}}" />
    <link rel="apple-touch-icon" sizes="120x120" href="{{asset('uploads/favicon/apple-icon-120x120.png')}}" />
    <link rel="apple-touch-icon" sizes="144x144" href="{{asset('uploads/favicon/apple-icon-144x144.png')}}" />
    <link rel="apple-touch-icon" sizes="152x152" href="{{asset('uploads/favicon/apple-icon-152x152.png')}}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{asset('uploads/favicon/apple-icon-180x180.png')}}" />

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- BEGIN: VENDOR CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('template/body/vendors/vendors.min.css')}}">
    <!-- END: VENDOR CSS-->
    <!-- BEGIN: Page Level CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('template/body/css/horizontal-menu-template/materialize.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('template/body/css/horizontal-menu-template/style.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('template/body/css/layouts/style-horizontal.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('template/body/css/pages/user-profile-page.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('template/body/css/pages/app-chat.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('template/body/css/pages/page-account-settings.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('template/body/css/pages/newsfeed.css')}}">
    <!-- END: Page Level CSS-->
    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('template/body/css/custom/custom.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('template/body/css/custom/ai-avatar.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('template/body/css/custom/post-images.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('template/body/css/custom/image-gallery-modal.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('template/body/css/custom/notifications.css')}}">
    <!-- END: Custom CSS-->
    
    <!-- BEGIN: Page Specific CSS-->
    @stack('css')
    <!-- END: Page Specific CSS-->
</head>
