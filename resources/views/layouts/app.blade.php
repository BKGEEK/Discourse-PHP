<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Discourse PHP'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="antialiased">
    <div class="app">
        <x-header />

        <div class="app-container">
            <x-sidebar />
            <main class="main-content">
                @if (session('status'))
                    <div class="flash flash--success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="flash flash--danger" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>

    </div>
    @auth
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const bell = document.getElementById('notificationBell');
        const count = document.getElementById('notificationCount');
        if (!bell || !count) return;
        function updateCount() {
            fetch('{{ route("notifications.unread-count") }}')
                .then(r => r.json())
                .then(d => {
                    if (d.count > 0) {
                        count.textContent = d.count > 99 ? '99+' : d.count;
                        count.hidden = false;
                    } else {
                        count.hidden = true;
                    }
                }).catch(() => {});
        }
        updateCount();
        setInterval(updateCount, 30000);
    });
    </script>
    @endauth
    @stack('scripts')
</body>
</html>