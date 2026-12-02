<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Sign In' }} - {{ setting('name', 'ALLZONE') }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">

    <!-- Inter Font -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />

    @php
        $manifestPath = public_path('build/manifest.json');
        $buildCss = null;
        $buildJs = null;
        if (file_exists($manifestPath)) {
            $manifestData = json_decode(file_get_contents($manifestPath), true);
            $buildCss = $manifestData['resources/css/app.css']['file'] ?? null;
            $buildJs = $manifestData['resources/js/app.js']['file'] ?? null;
        }
    @endphp

    @if($buildCss)
        <link rel="stylesheet" href="{{ asset('build/' . $buildCss) }}">
    @endif
    @if($buildJs)
        <script type="module" src="{{ asset('build/' . $buildJs) }}"></script>
    @endif

    <!-- Tailwind CSS with ALLZONE Royal Blue Brand System -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#EFF6FF',
                            100: '#DBEAFE',
                            200: '#BFDBFE',
                            300: '#93C5FD',
                            400: '#60A5FA',
                            500: '#2563EB',
                            600: '#0056D2',
                            700: '#0044A8',
                            800: '#1E40AF',
                            900: '#1E3A8A',
                            950: '#172554',
                        }
                    }
                }
            }
        };
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Global SVG Safety Dimensions -->
    <style>
        svg { display: inline-block; vertical-align: middle; }
        svg:not([width]) { max-width: 100%; }
        .w-3 { width: 0.75rem !important; height: 0.75rem !important; }
        .w-3\.5 { width: 0.875rem !important; height: 0.875rem !important; }
        .w-4 { width: 1rem !important; height: 1rem !important; }
        .w-5 { width: 1.25rem !important; height: 1.25rem !important; }
        .w-6 { width: 1.5rem !important; height: 1.5rem !important; }
        .w-7 { width: 1.75rem !important; height: 1.75rem !important; }
        .w-8 { width: 2rem !important; height: 2rem !important; }
        .w-10 { width: 2.5rem !important; height: 2.5rem !important; }
        .w-12 { width: 3rem !important; height: 3rem !important; }
        .w-14 { width: 3.5rem !important; height: 3.5rem !important; }
        .w-16 { width: 4rem !important; height: 4rem !important; }
    </style>

    <!-- Force Clean High-Contrast Blue & White Theme (Matching User Reference Design) -->
    <script>
        document.documentElement.classList.remove('dark');
        try { localStorage.setItem('theme', 'light'); } catch(e) {}
    </script>
</head>
<body 
    class="h-full font-sans antialiased bg-[#F4F7FB] text-slate-800"
    x-data="{
        darkMode: document.documentElement.classList.contains('dark'),
        toggleDarkMode() {
            this.darkMode = !this.darkMode;
            if (this.darkMode) {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            } else {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            }
        }
    }"
