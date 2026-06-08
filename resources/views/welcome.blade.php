<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SMARTFEE PRO — Intelligent School Fee Management</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:300,400,500,600,700,800,900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Figtree', sans-serif; overflow-x: hidden; }
        
        .hero-gradient {
            background: linear-gradient(135deg, #0f0c29 0%, #1a1a4e 30%, #24243e 60%, #1a1a3e 100%);
            position: relative;
        }
        .hero-gradient::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 20% 30%, rgba(99,102,241,0.15) 0%, transparent 50%),
                        radial-gradient(circle at 80% 70%, rgba(139,92,246,0.1) 0%, transparent 50%);
            pointer-events: none;
        }
        .floating-shapes {
            position: absolute;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
        }
        .shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
            animation: float 20s infinite ease-in-out;
        }
        .shape:nth-child(1) { width: 300px; height: 300px; background: #6366f1; top: -50px; left: -80px; animation-delay: 0s; }
        .shape:nth-child(2) { width: 200px; height: 200px; background: #8b5cf6; top: 40%; right: -60px; animation-delay: -5s; }
        .shape:nth-child(3) { width: 150px; height: 150px; background: #06b6d4; bottom: 10%; left: 20%; animation-delay: -10s; }
        .shape:nth-child(4) { width: 250px; height: 250px; background: #f59e0b; top: 20%; left: 50%; animation-delay: -15s; }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            33% { transform: translateY(-30px) rotate(120deg); }
            66% { transform: translateY(20px) rotate(240deg); }
        }
        .feature-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
        }
        .glow-line {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(99,102,241,0.5), transparent);
        }
        .stats-number {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        .animate-fade-up-delay-1 { animation-delay: 0.2s; opacity: 0; }
        .animate-fade-up-delay-2 { animation-delay: 0.4s; opacity: 0; }
        .animate-fade-up-delay-3 { animation-delay: 0.6s; opacity: 0; }
        .animate-fade-up-delay-4 { animation-delay: 0.8s; opacity: 0; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-xl border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/20">
                        <i class="fas fa-graduation-cap text-white text-lg"></i>
                    </div>
                    <div>
                        <span class="font-bold text-lg text-gray-900">SMARTFEE</span>
                        <span class="font-bold text-lg text-indigo-600">PRO</span>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="px-5 py-2.5 text-sm font-semibold text-gray-700 hover:text-indigo-600 transition-colors">Sign In</a>
                    <a href="{{ route('login') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-indigo-600 to-indigo-500 rounded-xl hover:from-indigo-700 hover:to-indigo-600 transition-all duration-200 shadow-lg shadow-indigo-200">
                        Get Started
                        <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient min-h-screen flex items-center relative overflow-hidden pt-16">
        <div class="floating-shapes">
            <div class="shape"></div>
            <div class="shape"></div>
            <div class="shape"></div>
            <div class="shape"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-300 text-sm font-medium mb-6 animate-fade-up">
                        <i class="fas fa-sparkles text-xs"></i>
                        Next-Gen School Fee Management
                    </div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight mb-6 animate-fade-up animate-fade-up-delay-1">
                        Transform School<br>
                        <span class="bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">Fee Management</span>
                        <br>With Intelligence
                    </h1>
                    <p class="text-lg text-indigo-200/80 max-w-lg mb-8 animate-fade-up animate-fade-up-delay-2">
                        SMARTFEE PRO revolutionizes how schools manage fees with smart analytics, 
                        automated receipts, real-time tracking, and beautiful dashboards.
                    </p>
                    <div class="flex flex-wrap gap-4 animate-fade-up animate-fade-up-delay-3">
                        <a href="{{ route('login') }}" class="px-8 py-4 bg-gradient-to-r from-indigo-600 to-indigo-500 text-white rounded-2xl font-bold text-lg hover:from-indigo-700 hover:to-indigo-600 transition-all duration-200 shadow-2xl shadow-indigo-500/30 hover:shadow-indigo-500/40">
                            Launch Dashboard
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                        <a href="#features" class="px-8 py-4 bg-white/10 backdrop-blur-sm text-white rounded-2xl font-semibold text-lg border border-white/10 hover:bg-white/20 transition-all duration-200">
                            Explore Features
                            <i class="fas fa-chevron-down ml-2 text-xs"></i>
                        </a>
                    </div>
                    <div class="flex items-center gap-8 mt-10 animate-fade-up animate-fade-up-delay-4">
                        <div class="flex -space-x-2">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 border-2 border-white flex items-center justify-center text-white text-xs font-bold">JM</div>
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-emerald-400 to-teal-500 border-2 border-white flex items-center justify-center text-white text-xs font-bold">AU</div>
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 border-2 border-white flex items-center justify-center text-white text-xs font-bold">PH</div>
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-400 to-rose-500 border-2 border-white flex items-center justify-center text-white text-xs font-bold">+5</div>
                        </div>
                        <div>
                            <p class="text-white font-semibold">Trusted by</p>
                            <p class="text-indigo-300 text-sm">500+ Schools Nationwide</p>
                        </div>
                    </div>
                </div>
                <div class="hidden lg:block animate-fade-up animate-fade-up-delay-2">
                    <div class="relative">
                        <div class="absolute -inset-4 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-3xl blur-2xl opacity-30"></div>
                        <div class="relative bg-white/5 backdrop-blur-sm rounded-2xl border border-white/10 p-8">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                                    <p class="text-indigo-300 text-xs font-medium uppercase tracking-wider">Total Collected</p>
                                    <p class="text-white text-2xl font-bold mt-1">RWF 4.2M</p>
                                    <div class="mt-2 w-full h-1.5 bg-white/10 rounded-full overflow-hidden">
                                        <div class="h-full bg-gradient-to-r from-emerald-400 to-emerald-300 rounded-full" style="width: 78%"></div>
                                    </div>
                                </div>
                                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                                    <p class="text-indigo-300 text-xs font-medium uppercase tracking-wider">Students</p>
                                    <p class="text-white text-2xl font-bold mt-1">1,247</p>
                                    <div class="flex items-center gap-1 mt-2">
                                        <i class="fas fa-arrow-up text-emerald-400 text-xs"></i>
                                        <span class="text-emerald-400 text-xs font-medium">+12%</span>
                                    </div>
                                </div>
                                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                                    <p class="text-indigo-300 text-xs font-medium uppercase tracking-wider">Collection Rate</p>
                                    <p class="text-white text-2xl font-bold mt-1">85.3%</p>
                                    <div class="mt-2 w-full h-1.5 bg-white/10 rounded-full overflow-hidden">
                                        <div class="h-full bg-gradient-to-r from-indigo-400 to-purple-300 rounded-full" style="width: 85%"></div>
                                    </div>
                                </div>
                                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                                    <p class="text-indigo-300 text-xs font-medium uppercase tracking-wider">Pending</p>
                                    <p class="text-white text-2xl font-bold mt-1">RWF 890K</p>
                                    <div class="flex items-center gap-1 mt-2">
                                        <i class="fas fa-arrow-down text-amber-400 text-xs"></i>
                                        <span class="text-amber-400 text-xs font-medium">-5%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-indigo-100 text-indigo-700 text-sm font-medium mb-4">
                    <i class="fas fa-star text-xs"></i>
                    Powerful Features
                </span>
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Everything You Need To<br>Manage School Fees</h2>
                <p class="text-lg text-gray-500 max-w-2xl mx-auto">From smart analytics to automated receipts — SMARTFEE PRO provides all the tools to streamline your school's financial management.</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="feature-card bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-indigo-500 to-indigo-600 flex items-center justify-center mb-6 shadow-lg shadow-indigo-200">
                        <i class="fas fa-chart-pie text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Smart Analytics</h3>
                    <p class="text-gray-500 leading-relaxed">Real-time dashboards with AI-powered insights, revenue trends, and class performance metrics.</p>
                </div>
                <div class="feature-card bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center mb-6 shadow-lg shadow-emerald-200">
                        <i class="fas fa-file-invoice text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Auto Receipts</h3>
                    <p class="text-gray-500 leading-relaxed">Generate professional PDF receipts with QR codes for instant payment verification.</p>
                </div>
                <div class="feature-card bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center mb-6 shadow-lg shadow-purple-200">
                        <i class="fas fa-bolt text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Instant Search</h3>
                    <p class="text-gray-500 leading-relaxed">AJAX-powered instant search across students, receipts, and payments with smart filters.</p>
                </div>
                <div class="feature-card bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-amber-500 to-amber-600 flex items-center justify-center mb-6 shadow-lg shadow-amber-200">
                        <i class="fas fa-credit-card text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Multiple Payments</h3>
                    <p class="text-gray-500 leading-relaxed">Support for Cash, Mobile Money, and Bank transfers with automatic balance tracking.</p>
                </div>
                <div class="feature-card bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-cyan-500 to-cyan-600 flex items-center justify-center mb-6 shadow-lg shadow-cyan-200">
                        <i class="fas fa-file-export text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Rich Reports</h3>
                    <p class="text-gray-500 leading-relaxed">Export financial reports to PDF and Excel with interactive filtering and date ranges.</p>
                </div>
                <div class="feature-card bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-rose-500 to-rose-600 flex items-center justify-center mb-6 shadow-lg shadow-rose-200">
                        <i class="fas fa-shield-alt text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Secure & Safe</h3>
                    <p class="text-gray-500 leading-relaxed">Role-based access, account lock protection, activity logs, and encrypted data storage.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <div class="text-center">
                    <p class="stats-number text-5xl font-extrabold" data-target="500" data-counter>0</p>
                    <p class="text-gray-500 font-medium mt-2">Schools Active</p>
                    <div class="w-12 h-1 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-full mx-auto mt-4"></div>
                </div>
                <div class="text-center">
                    <p class="stats-number text-5xl font-extrabold" data-target="50000" data-counter>0</p>
                    <p class="text-gray-500 font-medium mt-2">Students Managed</p>
                    <div class="w-12 h-1 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-full mx-auto mt-4"></div>
                </div>
                <div class="text-center">
                    <p class="stats-number text-5xl font-extrabold" data-target="1000000000" data-counter>0</p>
                    <p class="text-gray-500 font-medium mt-2">Fees Processed (RWF)</p>
                    <div class="w-12 h-1 bg-gradient-to-r from-amber-500 to-orange-500 rounded-full mx-auto mt-4"></div>
                </div>
                <div class="text-center">
                    <p class="stats-number text-5xl font-extrabold" data-target="99" data-counter>0</p>
                    <p class="text-gray-500 font-medium mt-2">Uptime %</p>
                    <div class="w-12 h-1 bg-gradient-to-r from-rose-500 to-pink-500 rounded-full mx-auto mt-4"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-900 via-indigo-800 to-purple-900"></div>
        <div class="absolute inset-0">
            <div class="absolute top-10 left-10 w-72 h-72 bg-indigo-500/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-10 right-10 w-96 h-96 bg-purple-500/20 rounded-full blur-3xl"></div>
        </div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <h2 class="text-4xl font-extrabold text-white mb-6">Ready to Transform Your<br>School Fee Management?</h2>
            <p class="text-xl text-indigo-200/80 mb-10 max-w-2xl mx-auto">Join 500+ schools already using SMARTFEE PRO to simplify fee collection, reduce paperwork, and gain valuable insights.</p>
            <a href="{{ route('login') }}" class="inline-flex items-center gap-3 px-8 py-4 bg-white text-indigo-700 rounded-2xl font-bold text-lg hover:bg-indigo-50 transition-all duration-200 shadow-2xl">
                Get Started Now
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-950 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                        <i class="fas fa-graduation-cap text-white text-sm"></i>
                    </div>
                    <span class="text-white font-bold">SMARTFEE PRO</span>
                </div>
                <p class="text-gray-500 text-sm">&copy; {{ date('Y') }} SMARTFEE PRO. All rights reserved. Built with care for Huye District.</p>
                <div class="flex items-center gap-4">
                    <a href="#" class="text-gray-500 hover:text-indigo-400 transition-colors"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-gray-500 hover:text-indigo-400 transition-colors"><i class="fab fa-linkedin"></i></a>
                    <a href="#" class="text-gray-500 hover:text-indigo-400 transition-colors"><i class="fab fa-github"></i></a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
