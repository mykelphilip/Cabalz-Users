<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cabalz Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="bg-gray-100 font-sans antialiased">

<div x-data="{ open: false }" class="flex min-h-screen">

    <!-- MOBILE OVERLAY -->
    <div
        x-show="open"
        x-cloak
        @click="open = false"
        class="fixed inset-0 bg-black/40 z-40 lg:hidden"
    ></div>

    <!-- SIDEBAR -->
    <aside
        :class="open ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed lg:static z-50 w-72 bg-gradient-to-b from-blue-700 to-blue-900 text-white min-h-screen p-6 shadow-2xl transform transition-transform duration-300 ease-in-out"
    >

        <!-- LOGO -->
        <h2 class="text-3xl font-bold mb-10 tracking-wide">
            Cabalz Fi
        </h2>

        <nav class="space-y-2">

            @php
                $active = 'bg-white/15 border-l-4 border-white';
            @endphp

            <a href="/dashboard"
               class="flex items-center space-x-3 px-4 py-3 rounded-lg transition hover:bg-white/10
               {{ request()->is('dashboard') ? $active : '' }}">
                <span>🏠</span><span>Dashboard</span>
            </a>

            <a href="/revenue"
               class="flex items-center space-x-3 px-4 py-3 rounded-lg transition hover:bg-white/10
               {{ request()->is('revenue') ? $active : '' }}">
                📊 <span>Revenue</span>
            </a>

            <a href="/treasury"
               class="flex items-center space-x-3 px-4 py-3 rounded-lg transition hover:bg-white/10
               {{ request()->is('treasury') ? $active : '' }}">
                🏦 <span>Treasury</span>
            </a>

            <a href="/cards"
               class="flex items-center space-x-3 px-4 py-3 rounded-lg transition hover:bg-white/10
               {{ request()->is('cards') ? $active : '' }}">
                💳 <span>Cards</span>
            </a>

            <a href="/profile"
               class="flex items-center space-x-3 px-4 py-3 rounded-lg transition hover:bg-white/10
               {{ request()->is('profile') ? $active : '' }}">
                👤 <span>Profile</span>
            </a>

        </nav>

    </aside>

    <!-- MAIN AREA -->
    <div class="flex-1 flex flex-col lg:ml-100">

        <!-- NAVBAR -->
        <nav class="bg-white/70 backdrop-blur-md shadow-sm px-4 sm:px-6 py-4 flex justify-between items-center sticky top-0 z-30">

            <!-- MOBILE MENU BUTTON -->
            <button @click="open = true" class="lg:hidden text-2xl">
                ☰
            </button>

            <div>
                <h2 class="text-lg sm:text-2xl font-bold text-gray-800">
                    Welcome, {{ auth()->user()->name }} 👋
                </h2>
                <p class="text-gray-500 text-sm hidden sm:block">
                    Here’s your financial overview
                </p>
            </div>

            <div class="flex items-center space-x-3 sm:space-x-5">

            <!-- SUPPORT -->
            <a href="/support"
            class="relative p-2 rounded-full hover:bg-gray-200 transition group">

            👤
                <span class="absolute -bottom-8 left-1/2 -translate-x-1/2 text-xs bg-black text-white px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition whitespace-nowrap">
                    Support
                </span>
            </a>

            <!-- NOTIFICATIONS -->
            <div x-data="{ open: false }" class="relative">

                <button @click="open = !open"
                        class="relative p-2 rounded-full hover:bg-gray-200 transition">

                    🔔

                    <!-- badge -->
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] px-1.5 rounded-full animate-pulse">
                        3
                    </span>

                </button>

        <!-- DROPDOWN -->
        <div x-show="open"
             x-cloak
             @click.away="open = false"
             x-transition
             class="absolute right-0 mt-3 w-80 bg-white rounded-2xl shadow-xl border z-50 overflow-hidden">

            <!-- HEADER -->
            <div class="px-4 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                <p class="text-sm font-semibold">Notifications</p>
                <p class="text-xs text-blue-100">Latest updates</p>
            </div>

            <!-- ITEMS -->
            <div class="max-h-64 overflow-y-auto">

                <a href="#"
                   class="flex items-start space-x-3 px-4 py-3 hover:bg-gray-50 transition border-b">
                    <span class="text-blue-500">💰</span>
                    <div>
                        <p class="text-sm font-medium">Deposit Successful</p>
                        <p class="text-xs text-gray-500">Your wallet has been credited</p>
                    </div>
                </a>

                <a href="#"
                   class="flex items-start space-x-3 px-4 py-3 hover:bg-gray-50 transition border-b">
                    <span class="text-yellow-500">⚠️</span>
                    <div>
                        <p class="text-sm font-medium">Security Alert</p>
                        <p class="text-xs text-gray-500">New login detected</p>
                    </div>
                </a>

                <a href="#"
                   class="flex items-start space-x-3 px-4 py-3 hover:bg-gray-50 transition">
                    <span class="text-green-500">📈</span>
                    <div>
                        <p class="text-sm font-medium">Revenue Update</p>
                        <p class="text-xs text-gray-500">Monthly report is ready</p>
                    </div>
                </a>

            </div>

            <div class="text-center p-2 border-t">
                <a href="/notifications" class="text-sm text-blue-600 hover:underline">
                    View all
                </a>
            </div>

        </div>
    </div>

    <!-- PROFILE DROPDOWN (KEEP YOUR EXISTING ONE) -->
    <div x-data="{ open: false }" class="relative">

        <button @click="open = !open"
            class="flex items-center space-x-2 focus:outline-none group">

            <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                 class="w-10 h-10 rounded-full border-2 border-blue-500 object-cover group-hover:scale-105 transition">

        </button>

        <div x-show="open"
             x-cloak
             @click.away="open = false"
             class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl border z-50 overflow-hidden">

            <!-- USER INFO -->
            <div class="px-4 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                <p class="text-sm font-semibold">{{ auth()->user()->name }}</p>
                <p class="text-xs text-blue-100 truncate">{{ auth()->user()->email }}</p>
            </div>

            <div class="py-2 text-sm text-gray-700">

                <a href="/profile"
                   class="flex items-center space-x-2 px-4 py-2 hover:bg-gray-100">
                    👤 <span>Profile</span>
                </a>

                <a href="/dashboard"
                   class="flex items-center space-x-2 px-4 py-2 hover:bg-gray-100">
                    🏠 <span>Dashboard</span>
                </a>

                <a href="/settings"
                   class="flex items-center space-x-2 px-4 py-2 hover:bg-gray-100">
                    ⚙️ <span>Settings</span>
                </a>

            </div>

            <div class="border-t"></div>

            <form method="POST" action="/logout">
                @csrf
                <button class="w-full text-left px-4 py-3 text-red-500 hover:bg-red-50 flex items-center space-x-2">
                    🚪 <span>Logout</span>
                </button>
            </form>

        </div>
    </div>

    </div>

   

        </nav>
`
        <!-- PAGE CONTENT -->
        <main class="p-4 sm:p-6 animate-fade-in">
            @yield('content')
        </main>

    </div>

</div>

<!-- SIMPLE ANIMATION -->
<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
    animation: fadeIn 0.4s ease-out;
}
</style>

</body>
</html>