>
    @php
        $isAdmin = request()->routeIs('admin.*') || request()->is('admin*');
        $isSeller = request()->routeIs('seller.*') || request()->is('seller*');
        
        if ($isAdmin) {
            $portalLogo = asset('images/allzone-admin-logo.jpg');
            $portalBadge = '🛡️ Enterprise Administration Console';
            $portalTitle = 'Platform Command & Operations';
            $portalDesc = 'Full-scale governance of merchants, catalog moderation, settlements, and Shiprocket logistics.';
            $portalFeatures = [
                ['icon' => '⚡', 'title' => 'Real-Time Telemetry', 'desc' => 'Live sales, order velocity & seller metrics'],
                ['icon' => '📦', 'title' => 'Shiprocket Logistics Hub', 'desc' => 'AWB creation, dispatch queues & tracking'],
                ['icon' => '🔒', 'title' => 'Bank-Grade Security', 'desc' => 'Role-based access with cryptographic audit trails']
            ];
        } elseif ($isSeller) {
            $portalLogo = asset('images/allzone-seller-logo.jpg');
            $portalBadge = '🏪 Merchant & Brand Studio';
            $portalTitle = 'Grow Your E-Commerce Business';
            $portalDesc = 'Manage product catalogs, track orders, request instant courier pickups, and review weekly automated payouts.';
            $portalFeatures = [
                ['icon' => '🚀', 'title' => '0% Listing Friction', 'desc' => 'Publish products with instant catalog tools'],
                ['icon' => '🚚', 'title' => 'Automated Shiprocket Logistics', 'desc' => 'Doorstep courier pickup across 29,000+ pin codes'],
                ['icon' => '💰', 'title' => 'Transparent Settlements', 'desc' => 'Fast payouts directly to your verified bank account']
            ];
        } else {
            $portalLogo = asset('images/allzone-official-logo.jpg');
            $portalBadge = '✨ India\'s Trusted Marketplace';
            $portalTitle = 'Shop Smart, Live Better';
            $portalDesc = 'Discover top electronics, appliances, and lifestyle products with manufacturer warranty and express delivery.';
            $portalFeatures = [
                ['icon' => '🛡️', 'title' => '100% Genuine Brand Stock', 'desc' => 'Direct from verified merchants with valid GST bills'],
                ['icon' => '⚡', 'title' => 'Doorstep Express Dispatch', 'desc' => 'Fast delivery with real-time SMS & online tracking'],
                ['icon' => '🔄', 'title' => '7-Day Easy Replacements', 'desc' => 'Hassle-free support by SK Refrigeration']
            ];
        }
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row bg-[#F4F7FB]">
        <!-- Left Side: ALLZONE Royal Blue Brand Showcase -->
        <div class="hidden lg:flex lg:w-1/2 min-h-screen relative bg-gradient-to-br from-[#003B95] via-[#0056D2] to-[#0A66C2] p-8 xl:p-12 flex-col justify-between overflow-hidden shadow-2xl flex-shrink-0">
            <!-- Background Radial Glow -->
            <div class="absolute -top-32 -left-32 w-96 h-96 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-sky-300/20 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Top Brand Minimal Tag -->
            <div class="relative z-10 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center space-x-2.5 group">
                    <img src="{{ asset('images/allzone-official-logo.jpg') }}" alt="ALLZONE" class="w-8 h-8 rounded-lg object-contain bg-white p-0.5 shadow-sm border border-white/20">
                    <span class="text-lg font-black tracking-tight text-white block">{{ setting('name', 'ALLZONE') }}</span>
                </a>
                <span class="text-[11px] font-semibold text-blue-100 bg-white/10 px-2.5 py-0.5 rounded-full border border-white/15">
                    Official Marketplace
                </span>
            </div>

            <!-- Central Pitch with Compact Portal Mascot Showcase -->
            <div class="relative z-10 my-auto py-4 max-w-sm mx-auto w-full space-y-4">
                <!-- Compact Mascot Frame -->
                <div class="relative mx-auto flex justify-center">
                    <div class="p-2 bg-white/20 backdrop-blur-xl rounded-2xl border border-white/30 shadow-lg shadow-blue-950/20 hover:scale-105 transition-all duration-300">
                        <img src="{{ $portalLogo }}" alt="{{ $portalTitle }}" class="w-20 h-20 sm:w-24 sm:h-24 object-contain rounded-xl shadow-xs bg-white p-0.5">
                    </div>
                </div>

                <!-- Text Pitch -->
                <div class="text-center space-y-1">
                    <div class="inline-flex items-center space-x-1.5 px-3 py-0.5 rounded-full bg-white/20 border border-white/30 text-white text-[11px] font-bold shadow-xs">
                        <span>{{ $portalBadge }}</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-black text-white tracking-tight">
                        {{ $portalTitle }}
                    </h1>
                    <p class="text-xs text-blue-100 leading-relaxed max-w-xs mx-auto">
                        {{ $portalDesc }}
                    </p>
                </div>

                <!-- 3 Feature Highlights -->
                <div class="space-y-2 pt-1">
                    @foreach($portalFeatures as $feat)
                        <div class="flex items-center space-x-3 p-2.5 rounded-xl bg-white/10 border border-white/15 backdrop-blur-md">
                            <span class="text-base p-1.5 rounded-lg bg-white/15 shrink-0">{{ $feat['icon'] }}</span>
                            <div class="min-w-0">
                                <div class="text-xs font-bold text-white">{{ $feat['title'] }}</div>
                                <div class="text-[11px] text-blue-100 truncate">{{ $feat['desc'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Footer Quote & Trust Badge -->
            <div class="relative z-10 text-xs text-blue-200 border-t border-white/15 pt-3.5 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="font-semibold text-white">Bank-Grade 256-bit SSL</span>
                </div>
                <span>&copy; {{ date('Y') }} {{ setting('company_name', 'SK Refrigeration') }}</span>
            </div>
        </div>

        <!-- Right Side: Clean Form Container -->
        <div class="flex-1 min-h-screen flex flex-col justify-between p-6 sm:p-10 lg:p-12 overflow-y-auto">
            <!-- Mobile Brand Header & Desktop Top Bar -->
            <div class="flex items-center justify-between pb-4 max-w-2xl mx-auto w-full">
                <a href="{{ route('home') }}" class="flex items-center space-x-2 lg:hidden">
                    <img src="{{ $portalLogo }}" alt="ALLZONE" class="w-9 h-9 rounded-xl object-contain bg-white p-0.5 shadow-xs shrink-0 border border-slate-200">
                    <div>
                        <span class="text-sm font-black text-slate-900 block leading-tight">{{ setting('name', 'ALLZONE') }}</span>
                        <span class="text-[10px] font-semibold text-slate-500 block leading-tight">{{ $portalBadge }}</span>
                    </div>
                </a>

                <div class="ml-auto flex items-center space-x-3">
                    <a href="{{ route('home') }}" class="text-xs font-bold text-slate-600 hover:text-[#0056D2] bg-white border border-slate-200 hover:border-blue-300 px-3 py-1.5 rounded-xl shadow-2xs transition flex items-center space-x-1">
                        <span>&larr;</span>
                        <span>Back to Storefront</span>
                    </a>
                </div>
            </div>

            <!-- Form Content Slot (Centered, perfect on laptop & mobile) -->
            <div class="my-auto py-4 w-full {{ ($wideLayout ?? false) ? 'max-w-2xl' : 'max-w-md' }} mx-auto">
                {{ $slot ?? '' }}
                @yield('content')
            </div>

            <!-- Bottom Disclaimer -->
            <div class="pt-4 border-t border-slate-200/80 text-center text-xs text-slate-500 max-w-2xl mx-auto w-full">
                Protected by {{ setting('name', 'ALLZONE') }} Enterprise Security &bull; Managed by {{ setting('company_name', 'SK Refrigeration') }}
            </div>
        </div>
    </div>
</body>
</html>
