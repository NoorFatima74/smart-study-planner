<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NomaEd')</title>
<meta name="description" content="@yield('description', 'Log in to NomaEd, the AI study planner for students.')">
<meta name="robots" content="@yield('robots', 'index,follow')">
<link rel="canonical" href="{{ url()->current() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-body">

    <div class="auth-card">
       <img src="{{ asset('images/logo.png') }}" alt="NomaEd" class="logo-img">
        @yield('content')
    </div>

</body>
</html>