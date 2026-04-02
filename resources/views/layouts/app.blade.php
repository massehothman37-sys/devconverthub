<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'DevConvertHub')) - Developer Toolbox</title>
    <meta name="description" content="@yield('meta_description', '100+ Free Developer Conversion and Utility Tools in one place. JSON Formatter, Base64, UUID Generator, and more.')">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', config('app.name', 'DevConvertHub'))">
    <meta property="og:description" content="@yield('meta_description', '100+ Free Developer Conversion and Utility Tools in one place.')">
    <meta property="og:image" content="{{ asset('images/og-image.png') }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', config('app.name', 'DevConvertHub'))">
    <meta property="twitter:description" content="@yield('meta_description', '100+ Free Developer Conversion and Utility Tools in one place.')">
    <meta property="twitter:image" content="{{ asset('images/og-image.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <!-- Styles -->
    {{-- <link rel="stylesheet" href="{{ mix('css/app.css') }}"> --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f9ff', 100: '#e0f2fe', 200: '#bae6fd', 300: '#7dd3fc', 400: '#38bdf8',
                            500: '#0ea5e9', 600: '#0284c7', 700: '#0369a1', 800: '#075985', 900: '#0c4a6e', 950: '#082f49',
                        },
                        dark: {
                            bg: '#0b0f1a', card: '#161e2d', border: '#2d3748', accent: '#3182ce',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                },
            },
        }
    </script>
    <style type="text/tailwindcss">
        @layer base {
            body {
                @apply bg-white dark:bg-dark-bg text-slate-900 dark:text-slate-200 transition-colors duration-300;
            }
        }
        @layer components {
            .tool-card {
                @apply bg-slate-50 dark:bg-dark-card border border-slate-200 dark:border-dark-border rounded-xl p-6 hover:shadow-lg transition-all duration-200;
            }
            .btn-primary {
                @apply bg-brand-600 hover:bg-brand-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors;
            }
            .input-area {
                @apply w-full h-64 p-4 bg-white dark:bg-slate-900 border border-slate-200 dark:border-dark-border rounded-lg font-mono text-sm focus:ring-2 focus:ring-brand-500 outline-none;
            }
        }
    </style>
    
    @yield('head')
</head>
<body class="antialiased font-sans">
    <div class="min-h-screen flex flex-col">
        <!-- Navigation -->
        <nav class="sticky top-0 z-50 bg-white/80 dark:bg-dark-bg/80 backdrop-blur-md border-b border-slate-200 dark:border-dark-border">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="{{ url('/') }}" class="flex items-center space-x-2">
                            <span class="text-2xl font-bold bg-gradient-to-r from-brand-500 to-brand-700 bg-clip-text text-transparent">
                                DevConvertHub
                            </span>
                        </a>
                    </div>
                    
                    @if(!request()->routeIs('home'))
                    <div class="hidden md:flex items-center flex-1 max-w-md mx-8">
                        <div class="relative w-full">
                            <input type="text" id="header-search" placeholder="Search developer tools..." class="w-full px-4 py-2 bg-slate-100 dark:bg-dark-card border border-transparent focus:bg-white dark:focus:bg-slate-900 border-slate-200 dark:border-dark-border rounded-xl outline-none focus:ring-2 focus:ring-brand-500 text-sm transition-all dark:text-white" onkeyup="if(event.key === 'Enter') window.location.href = '{{ url('/tools') }}?q=' + this.value">
                            <div class="absolute right-3 top-2.5 text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="flex-1"></div>
                    @endif
                    
                    <div class="hidden sm:flex sm:items-center sm:space-x-8">
                        <a href="{{ url('/tools') }}" class="text-slate-600 dark:text-slate-300 hover:text-brand-500 transition-colors">All Tools</a>
                        @auth
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-slate-600 dark:text-slate-300 hover:text-brand-500 transition-colors text-sm">
                                    Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-slate-600 dark:text-slate-300 hover:text-brand-500 transition-colors text-sm">Login</a>
                            <a href="{{ route('register') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-500">Sign up</a>
                        @endauth
                        <button id="theme-toggle" class="p-2 rounded-lg bg-slate-100 dark:bg-dark-card text-slate-500 dark:text-slate-400 hover:ring-2 hover:ring-brand-500 transition-all">
                            <!-- Sun icon -->
                            <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"></path></svg>
                            <!-- Moon icon -->
                            <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-grow">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-slate-50 dark:bg-dark-bg border-t border-slate-200 dark:border-dark-border py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                    <div class="col-span-1 md:col-span-1">
                        <span class="text-2xl font-bold bg-gradient-to-r from-brand-500 to-brand-700 bg-clip-text text-transparent">
                            DevConvertHub
                        </span>
                        <p class="mt-6 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                            The professional developer toolbox. 100+ utilities designed for speed, security, and productivity. Built for engineers by engineers.
                        </p>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-widest mb-6">Popular Categories</h3>
                        <ul class="space-y-4">
                            @php
                                $footerCats = \App\Models\Category::limit(5)->get();
                            @endphp
                            @foreach($footerCats as $cat)
                            <li><a href="{{ route('categories.show', $cat->slug) }}" class="text-sm text-slate-500 dark:text-slate-400 hover:text-brand-500 transition-colors">{{ $cat->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-widest mb-6">Popular Tools</h3>
                        <ul class="space-y-4">
                            @php
                                $footerTools = \App\Models\Tool::orderByDesc('popular_score')->limit(5)->get();
                            @endphp
                            @foreach($footerTools as $t)
                            <li><a href="{{ route('tools.show', $t->slug) }}" class="text-sm text-slate-500 dark:text-slate-400 hover:text-brand-500 transition-colors">{{ $t->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-widest mb-6">Support</h3>
                        <ul class="space-y-4">
                            <li><a href="#" class="text-sm text-slate-500 dark:text-slate-400 hover:text-brand-500 transition-colors">Privacy Policy</a></li>
                            <li><a href="#" class="text-sm text-slate-500 dark:text-slate-400 hover:text-brand-500 transition-colors">Terms of Service</a></li>
                            <li><a href="#" class="text-sm text-slate-500 dark:text-slate-400 hover:text-brand-500 transition-colors">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-20 pt-8 border-t border-slate-200 dark:border-dark-border flex flex-col md:flex-row justify-between items-center text-slate-400 text-xs">
                    <p>&copy; {{ date('Y') }} DevConvertHub. All rights reserved.</p>
                    <div class="mt-4 md:mt-0 flex space-x-6">
                        <span>Built with Laravel & TailwindCSS</span>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Scripts -->
    {{-- <script src="{{ mix('js/app.js') }}"></script> --}}
    <script>
        // Theme Toggle Logic
        const themeToggleBtn = document.getElementById('theme-toggle');
        const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
            themeToggleLightIcon.classList.remove('hidden');
        } else {
            document.documentElement.classList.remove('dark');
            themeToggleDarkIcon.classList.remove('hidden');
        }

        themeToggleBtn.addEventListener('click', function() {
            themeToggleDarkIcon.classList.toggle('hidden');
            themeToggleLightIcon.classList.toggle('hidden');

            if (localStorage.getItem('color-theme')) {
                if (localStorage.getItem('color-theme') === 'light') {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                }
            } else {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                }
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
