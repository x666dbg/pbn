<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <title>{{ $currentSite->name ?? 'Lifestyle Buzz' }} - @yield('title', 'Lifestyle & Entertainment')</title>

    {{-- SEO Meta Tags --}}
    @yield('seo_meta')
    
    {{-- Default Meta --}}
    @if(!View::hasSection('seo_meta'))
        <meta name="description" content="{{ $currentSite->name ?? 'Lifestyle Buzz' }} - Gaya hidup, selebriti, fashion, dan tren terkini">
        <meta name="keywords" content="lifestyle, selebriti, fashion, beauty, gaya hidup, entertainment">
        <meta name="author" content="{{ $currentSite->name ?? 'Lifestyle Buzz' }}">
        <meta name="robots" content="index, follow">
        <meta name="language" content="id">
        <meta name="geo.region" content="ID">
        <meta name="geo.placename" content="Indonesia">
        
        {{-- Open Graph --}}
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:title" content="{{ $currentSite->name ?? 'Lifestyle Buzz' }} - Lifestyle & Entertainment">
        <meta property="og:description" content="Gaya hidup, selebriti, fashion, dan tren terkini">
        <meta property="og:site_name" content="{{ $currentSite->name ?? 'Lifestyle Buzz' }}">
        <meta property="og:locale" content="id_ID">
        
        {{-- Twitter Card --}}
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:url" content="{{ url()->current() }}">
        <meta name="twitter:title" content="{{ $currentSite->name ?? 'Lifestyle Buzz' }} - Lifestyle & Entertainment">
        <meta name="twitter:description" content="Gaya hidup, selebriti, fashion, dan tren terkini">
        
        {{-- Canonical URL --}}
        <link rel="canonical" href="{{ url()->current() }}">
    @endif
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            line-height: 1.6;
            background: linear-gradient(135deg, #fdf2f8 0%, #fce7f3 100%);
        }
        
        .font-display { font-family: 'Playfair Display', serif; }
        
        /* Lifestyle gradient effects */
        .lifestyle-gradient {
            background: linear-gradient(135deg, #ec4899 0%, #db2777 50%, #9333ea 100%);
        }
        
        .pink-glow {
            box-shadow: 0 20px 25px -5px rgba(236, 72, 153, 0.2), 0 10px 10px -5px rgba(236, 72, 153, 0.1);
        }
        
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-6px);
            box-shadow: 0 25px 50px -12px rgba(236, 72, 153, 0.25);
        }
        
        .reading-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 3px;
            background: linear-gradient(90deg, #ec4899, #9333ea);
            z-index: 9999;
            transition: width 0.3s ease;
        }
        
        /* Custom Link Style for Lifestyle */
        .prose a {
            color: #db2777;
            text-decoration: underline;
            text-decoration-color: #f472b6;
            font-weight: 500;
            transition: all 0.2s;
        }
        .prose a:hover {
            color: #9333ea;
            background-color: #fdf2f8;
            text-decoration-thickness: 2px;
        }
        
        /* Mobile responsive */
        @media (max-width: 768px) {
            .text-4xl { font-size: 2rem !important; }
            .text-3xl { font-size: 1.75rem !important; }
            .text-2xl { font-size: 1.5rem !important; }
            .p-8 { padding: 1.5rem !important; }
            .p-6 { padding: 1rem !important; }
            .h-96 { height: 12rem !important; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-pink-50 to-purple-50">
    <!-- Reading Progress Bar -->
    <div class="reading-progress" id="readingProgress"></div>

    <!-- Header -->
    <header class="bg-white/80 backdrop-blur-sm shadow-lg border-b border-pink-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="py-8 text-center">
                <div class="flex items-center justify-center space-x-4 mb-4">
                    <div class="w-16 h-16 lifestyle-gradient rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-sparkles text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-4xl font-display font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                            {{ $currentSite->name ?? 'Lifestyle Buzz' }}
                        </h1>
                        <p class="text-pink-600 text-lg italic">Your Daily Dose of Glam</p>
                    </div>
                </div>
                <div class="flex justify-center space-x-6 text-pink-600">
                    <span class="flex items-center space-x-1 text-sm">
                        <i class="fas fa-heart"></i>
                        <span>Lifestyle</span>
                    </span>
                    <span class="flex items-center space-x-1 text-sm">
                        <i class="fas fa-star"></i>
                        <span>Fashion</span>
                    </span>
                    <span class="flex items-center space-x-1 text-sm">
                        <i class="fas fa-gem"></i>
                        <span>Beauty</span>
                    </span>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="bg-white/95 backdrop-blur-sm shadow-lg border-b border-pink-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-2">
                    <div class="w-2 h-2 lifestyle-gradient rounded-full"></div>
                    <span class="text-pink-600 font-semibold text-sm">TRENDING NOW</span>
                </div>
                
                <div class="hidden md:flex items-center space-x-2">
                    <a href="{{ route('home') }}" class="px-4 py-2 rounded-lg text-gray-700 hover:text-pink-600 hover:bg-pink-50 font-medium transition-all duration-200 flex items-center space-x-1">
                        <i class="fas fa-home text-sm"></i>
                        <span>Home</span>
                    </a>
                    <a href="#" class="px-4 py-2 rounded-lg text-gray-700 hover:text-pink-600 hover:bg-pink-50 font-medium transition-all duration-200 flex items-center space-x-1">
                        <i class="fas fa-star text-sm"></i>
                        <span>Celebrities</span>
                    </a>
                    <a href="#" class="px-4 py-2 rounded-lg text-gray-700 hover:text-pink-600 hover:bg-pink-50 font-medium transition-all duration-200 flex items-center space-x-1">
                        <i class="fas fa-tshirt text-sm"></i>
                        <span>Fashion</span>
                    </a>
                    <a href="#" class="px-4 py-2 rounded-lg text-gray-700 hover:text-pink-600 hover:bg-pink-50 font-medium transition-all duration-200 flex items-center space-x-1">
                        <i class="fas fa-spa text-sm"></i>
                        <span>Beauty</span>
                    </a>
                    <a href="#" class="px-4 py-2 rounded-lg text-gray-700 hover:text-pink-600 hover:bg-pink-50 font-medium transition-all duration-200 flex items-center space-x-1">
                        <i class="fas fa-fire text-sm"></i>
                        <span>Trending</span>
                    </a>
                </div>

                <div class="flex items-center space-x-4">
                    <!-- Search Button -->
                    <button class="p-2 rounded-lg text-pink-600 hover:bg-pink-50 transition-all duration-200">
                        <i class="fas fa-search"></i>
                    </button>
                    
                    <!-- Mobile Menu Button -->
                    <button id="mobileMenuBtn" class="md:hidden p-2 rounded-lg text-pink-600 hover:bg-pink-50 transition-all duration-200">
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
                    <h3 class="text-xl font-display font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">Menu</h3>
                    <button id="closeMobileMenu" class="p-2 rounded-lg text-gray-600 hover:text-gray-900 hover:bg-pink-50">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <nav class="space-y-2">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:bg-pink-50 hover:text-pink-600 transition-colors">
                        <i class="fas fa-home"></i>
                        <span>Home</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:bg-pink-50 hover:text-pink-600 transition-colors">
                        <i class="fas fa-star"></i>
                        <span>Celebrities</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:bg-pink-50 hover:text-pink-600 transition-colors">
                        <i class="fas fa-tshirt"></i>
                        <span>Fashion</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:bg-pink-50 hover:text-pink-600 transition-colors">
                        <i class="fas fa-spa"></i>
                        <span>Beauty</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:bg-pink-50 hover:text-pink-600 transition-colors">
                        <i class="fas fa-fire"></i>
                        <span>Trending</span>
                    </a>
                </nav>
                
                <div class="mt-8 pt-6 border-t border-pink-100">
                    <div class="lifestyle-gradient rounded-lg p-4 text-white">
                        <h4 class="font-semibold mb-2">Dapatkan Update</h4>
                        <p class="text-pink-100 text-sm mb-3">Berita lifestyle terbaru</p>
                        <button class="w-full bg-white text-pink-600 py-2 rounded-lg font-medium text-sm hover:bg-pink-50 transition-colors">
                            Subscribe
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    {{-- Blogroll Section --}}
    <section class="bg-gradient-to-r from-pink-50 to-purple-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-lg p-8 border border-pink-200">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="w-10 h-10 bg-gradient-to-r from-pink-500 to-purple-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-link text-white"></i>
                    </div>
                    <h3 class="text-xl font-display font-bold text-pink-900">Partner Links</h3>
                </div>
                <x-theme-blogroll :site="$currentSite" theme="lifestyle-buzz" />
            </div>
        </div>
    </section>

    <!-- Lifestyle Footer -->
    <footer class="bg-gradient-to-r from-pink-600 via-purple-600 to-pink-600 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="text-center">
                <div class="flex items-center justify-center space-x-4 mb-6">
                    <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                        <i class="fas fa-sparkles text-white text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-display font-bold">{{ $currentSite->name ?? 'Lifestyle Buzz' }}</h3>
                        <p class="text-pink-200">Your Daily Dose of Glam</p>
                    </div>
                </div>
                <div class="flex justify-center space-x-6 mb-6">
                    <a href="#" class="w-12 h-12 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl flex items-center justify-center transition-colors">
                        <i class="fab fa-instagram text-xl"></i>
                    </a>
                    <a href="#" class="w-12 h-12 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl flex items-center justify-center transition-colors">
                        <i class="fab fa-tiktok text-xl"></i>
                    </a>
                    <a href="#" class="w-12 h-12 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl flex items-center justify-center transition-colors">
                        <i class="fab fa-youtube text-xl"></i>
                    </a>
                    <a href="#" class="w-12 h-12 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl flex items-center justify-center transition-colors">
                        <i class="fab fa-pinterest text-xl"></i>
                    </a>
                </div>
                <div class="border-t border-white/20 pt-6 text-sm text-pink-200">
                    &copy; {{ date('Y') }} {{ $currentSite->name }}. Made with 💖 for lifestyle lovers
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