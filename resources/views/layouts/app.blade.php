<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Handesk') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/all.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="{{ asset('css/modern-shell.css') }}?v={{ filemtime(public_path('css/modern-shell.css')) }}" rel="stylesheet">

    <script>
        (function () {
            var theme = localStorage.getItem('handesk-theme') || 'light';
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
</head>
<body>
    <script>
        if (localStorage.getItem('handesk-sidebar-collapsed') === '1') {
            document.body.classList.add('sidebar-collapsed');
        }
    </script>

    <div id="app" class="hd-shell">
        <div id="popup" class="popup">
            <div id="popupContent"></div>
        </div>

        <div class="hd-sidebar-backdrop" onclick="toggleSidebar(false)"></div>

        @include('layouts.sidebar')

        <div class="hd-main">
            @include('layouts.tinyHeader')

            <main class="content hd-content container-fluid">
                @include('components.errors')
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        function toggleSidebar(force) {
            if (typeof force === 'boolean') {
                document.body.classList.toggle('sidebar-open-mobile', force);
            } else {
                document.body.classList.toggle('sidebar-open-mobile');
            }
        }

        function toggleDesktopSidebar() {
            var collapsed = document.body.classList.toggle('sidebar-collapsed');
            localStorage.setItem('handesk-sidebar-collapsed', collapsed ? '1' : '0');
        }

        function toggleTheme() {
            var current = document.documentElement.getAttribute('data-theme') || 'light';
            var next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            localStorage.setItem('handesk-theme', next);
            var icon = document.getElementById('hd-theme-icon');
            if (icon) {
                icon.className = next === 'dark' ? 'fa fa-sun-o' : 'fa fa-moon-o';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            var theme = document.documentElement.getAttribute('data-theme') || 'light';
            var icon = document.getElementById('hd-theme-icon');
            if (icon) {
                icon.className = theme === 'dark' ? 'fa fa-sun-o' : 'fa fa-moon-o';
            }
        });
    </script>
    @yield('scripts')
    @stack('edit-scripts')
</body>
</html>
