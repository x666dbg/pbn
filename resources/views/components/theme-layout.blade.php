@props(['theme', 'currentSite'])

@php
    $themeConfig = config('themes.' . $theme);
    $primary = $themeConfig['colors']['primary'];
    $secondary = $themeConfig['colors']['secondary'];
    $gradient = $themeConfig['colors']['gradient'];
    $text = $themeConfig['colors']['text'];
    $background = $themeConfig['colors']['background'];
    $bodyFont = $themeConfig['fonts']['body'];
    $displayFont = $themeConfig['fonts']['display'];
    $icon = $themeConfig['icon'];
    $themeName = $themeConfig['name'];
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <title>{{ $currentSite->name ?? $themeName }} - @yield('title', 'Berita Terkini')</title>

    {{-- SEO Meta Tags --}}
    @yield('seo_meta')
    
    {{-- Default Meta --}}
    @if(!View::hasSection('seo_meta'))
        <meta name="description" content="{{ $currentSite->name ?? $themeName }} - Sumber informasi terpercaya">
        <meta name="keywords" content="berita, news, informasi, {{ strtolower($themeName) }}">
        <meta name="author" content="{{ $currentSite->name ?? $themeName }}">
        <meta name="robots" content="index, follow">
        <meta name="language" content="id">
        <meta name="geo.region" content="ID">
        <meta name="geo.placename" content="Indonesia">
        
        {{-- Open Graph --}}
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:title" content="{{ $currentSite->name ?? $themeName }} - Berita Terkini">
        <meta property="og:description" content="Sumber informasi terpercaya untuk berita terkini">
        <meta property="og:site_name" content="{{ $currentSite->name ?? $themeName }}">
        <meta property="og:locale" content="id_ID">
        
        {{-- Twitter Card --}}
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:url" content="{{ url()->current() }}">
        <meta name="twitter:title" content="{{ $currentSite->name ?? $themeName }} - Berita Terkini">
        <meta name="twitter:description" content="Sumber informasi terpercaya untuk berita terkini">
        
        {{-- Canonical URL --}}
        <link rel="canonical" href="{{ url()->current() }}">
    @endif
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family={{ str_replace(' ', '+', $bodyFont) }}:wght@300;400;500;600;700&family={{ str_replace(' ', '+', $displayFont) }}:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            font-family: '{{ $bodyFont }}', sans-serif; 
            line-height: 1.6;
            background: linear-gradient(135deg, {{ $background }} 0%, {{ $background }} 100%);
        }
        
        .font-display { font-family: '{{ $displayFont }}', serif; }
        
        /* Theme-specific styling */
        .theme-gradient {
            background: linear-gradient(135deg, {{ $primary }}-600 0%, {{ $secondary }}-600 100%);
        }
        
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .reading-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 3px;
            background: linear-gradient(90deg, {{ $primary }}-600, {{ $secondary }}-600);
            z-index: 9999;
            transition: width 0.3s ease;
        }
        
        /* Custom Link Style */
        .prose a {
            color: {{ $primary }}-600;
            text-decoration: underline;
            text-decoration-thickness: 1px;
            text-underline-offset: 2px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .prose a:hover {
            color: {{ $secondary }}-600;
            text-decoration-thickness: 2px;
            background-color: {{ $primary }}-50;
        }
        
        /* Mobile responsive */
        @media (max-width: 768px) {
            .text-4xl { font-size: 2rem !important; }
            .text-3xl { font-size: 1.75rem !important; }
            .text-2xl { font-size: 1.5rem !important; }
            .p-8 { padding: 1.5rem !important; }
            .p-6 { padding: 1rem !important; }
            .h-96 { height: 12rem !important; }
            .w-80 { width: 100% !important; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-{{ $background }} to-{{ $background }}">
    <!-- Site Switcher (Dev Tool) -->
    <div class="bg-gray-900 text-white text-xs py-1 px-4 relative z-[10000]">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <span class="font-bold text-gray-400">NETWORK SITES:</span>
            <div class="flex space-x-4">
                <a href="http://localhost:8001" class="hover:text-white {{ request()->getPort() == 8001 ? 'text-white font-bold' : 'text-gray-400' }}">Portal Utama</a>
                <a href="http://localhost:8002" class="hover:text-white {{ request()->getPort() == 8002 ? 'text-white font-bold' : 'text-gray-400' }}">Classic</a>
                <a href="http://localhost:8003" class="hover:text-white {{ request()->getPort() == 8003 ? 'text-white font-bold' : 'text-gray-400' }}">Lifestyle</a>
                <a href="http://localhost:8004" class="hover:text-white {{ request()->getPort() == 8004 ? 'text-white font-bold' : 'text-gray-400' }}">Modern</a>
                <a href="http://localhost:8005" class="hover:text-white {{ request()->getPort() == 8005 ? 'text-white font-bold' : 'text-gray-400' }}">Politics</a>
            </div>
        </div>
    </div>

    <!-- Reading Progress Bar -->
    <div class="reading-progress" id="readingProgress"></div>

    <!-- Header -->
    <header class="bg-white/80 backdrop-blur-sm shadow-lg border-b border-{{ $primary }}-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="py-8 text-center">
                <div class="flex items-center justify-center space-x-4 mb-4">
                    <div class="w-16 h-16 theme-gradient rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-{{ $icon }} text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-4xl font-display font-bold bg-gradient-to-r from-{{ $primary }}-600 to-{{ $secondary }}-600 bg-clip-text text-transparent">
                            {{ $currentSite->name ?? $themeName }}
                        </h1>
                        <p class="text-{{ $primary }}-600 text-lg italic">{{ ucfirst($theme) }} Edition</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="bg-white/95 backdrop-blur-sm shadow-lg border-b border-{{ $primary }}-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-2">
                    <div class="w-2 h-2 theme-gradient rounded-full"></div>
                    <span class="text-{{ $primary }}-600 font-semibold text-sm uppercase tracking-wide">Trending</span>
                </div>
                
                <div class="hidden md:flex items-center space-x-2">
                    <a href="{{ route('home') }}" class="px-4 py-2 rounded-lg text-gray-700 hover:text-{{ $primary }}-600 hover:bg-{{ $primary }}-50 font-medium transition-all duration-200 flex items-center space-x-1">
                        <i class="fas fa-home text-sm"></i>
                        <span>Beranda</span>
                    </a>
                    <a href="#" class="px-4 py-2 rounded-lg text-gray-700 hover:text-{{ $primary }}-600 hover:bg-{{ $primary }}-50 font-medium transition-all duration-200 flex items-center space-x-1">
                        <i class="fas fa-newspaper text-sm"></i>
                        <span>Nasional</span>
                    </a>
                    <a href="#" class="px-4 py-2 rounded-lg text-gray-700 hover:text-{{ $primary }}-600 hover:bg-{{ $primary }}-50 font-medium transition-all duration-200 flex items-center space-x-1">
                        <i class="fas fa-globe text-sm"></i>
                        <span>Internasional</span>
                    </a>
                    <a href="#" class="px-4 py-2 rounded-lg text-gray-700 hover:text-{{ $primary }}-600 hover:bg-{{ $primary }}-50 font-medium transition-all duration-200 flex items-center space-x-1">
                        <i class="fas fa-chart-line text-sm"></i>
                        <span>Ekonomi</span>
                    </a>
                    <a href="#" class="px-4 py-2 rounded-lg text-gray-700 hover:text-{{ $primary }}-600 hover:bg-{{ $primary }}-50 font-medium transition-all duration-200 flex items-center space-x-1">
                        <i class="fas fa-running text-sm"></i>
                        <span>Olahraga</span>
                    </a>
                </div>

                <div class="flex items-center space-x-4">
                    <!-- Search Button -->
                    <button class="p-2 rounded-lg text-{{ $primary }}-600 hover:bg-{{ $primary }}-50 transition-all duration-200">
                        <i class="fas fa-search"></i>
                    </button>
                    
                    <!-- Mobile Menu Button -->
                    <button id="mobileMenuBtn" class="md:hidden p-2 rounded-lg text-{{ $primary }}-600 hover:bg-{{ $primary }}-50 transition-all duration-200">
                        <i class="fas fa-bars text-lg"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu Overlay -->
    <div id="mobileMenu" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 md:hidden opacity-0 invisible transition-all duration-300">
        <div class="absolute right-0 top-0 h-full w-80 bg-white shadow-2xl transform translate-x-full transition-transform duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xl font-display font-bold bg-gradient-to-r from-{{ $primary }}-600 to-{{ $secondary }}-600 bg-clip-text text-transparent">Menu</h3>
                    <button id="closeMobileMenu" class="p-2 rounded-lg text-gray-600 hover:text-gray-900 hover:bg-{{ $primary }}-50">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <nav class="space-y-2">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:bg-{{ $primary }}-50 hover:text-{{ $primary }}-600 transition-colors">
                        <i class="fas fa-home"></i>
                        <span>Beranda</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:bg-{{ $primary }}-50 hover:text-{{ $primary }}-600 transition-colors">
                        <i class="fas fa-newspaper"></i>
                        <span>Nasional</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:bg-{{ $primary }}-50 hover:text-{{ $primary }}-600 transition-colors">
                        <i class="fas fa-globe"></i>
                        <span>Internasional</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:bg-{{ $primary }}-50 hover:text-{{ $primary }}-600 transition-colors">
                        <i class="fas fa-chart-line"></i>
                        <span>Ekonomi</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:bg-{{ $primary }}-50 hover:text-{{ $primary }}-600 transition-colors">
                        <i class="fas fa-running"></i>
                        <span>Olahraga</span>
                    </a>
                </nav>
                
                <div class="mt-8 pt-6 border-t border-{{ $primary }}-100">
                    <div class="theme-gradient rounded-lg p-4 text-white">
                        <h4 class="font-semibold mb-2">Dapatkan Update</h4>
                        <p class="text-{{ $primary }}-100 text-sm mb-3">Berita terbaru setiap hari</p>
                        <button class="w-full bg-white text-{{ $primary }}-600 py-2 rounded-lg font-medium text-sm hover:bg-{{ $primary }}-50 transition-colors">
                            Berlangganan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    <!-- Modern Footer -->
    <footer class="bg-gradient-to-r {{ $gradient }} text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="text-center">
                <div class="flex items-center justify-center space-x-4 mb-6">
                    <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                        <i class="fas fa-{{ $icon }} text-white text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-display font-bold">{{ $currentSite->name ?? $themeName }}</h3>
                        <p class="text-{{ $primary }}-200">{{ ucfirst($theme) }} Edition</p>
                    </div>
                </div>
                <div class="flex justify-center space-x-6 mb-6">
                    <a href="#" class="w-12 h-12 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl flex items-center justify-center transition-colors">
                        <i class="fab fa-facebook-f text-xl"></i>
                    </a>
                    <a href="#" class="w-12 h-12 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl flex items-center justify-center transition-colors">
                        <i class="fab fa-twitter text-xl"></i>
                    </a>
                    <a href="#" class="w-12 h-12 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl flex items-center justify-center transition-colors">
                        <i class="fab fa-instagram text-xl"></i>
                    </a>
                    <a href="#" class="w-12 h-12 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl flex items-center justify-center transition-colors">
                        <i class="fab fa-youtube text-xl"></i>
                    </a>
                </div>
                <div class="border-t border-white/20 pt-6 text-sm text-{{ $primary }}-200">
                    &copy; {{ date('Y') }} {{ $currentSite->name ?? $themeName }}. All rights reserved.
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Reading Progress Bar
        window.addEventListener('scroll', function() {
            const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (winScroll / height) * 100;
            document.getElementById('readingProgress').style.width = scrolled + '%';
        });

        // Mobile menu functionality
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const closeMobileMenu = document.getElementById('closeMobileMenu');

        function openMobileMenu() {
            mobileMenu.classList.remove('opacity-0', 'invisible');
            mobileMenu.classList.add('opacity-100', 'visible');
            document.querySelector('#mobileMenu > div').classList.remove('translate-x-full');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileMenuFunc() {
            mobileMenu.classList.add('opacity-0', 'invisible');
            mobileMenu.classList.remove('opacity-100', 'visible');
            document.querySelector('#mobileMenu > div').classList.add('translate-x-full');
            document.body.style.overflow = 'auto';
        }

        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', openMobileMenu);
        }

        if (closeMobileMenu) {
            closeMobileMenu.addEventListener('click', closeMobileMenuFunc);
        }

        // Close mobile menu when clicking outside
        mobileMenu.addEventListener('click', function(e) {
            if (e.target === mobileMenu) {
                closeMobileMenuFunc();
            }
        });

        // Close mobile menu on window resize above md breakpoint
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 768) {
                closeMobileMenuFunc();
            }
        });

        // Search functionality
        const searchBtn = document.querySelector('button[onclick*="search"]');
        if (searchBtn) {
            searchBtn.addEventListener('click', function() {
                alert('Fitur pencarian akan segera hadir!');
            });
        }

        // Add scroll reveal animation
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe all animate-fade-in elements
        document.querySelectorAll('.animate-fade-in').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        // Add hover effects to cards
        document.querySelectorAll('.hover-lift').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>