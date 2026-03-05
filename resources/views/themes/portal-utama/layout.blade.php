<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <title>{{ $currentSite->name ?? 'Portal Utama' }} - @yield('title', 'Berita Utama')</title>

    {{-- SEO Meta Tags --}}
    @yield('seo_meta')
    
    {{-- Default Meta --}}
    @if(!View::hasSection('seo_meta'))
        <meta name="description" content="{{ $currentSite->name ?? 'Portal Utama' }} - Sumber informasi terpercaya untuk berita terkini, politik, ekonomi, dan peristiwa terhangat di Indonesia dan dunia.">
        <meta name="keywords" content="berita terkini, berita hari ini, berita Indonesia, berita nasional, politik, ekonomi, peristiwa terhangat">
        <meta name="author" content="{{ $currentSite->name ?? 'Portal Utama' }}">
        <meta name="robots" content="index, follow">
        <meta name="language" content="id">
        <meta name="geo.region" content="ID">
        <meta name="geo.placename" content="Indonesia">
        
        {{-- Open Graph --}}
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:title" content="{{ $currentSite->name ?? 'Portal Utama' }} - Berita Terkini">
        <meta property="og:description" content="Sumber informasi terpercaya untuk berita terkini, politik, ekonomi, dan peristiwa terhangat di Indonesia dan dunia.">
        <meta property="og:site_name" content="{{ $currentSite->name ?? 'Portal Utama' }}">
        <meta property="og:locale" content="id_ID">
        
        {{-- Twitter Card --}}
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:url" content="{{ url()->current() }}">
        <meta name="twitter:title" content="{{ $currentSite->name ?? 'Portal Utama' }} - Berita Terkini">
        <meta name="twitter:description" content="Sumber informasi terpercaya untuk berita terkini, politik, ekonomi, dan peristiwa terhangat di Indonesia dan dunia.">
        <meta name="twitter:site" content="@{{ str_replace(' ', '', strtolower($currentSite->name ?? 'portalutama')) }}">
        
        {{-- Canonical URL --}}
        <link rel="canonical" href="{{ url()->current() }}">
    @endif
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            line-height: 1.6;
        }
        
        .font-display { font-family: 'Playfair Display', serif; }
        
        /* Custom Link Style for News Content */
        .prose a {
            color: #2563eb;
            text-decoration: underline;
            text-decoration-thickness: 1px;
            text-underline-offset: 2px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .prose a:hover {
            color: #1d4ed8;
            text-decoration-thickness: 2px;
            background-color: #eff6ff;
        }
        
        /* Smooth scrolling */
        html { scroll-behavior: smooth; }
        
        /* Custom animations */
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        /* Gradient overlay */
        .gradient-overlay {
            background: linear-gradient(135deg, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.3) 100%);
        }
        
        /* Glass morphism effect */
        .glass {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        /* Reading progress bar */
        .reading-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 3px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
            z-index: 9999;
            transition: width 0.3s ease;
        }



        /* Mobile responsive adjustments */
        @media (max-width: 768px) {
            .font-display {
                font-size: 1.5rem !important;
            }
            
            .text-4xl {
                font-size: 1.875rem !important;
            }
            
            .text-3xl {
                font-size: 1.5rem !important;
            }
            
            .text-2xl {
                font-size: 1.25rem !important;
            }
            
            .h-96 {
                height: 12rem !important;
            }
            
            .h-48 {
                height: 10rem !important;
            }
            
            .p-8 {
                padding: 1rem !important;
            }
            
            .p-6 {
                padding: 1rem !important;
            }
            
            .-mt-20 {
                margin-top: -2rem !important;
            }
            
            .w-80 {
                width: 100% !important;
            }
        }
        
        @media (max-width: 640px) {
            .grid-cols-1.md\\:grid-cols-2 {
                grid-template-columns: 1fr !important;
            }
            
            .flex-col.sm\\:flex-row {
                flex-direction: column !important;
            }
            
            .space-y-4.sm\\:space-y-0 {
                margin-top: 1rem !important;
                margin-bottom: 1rem !important;
            }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900">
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

    <x-news-ticker :site="$currentSite" />

    <!-- Reading Progress Bar -->
    <div class="reading-progress" id="readingProgress"></div>

    <!-- Navigation -->
    <nav class="bg-white/95 backdrop-blur-sm shadow-lg border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex items-center space-x-4">
                    <div class="bg-gradient-to-r from-blue-600 to-purple-600 p-2 rounded-xl">
                        <i class="fas fa-newspaper text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-display font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                            {{ $currentSite->name ?? 'Portal Utama' }}
                        </h1>
                        <p class="text-xs text-gray-500 font-medium">Sumber Informasi Terpercaya</p>
                    </div>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden lg:flex items-center space-x-2">
                    <a href="{{ route('home') }}" class="px-4 py-2 rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 font-medium transition-all duration-200 flex items-center space-x-1">
                        <i class="fas fa-home text-sm"></i>
                        <span>Beranda</span>
                    </a>
                    <div class="relative group">
                        <button class="px-4 py-2 rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 font-medium transition-all duration-200 flex items-center space-x-1">
                            <i class="fas fa-flag text-sm"></i>
                            <span>Nasional</span>
                            <i class="fas fa-chevron-down text-xs group-hover:rotate-180 transition-transform"></i>
                        </button>
                        <div class="absolute top-full left-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform group-hover:translate-y-0 translate-y-2">
                            <a href="#" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">Politik</a>
                            <a href="#" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">Hukum</a>
                            <a href="#" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">Sosial</a>
                        </div>
                    </div>
                    <a href="#" class="px-4 py-2 rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 font-medium transition-all duration-200 flex items-center space-x-1">
                        <i class="fas fa-globe text-sm"></i>
                        <span>Internasional</span>
                    </a>
                    <a href="#" class="px-4 py-2 rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 font-medium transition-all duration-200 flex items-center space-x-1">
                        <i class="fas fa-chart-line text-sm"></i>
                        <span>Ekonomi</span>
                    </a>
                    <a href="#" class="px-4 py-2 rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 font-medium transition-all duration-200 flex items-center space-x-1">
                        <i class="fas fa-running text-sm"></i>
                        <span>Olahraga</span>
                    </a>
                    <a href="#" class="px-4 py-2 rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 font-medium transition-all duration-200 flex items-center space-x-1">
                        <i class="fas fa-microscope text-sm"></i>
                        <span>Teknologi</span>
                    </a>
                </div>

                <!-- Search and Mobile Menu -->
                <div class="flex items-center space-x-4">
                    <!-- Search Button -->
                    <button class="p-2 rounded-lg text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200">
                        <i class="fas fa-search"></i>
                    </button>
                    
                    <!-- Mobile Menu Button -->
                    <button id="mobileMenuBtn" class="lg:hidden p-2 rounded-lg text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200">
                        <i class="fas fa-bars text-lg" id="mobileMenuIcon"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu Overlay -->
    <div id="mobileMenu" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 lg:hidden opacity-0 invisible transition-all duration-300">
        <div class="absolute right-0 top-0 h-full w-80 bg-white shadow-2xl transform translate-x-full transition-transform duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xl font-display font-bold text-gray-900">Menu</h3>
                    <button id="closeMobileMenu" class="p-2 rounded-lg text-gray-600 hover:text-gray-900 hover:bg-gray-100">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <nav class="space-y-2">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                        <i class="fas fa-home"></i>
                        <span>Beranda</span>
                    </a>
                    <div class="border-b border-gray-200 my-4"></div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Kategori</p>
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                        <i class="fas fa-flag"></i>
                        <span>Nasional</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                        <i class="fas fa-globe"></i>
                        <span>Internasional</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                        <i class="fas fa-chart-line"></i>
                        <span>Ekonomi</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                        <i class="fas fa-running"></i>
                        <span>Olahraga</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                        <i class="fas fa-microscope"></i>
                        <span>Teknologi</span>
                    </a>
                </nav>
                
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg p-4 text-white">
                        <h4 class="font-semibold mb-2">Dapatkan Update Terbaru</h4>
                        <p class="text-blue-100 text-sm mb-3">Berlangganan newsletter kami</p>
                        <button class="w-full bg-white text-blue-600 py-2 rounded-lg font-medium text-sm">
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

    <x-modern-footer :site="$currentSite" />

    <!-- Reading Progress Script -->
    <script>
        // Reading Progress Bar
        window.addEventListener('scroll', function() {
            const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (winScroll / height) * 100;
            document.getElementById('readingProgress').style.width = scrolled + '%';
        });

        // Smooth scroll for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add loading animation to images
        document.querySelectorAll('img').forEach(img => {
            img.addEventListener('load', function() {
                this.style.opacity = '1';
            });
            img.style.opacity = '0';
            img.style.transition = 'opacity 0.3s ease';
        });

        // Mobile menu functionality
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const closeMobileMenu = document.getElementById('closeMobileMenu');
        const mobileMenuIcon = document.getElementById('mobileMenuIcon');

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

        // Close mobile menu on window resize above lg breakpoint
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) {
                closeMobileMenuFunc();
            }
        });

        // Search functionality (placeholder)
        const searchBtn = document.querySelector('button[onclick*="search"]');
        if (searchBtn) {
            searchBtn.addEventListener('click', function() {
                // Add search functionality here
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
