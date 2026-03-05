<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <title>{{ $currentSite->name ?? 'Classic News' }} - @yield('title', 'Classic Edition')</title>

    {{-- SEO Meta Tags --}}
    @yield('seo_meta')
    
    {{-- Default Meta --}}
    @if(!View::hasSection('seo_meta'))
        <meta name="description" content="{{ $currentSite->name ?? 'Classic News' }} - Berita klasik dengan sentuhan modern">
        <meta name="keywords" content="berita klasik, news classic, classic news portal">
        <meta name="author" content="{{ $currentSite->name ?? 'Classic News' }}">
        <meta name="robots" content="index, follow">
        <meta name="language" content="id">
        <meta name="geo.region" content="ID">
        <meta name="geo.placename" content="Indonesia">
        
        {{-- Open Graph --}}
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:title" content="{{ $currentSite->name ?? 'Classic News' }} - Classic Edition">
        <meta property="og:description" content="Berita klasik dengan sentuhan modern">
        <meta property="og:site_name" content="{{ $currentSite->name ?? 'Classic News' }}">
        <meta property="og:locale" content="id_ID">
        
        {{-- Twitter Card --}}
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:url" content="{{ url()->current() }}">
        <meta name="twitter:title" content="{{ $currentSite->name ?? 'Classic News' }} - Classic Edition">
        <meta name="twitter:description" content="Berita klasik dengan sentuhan modern">
        
        {{-- Canonical URL --}}
        <link rel="canonical" href="{{ url()->current() }}">
    @endif
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            font-family: 'Lora', serif; 
            line-height: 1.7;
            background: linear-gradient(135deg, #fef7ed 0%, #fef3c7 100%);
        }
        
        .font-display { font-family: 'Playfair Display', serif; }
        
        /* Classic news styling */
        .classic-border {
            border: 2px solid #92400e;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .vintage-paper {
            background: linear-gradient(135deg, #fef7ed 0%, #fef3c7 100%);
            position: relative;
        }
        
        .vintage-paper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                repeating-linear-gradient(45deg, transparent, transparent 35px, rgba(139, 69, 19, 0.03) 35px, rgba(139, 69, 19, 0.03) 70px);
            pointer-events: none;
        }
        
        .ornament {
            background: linear-gradient(90deg, #92400e, #b45309, #92400e);
            height: 3px;
            border-radius: 2px;
        }
        
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15);
        }
        
        .reading-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 4px;
            background: linear-gradient(90deg, #92400e, #b45309);
            z-index: 9999;
            transition: width 0.3s ease;
        }
        
        /* Mobile responsive */
        @media (max-width: 768px) {
            .text-4xl { font-size: 2rem !important; }
            .text-3xl { font-size: 1.75rem !important; }
            .text-2xl { font-size: 1.5rem !important; }
            .p-8 { padding: 1.5rem !important; }
            .p-6 { padding: 1rem !important; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-amber-50 to-orange-50">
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
    <header class="vintage-paper shadow-lg">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="py-8 text-center">
                <div class="mb-4">
                    <h1 class="text-5xl font-display font-bold text-amber-900 mb-2">
                        {{ $currentSite->name ?? 'The Classic Times' }}
                    </h1>
                    <p class="text-amber-700 text-lg italic">Established 2026 - Classic Edition</p>
                </div>
                <div class="ornament w-32 mx-auto mb-6"></div>
                <p class="text-amber-800 text-sm italic max-w-2xl mx-auto">
                    "Mengabarkan kebenaran dengan integritas dan gaya klasik"
                </p>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-amber-800 to-amber-900 text-white shadow-xl sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-center items-center h-16">
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="px-4 py-2 rounded-lg hover:bg-amber-700 transition-colors duration-200 flex items-center space-x-2">
                        <i class="fas fa-home"></i>
                        <span>Beranda</span>
                    </a>
                    <a href="#" class="px-4 py-2 rounded-lg hover:bg-amber-700 transition-colors duration-200 flex items-center space-x-2">
                        <i class="fas fa-newspaper"></i>
                        <span>Nasional</span>
                    </a>
                    <a href="#" class="px-4 py-2 rounded-lg hover:bg-amber-700 transition-colors duration-200 flex items-center space-x-2">
                        <i class="fas fa-globe"></i>
                        <span>Internasional</span>
                    </a>
                    <a href="#" class="px-4 py-2 rounded-lg hover:bg-amber-700 transition-colors duration-200 flex items-center space-x-2">
                        <i class="fas fa-chart-line"></i>
                        <span>Ekonomi</span>
                    </a>
                    <a href="#" class="px-4 py-2 rounded-lg hover:bg-amber-700 transition-colors duration-200 flex items-center space-x-2">
                        <i class="fas fa-theater-masks"></i>
                        <span>Budaya</span>
                    </a>
                </div>
                
                <!-- Mobile Menu Button -->
                <button id="mobileMenuBtn" class="md:hidden p-2 rounded-lg hover:bg-amber-700 transition-colors">
                    <i class="fas fa-bars text-lg"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu Overlay -->
    <div id="mobileMenu" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 md:hidden opacity-0 invisible transition-all duration-300">
        <div class="absolute right-0 top-0 h-full w-80 bg-amber-900 shadow-2xl transform translate-x-full transition-transform duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xl font-display font-bold text-white">Menu</h3>
                    <button id="closeMobileMenu" class="p-2 rounded-lg text-white hover:bg-amber-800">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <nav class="space-y-2">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3 p-3 rounded-lg text-white hover:bg-amber-800 transition-colors">
                        <i class="fas fa-home"></i>
                        <span>Beranda</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg text-white hover:bg-amber-800 transition-colors">
                        <i class="fas fa-newspaper"></i>
                        <span>Nasional</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg text-white hover:bg-amber-800 transition-colors">
                        <i class="fas fa-globe"></i>
                        <span>Internasional</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg text-white hover:bg-amber-800 transition-colors">
                        <i class="fas fa-chart-line"></i>
                        <span>Ekonomi</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg text-white hover:bg-amber-800 transition-colors">
                        <i class="fas fa-theater-masks"></i>
                        <span>Budaya</span>
                    </a>
                </nav>
            </div>
        </div>
    </div>

    <main class="max-w-6xl mx-auto py-8 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    {{-- Blogroll Section --}}
    <section class="bg-gradient-to-r from-amber-50 to-orange-50 py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-lg p-8 border border-amber-200">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="w-10 h-10 bg-gradient-to-r from-amber-700 to-amber-800 rounded-full flex items-center justify-center">
                        <i class="fas fa-link text-white"></i>
                    </div>
                    <h3 class="text-xl font-display font-bold text-amber-900">Partner Links</h3>
                </div>
                <x-theme-blogroll :site="$currentSite" theme="classic" />
            </div>
        </div>
    </section>

    <!-- Classic Footer -->
    <footer class="bg-gradient-to-r from-amber-900 to-amber-800 text-white mt-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="text-center">
                <div class="mb-6">
                    <h3 class="text-2xl font-display font-bold mb-2">{{ $currentSite->name ?? 'The Classic Times' }}</h3>
                    <p class="text-amber-200">Mengabarkan dengan integritas sejak 2026</p>
                </div>
                <div class="ornament w-24 mx-auto mb-6"></div>
                <div class="flex justify-center space-x-6 mb-6">
                    <a href="#" class="w-10 h-10 bg-amber-800 hover:bg-amber-700 rounded-lg flex items-center justify-center transition-colors">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-amber-800 hover:bg-amber-700 rounded-lg flex items-center justify-center transition-colors">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-amber-800 hover:bg-amber-700 rounded-lg flex items-center justify-center transition-colors">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
                <div class="border-t border-amber-800 pt-6 text-sm text-amber-200">
                    &copy; {{ date('Y') }} {{ $currentSite->name }}. Hak cipta dilindungi undang-undang.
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
    </script>
</body>
</html>