{{--
====================================================================
315 COMP - Web Programming | Mini Project 2: Online Bookstore
College of Engineering & Computer Science - Jazan University
====================================================================
Blade Layout: Master Page (resources/views/layouts/main.blade.php)
====================================================================
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Online Bookstore') - Online Bookstore</title>

    <!-- Main Stylesheet (public/css/style.css) -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- Role-Aware Navigation Bar -->
    @include('partials.nav')

    <!-- Main Content Area -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Shared Footer -->
    <footer class="site-footer">
        <p><strong>Online Bookstore</strong> – 315 COMP: Web Programming Mini Project</p>
        <p>College of Engineering &amp; Computer Science | Jazan University (2026–2027)</p>
    </footer>

    <!-- Main JavaScript File (public/js/main.js) -->
    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
