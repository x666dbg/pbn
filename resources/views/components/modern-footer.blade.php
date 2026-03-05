@props(['site'])

@php
    $footerLinks = $site->links()->where('type', 'footer')->where('is_active', true)->get();
    $categories = $site->posts()->where('is_published', true)->select('category')->distinct()->limit(5)->pluck('category');
@endphp

<footer class="bg-gray-900 text-white relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.15) 1px, transparent 0); background-size: 20px 20px;"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Main Footer Content -->
        <div class="py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Column 1: Brand -->
                <div class="lg:col-span-2">
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="bg-gradient-to-r from-blue-600 to-purple-600 p-3 rounded-xl">
                            <i class="fas fa-newspaper text-white text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-display font-bold text-white">{{ $site->name }}</h3>
                            <p class="text-blue-400 text-sm">Sumber Informasi Terpercaya</p>
                        </div>
                    </div>
                    <p class="text-gray-300 leading-relaxed mb-6 max-w-md">
                        Portal berita terpercaya yang menyajikan informasi terkini, akurat, dan berimbang. 
                        Kami berkomitmen memberikan wawasan mendalam bagi pembaca setia kami.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gray-800 hover:bg-blue-600 rounded-lg flex items-center justify-center transition-colors duration-200">
                            <i class="fab fa-facebook-f text-white"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 hover:bg-blue-400 rounded-lg flex items-center justify-center transition-colors duration-200">
                            <i class="fab fa-twitter text-white"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 hover:bg-pink-600 rounded-lg flex items-center justify-center transition-colors duration-200">
                            <i class="fab fa-instagram text-white"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 hover:bg-red-600 rounded-lg flex items-center justify-center transition-colors duration-200">
                            <i class="fab fa-youtube text-white"></i>
                        </a>
                    </div>
                </div>

                <!-- Column 2: Categories -->
                <div>
                    <h4 class="text-lg font-display font-bold text-white mb-6 flex items-center">
                        <i class="fas fa-folder-open text-blue-400 mr-2"></i>
                        Kategori
                    </h4>
                    <ul class="space-y-3">
                        @foreach($categories as $category)
                            <li>
                                <a href="#" class="text-gray-300 hover:text-blue-400 transition-colors duration-200 flex items-center group">
                                    <i class="fas fa-chevron-right text-xs text-blue-400 mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                    {{ $category }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Column 3: Links -->
                <div>
                    <h4 class="text-lg font-display font-bold text-white mb-6 flex items-center">
                        <i class="fas fa-link text-blue-400 mr-2"></i>
                        Tautan Cepat
                    </h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-300 hover:text-blue-400 transition-colors duration-200 flex items-center group">
                            <i class="fas fa-chevron-right text-xs text-blue-400 mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                            Tentang Kami
                        </a></li>
                        <li><a href="#" class="text-gray-300 hover:text-blue-400 transition-colors duration-200 flex items-center group">
                            <i class="fas fa-chevron-right text-xs text-blue-400 mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                            Kontak
                        </a></li>
                        <li><a href="#" class="text-gray-300 hover:text-blue-400 transition-colors duration-200 flex items-center group">
                            <i class="fas fa-chevron-right text-xs text-blue-400 mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                            Redaksi
                        </a></li>
                        <li><a href="#" class="text-gray-300 hover:text-blue-400 transition-colors duration-200 flex items-center group">
                            <i class="fas fa-chevron-right text-xs text-blue-400 mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                            Pedoman Media Siber
                        </a></li>
                        <li><a href="#" class="text-gray-300 hover:text-blue-400 transition-colors duration-200 flex items-center group">
                            <i class="fas fa-chevron-right text-xs text-blue-400 mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                            Kebijakan Privasi
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Partner Links -->
        @if($footerLinks->count() > 0)
        <div class="border-t border-gray-800 py-8">
            <h4 class="text-lg font-display font-bold text-white mb-4 text-center">Partner Kami</h4>
            <div class="flex flex-wrap justify-center gap-6">
                @foreach($footerLinks as $link)
                    <a href="{{ $link->url }}" target="_blank" class="text-gray-400 hover:text-blue-400 transition-colors duration-200">
                        {{ $link->title }}
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Bottom Bar -->
        <div class="border-t border-gray-800 py-6">
            <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                <div class="text-gray-400 text-sm">
                    &copy; {{ date('Y') }} {{ $site->name }}. All rights reserved.
                </div>
                <div class="flex items-center space-x-6 text-sm text-gray-400">
                    <a href="#" class="hover:text-blue-400 transition-colors">Syarat & Ketentuan</a>
                    <a href="#" class="hover:text-blue-400 transition-colors">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-blue-400 transition-colors">Pasang Iklan</a>
                </div>
            </div>
        </div>
    </div>
</footer>