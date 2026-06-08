<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SMARTFEE PRO') - {{ config('app.name', 'SmartFee Pro') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <style>
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideIn { from { opacity: 0; transform: translateX(-20px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes countUp { from { opacity: 0; transform: scale(0.5); } to { opacity: 1; transform: scale(1); } }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }
        @keyframes shimmer { 0% { background-position: -200% 0; } 100% { background-position: 200% 0; } }
        .animate-fade-in { animation: fadeIn 0.6s ease-out forwards; }
        .animate-slide-in { animation: slideIn 0.5s ease-out forwards; }
        .animate-count-up { animation: countUp 0.4s ease-out forwards; }
        .animate-pulse-slow { animation: pulse 3s ease-in-out infinite; }
        .glass-card { background: rgba(255,255,255,0.7); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); }
        .dark .glass-card { background: rgba(15,23,42,0.7); }
        .sidebar-gradient { background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #3730a3 100%); }
        .dark .sidebar-gradient { background: linear-gradient(135deg, #0f0f1a 0%, #1a1a3a 50%, #1e1e4a 100%); }
        .card-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 40px -10px rgba(0,0,0,0.15); }
        .scrollbar-thin::-webkit-scrollbar { width: 4px; }
        .scrollbar-thin::-webkit-scrollbar-track { background: transparent; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .dark .scrollbar-thin::-webkit-scrollbar-thumb { background: #475569; }
        .notification-dot { animation: pulse 2s infinite; }
        .sidebar-link { transition: all 0.2s ease; position: relative; }
        .sidebar-link::before { content: ''; position: absolute; left: 0; top: 50%; transform: translateY(-50%); width: 3px; height: 0; background: #818cf8; border-radius: 0 3px 3px 0; transition: height 0.2s ease; }
        .sidebar-link:hover::before, .sidebar-link.active::before { height: 60%; }
        .sidebar-link.active { background: rgba(129,140,248,0.15); color: #818cf8; }
        .stat-card { transition: all 0.3s ease; }
        .stat-card:hover { transform: scale(1.02); }
        .gradient-text { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .toast-enter { animation: slideIn 0.3s ease-out, fadeIn 0.3s ease-out; }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50 dark:bg-gray-950 text-gray-900 dark:text-gray-100" x-data="{ notificationsOpen: false }" :class="{ 'overflow-hidden': notificationsOpen }">

    <!-- Sidebar Overlay (mobile) -->
    <div class="fixed inset-0 bg-black/50 z-20 lg:hidden" x-show="$store.sidebar.isOpen" x-cloak @click="$store.sidebar.close()" x-transition:enter="transition-opacity duration-300" x-transition:leave="transition-opacity duration-200"></div>

    <!-- Sidebar -->
    <aside class="fixed top-0 left-0 z-30 h-screen sidebar-gradient text-white transition-all duration-300 flex flex-col"
           :class="$store.sidebar.isOpen ? 'w-64 translate-x-0' : '-translate-x-full lg:w-20 lg:translate-x-0'">

        <!-- Logo -->
        <div class="flex items-center h-16 px-6 border-b border-white/10 shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center shadow-lg shadow-indigo-500/30">
                    <i class="fas fa-graduation-cap text-white text-lg"></i>
                </div>
                <div x-show="$store.sidebar.isOpen" x-cloak class="transition-opacity duration-300">
                    <h1 class="font-bold text-lg leading-tight">SMARTFEE</h1>
                    <p class="text-[10px] text-indigo-300 tracking-widest uppercase">Pro</p>
                </div>
            </div>
            <button @click="$store.sidebar.toggle()" class="ml-auto lg:block hidden text-white/60 hover:text-white transition-colors">
                <i class="fas fa-chevron-left" :class="$store.sidebar.isOpen ? '' : 'rotate-180'"></i>
            </button>
        </div>

        <!-- Sidebar Toggle (mobile) -->
        <button @click="$store.sidebar.close()" class="lg:hidden absolute top-4 right-4 text-white/60 hover:text-white">
            <i class="fas fa-times text-xl"></i>
        </button>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto scrollbar-thin px-3 py-4 space-y-1">
            <x-nav-item href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')" icon="fa-chart-pie" label="Dashboard" />

            <p class="px-3 text-[10px] uppercase tracking-widest text-indigo-300/60 font-semibold mt-6 mb-2" x-show="$store.sidebar.isOpen">Management</p>
            <x-nav-item href="{{ route('students.index') }}" :active="request()->routeIs('students.*')" icon="fa-user-graduate" label="Students" />
            <x-nav-item href="{{ route('fees.index') }}" :active="request()->routeIs('fees.*') || request()->routeIs('fee-categories.*')" icon="fa-coins" label="Fee Structure" />
            <x-nav-item href="{{ route('payments.index') }}" :active="request()->routeIs('payments.*')" icon="fa-credit-card" label="Payments" />
            <x-nav-item href="{{ route('payments.verify') }}" :active="request()->routeIs('payments.verify')" icon="fa-qrcode" label="Verify Receipt" />

            <p class="px-3 text-[10px] uppercase tracking-widest text-indigo-300/60 font-semibold mt-6 mb-2" x-show="$store.sidebar.isOpen">Reports</p>
            <x-nav-item href="{{ route('reports.index') }}" :active="request()->routeIs('reports.*')" icon="fa-chart-bar" label="Reports" />
            <x-nav-item href="{{ route('notifications.index') }}" :active="request()->routeIs('notifications.*')" icon="fa-bell" label="Notifications" :badge="\App\Models\Notification::unread()->count()" />

            <p class="px-3 text-[10px] uppercase tracking-widest text-indigo-300/60 font-semibold mt-6 mb-2" x-show="$store.sidebar.isOpen">System</p>
            <x-nav-item href="{{ route('activity-logs.index') }}" :active="request()->routeIs('activity-logs.*')" icon="fa-history" label="Activity Logs" />
            <x-nav-item href="{{ route('settings.index') }}" :active="request()->routeIs('settings.*')" icon="fa-cog" label="Settings" />
        </nav>

        <!-- User info in sidebar -->
        <div class="px-4 py-4 border-t border-white/10 shrink-0" x-show="$store.sidebar.isOpen">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-sm font-bold shadow-md">
                    {{ substr(auth()->user()->name, 0, 2) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-indigo-300/70 uppercase tracking-wider">{{ auth()->user()->role }}</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="transition-all duration-300 min-h-screen" :class="$store.sidebar.isOpen ? 'lg:ml-64' : 'lg:ml-20'">

        <!-- Top Navbar -->
        <header class="sticky top-0 z-10 bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl border-b border-gray-200 dark:border-gray-800">
            <div class="flex items-center justify-between h-16 px-4 lg:px-8">
                <div class="flex items-center gap-4">
                    <button @click="$store.sidebar.toggle()" class="lg:hidden text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-white">@yield('page-title', 'Dashboard')</h2>
                </div>

                <div class="flex items-center gap-3">
                    <!-- Dark Mode Toggle -->
                    <button @click="darkMode = !darkMode" class="w-9 h-9 rounded-lg bg-gray-100 dark:bg-gray-800 flex items-center justify-center text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                        <i class="fas fa-moon" x-show="!darkMode"></i>
                        <i class="fas fa-sun" x-show="darkMode" x-cloak></i>
                    </button>

                    <!-- Notifications -->
                    <div class="relative" @click.outside="notificationsOpen = false">
                        <button @click="notificationsOpen = !notificationsOpen" class="w-9 h-9 rounded-lg bg-gray-100 dark:bg-gray-800 flex items-center justify-center text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors relative">
                            <i class="fas fa-bell"></i>
                            <span x-data="{ count: {{ \App\Models\Notification::unread()->count() }} }"
                                  x-show="count > 0"
                                  class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center notification-dot"
                                  x-text="count">
                            </span>
                        </button>

                        <!-- Notification Dropdown -->
                        <div x-show="notificationsOpen" x-cloak
                             @click.away="notificationsOpen = false"
                             class="absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100">
                            <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                                <h3 class="font-semibold text-sm">Notifications</h3>
                                <a href="{{ route('notifications.mark-all-read') }}" class="text-xs text-indigo-600 dark:text-indigo-400 hover:underline">Mark all read</a>
                            </div>
                            <div class="max-h-72 overflow-y-auto">
                                @forelse(\App\Models\Notification::latest()->take(5)->get() as $notif)
                                    <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors {{ !$notif->is_read ? 'bg-indigo-50/50 dark:bg-indigo-900/10' : '' }}">
                                        <div class="flex items-start gap-3">
                                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs shrink-0 mt-0.5
                                                {{ $notif->type === 'danger' ? 'bg-red-500' : ($notif->type === 'warning' ? 'bg-yellow-500' : ($notif->type === 'success' ? 'bg-emerald-500' : 'bg-indigo-500')) }}">
                                                <i class="fas {{ $notif->type === 'danger' ? 'fa-exclamation' : ($notif->type === 'warning' ? 'fa-clock' : ($notif->type === 'success' ? 'fa-check' : 'fa-info')) }}"></i>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium {{ !$notif->is_read ? 'text-gray-900 dark:text-white' : 'text-gray-600 dark:text-gray-400' }}">{{ $notif->title }}</p>
                                                <p class="text-xs text-gray-500 mt-0.5 line-clamp-2">{{ $notif->message }}</p>
                                                <p class="text-[10px] text-gray-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="px-4 py-8 text-center text-gray-500">
                                        <i class="fas fa-bell-slash text-3xl mb-2 text-gray-300 dark:text-gray-600"></i>
                                        <p class="text-sm">No notifications yet</p>
                                    </div>
                                @endforelse
                            </div>
                            <div class="p-3 text-center border-t border-gray-200 dark:border-gray-700">
                                <a href="{{ route('notifications.index') }}" class="text-xs text-indigo-600 dark:text-indigo-400 hover:underline font-medium">View all notifications</a>
                            </div>
                        </div>
                    </div>

                    <!-- Profile -->
                    <div class="flex items-center gap-3 pl-3 border-l border-gray-200 dark:border-gray-700">
                        <div class="hidden sm:block text-right">
                            <p class="text-sm font-medium text-gray-800 dark:text-white leading-tight">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] text-gray-500 uppercase tracking-wider">{{ auth()->user()->role }}</p>
                        </div>
                        <div class="relative" x-data="{ profileOpen: false }">
                            <button @click="profileOpen = !profileOpen" class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-sm font-bold shadow-md hover:shadow-lg transition-shadow">
                                {{ substr(auth()->user()->name, 0, 2) }}
                            </button>
                            <div x-show="profileOpen" x-cloak @click.away="profileOpen = false"
                                 class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-gray-200 dark:border-gray-700 py-1 overflow-hidden"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95">
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                    <i class="fas fa-user-circle w-4 text-indigo-500"></i>
                                    Profile
                                </a>
                                <a href="{{ route('settings.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                    <i class="fas fa-cog w-4 text-indigo-500"></i>
                                    Settings
                                </a>
                                <hr class="my-1 border-gray-200 dark:border-gray-700">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex items-center gap-3 w-full px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                        <i class="fas fa-sign-out-alt w-4"></i>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-4 lg:p-8">
            <!-- Flash Messages -->
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                     class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-xl flex items-center gap-3 toast-enter">
                    <i class="fas fa-check-circle text-emerald-600 dark:text-emerald-400"></i>
                    <span class="text-sm text-emerald-800 dark:text-emerald-200">{{ session('success') }}</span>
                    <button @click="show = false" class="ml-auto text-emerald-600 dark:text-emerald-400 hover:text-emerald-800"><i class="fas fa-times"></i></button>
                </div>
            @endif
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                     class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl flex items-center gap-3 toast-enter">
                    <i class="fas fa-exclamation-circle text-red-600 dark:text-red-400"></i>
                    <span class="text-sm text-red-800 dark:text-red-200">{{ session('error') }}</span>
                    <button @click="show = false" class="ml-auto text-red-600 dark:text-red-400 hover:text-red-800"><i class="fas fa-times"></i></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
