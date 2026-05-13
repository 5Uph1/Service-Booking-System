<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Lumina Admin</title>
    <!-- Tambahkan library icon dan font -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-background text-on-surface font-body selection:bg-secondary-container">

    <!-- Navigation -->
    <nav class="sticky top-0 z-50 bg-background/80 backdrop-blur-md border-b border-outline-variant/30">
        <div class="max-w-container-max mx-auto px-margin h-20 flex items-center justify-between">
            <!-- Logo Area -->
            <div class="flex items-center gap-8">
                <a href="{{ route('admin.bookings.index') }}"
                    class="font-display text-h3 tracking-tighter text-on-surface">
                    Celestia<span class="text-secondary italic">Admin</span>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-6 border-l border-outline-variant/50 pl-8">
                    <a href="{{ route('admin.bookings.index') }}"
                        class="font-label text-label uppercase tracking-widest {{ request()->routeIs('admin.bookings.*') ? 'text-secondary' : 'text-on-surface-variant hover:text-secondary' }} transition-colors">
                        Bookings
                    </a>
                </div>
            </div>

            <!-- Profile & Logout -->
            <div class="flex items-center gap-4">
                <div class="hidden sm:block text-right">
                    <p class="font-label text-[10px] uppercase text-on-surface-variant leading-none">Logged in as</p>
                    <p class="font-medium text-body-sm italic">Studio Manager</p>
                </div>
                <div
                    class="h-10 w-10 bg-secondary-container text-on-secondary-container rounded-full flex items-center justify-center font-display">
                    A
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Simple Footer -->
    <footer class="bg-surface-container-lowest border-t border-outline-variant/20 py-12 mt-20">
        <div class="max-w-container-max mx-auto px-margin flex flex-col md:flex-row justify-between items-center gap-6">
            <p class="font-body-sm text-on-surface-variant italic">
                &copy; {{ date('Y') }} Celestia Studio Management System.
            </p>
            <div class="flex gap-8">
                <a href="/"
                    class="font-label text-[11px] uppercase tracking-widest text-on-surface-variant hover:text-secondary transition-colors">Main
                    Website</a>
            </div>
        </div>
    </footer>

</body>

</html>