<!DOCTYPE html>
<html lang="vi" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chat Mini Zone - Newsfeed</title>
    
    <!-- Tailwind CSS sẽ được load từ compiled CSS -->
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
</head>
<body class="h-full bg-background-light dark:bg-background-dark">
    @yield('content')
    
    @stack('js')
</body>
</html>