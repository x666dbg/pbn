@props(['theme', 'posts', 'currentSite'])

@php
    $themeConfig = config('themes.' . $theme);
    $primary = $themeConfig['colors']['primary'];
    $secondary = $themeConfig['colors']['secondary'];
    $text = $themeConfig['colors']['text'];
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Main Content --}}
        <div class="lg:col-span-2 space-y-8">
            {{-- Classic Hero Section --}}
            @if($posts->count() > 0)
                @php $featured = $posts->first(); @endphp
                <section class="animate-fade-in">
                    <div class="bg-white rounded-2xl shadow-xl classic-border overflow-hidden hover-lift">
                        @if($featured->image)
                            <div class="relative">
                                <img src="{{ $featured->image }}" alt="{{ $featured->title }}" class="w-full h-96 object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                                <div class="absolute top-6 left-6">
                                    <span class="bg-amber-800 text-white px-4 py-2 rounded-full text-sm font-bold uppercase tracking-wide">
                                        <i class="fas fa-star mr-2"></i>Utama
                                    </span>
                                </div>
                            </div>
                        @endif
                        <div class="p-8">
                            <div class="flex items-center space-x-4 mb-4">
                                <div class="w-12 h-12 bg-gradient-to-r from-amber-700 to-amber-800 rounded-full flex items-center justify-center">
                                    <i class="fas fa-quill text-white"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-amber-800">Editor Klasik</p>
                                    <p class="text-xs text-amber-600">{{ $featured->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <h2 class="text-4xl font-display font-bold text-amber-900 mb-4 leading-tight">
                                <a href="{{ route('post.show', $featured->slug) }}" class="hover:text-amber-700 transition-colors">
                                    {{ $featured->title }}
                                </a>
                            </h2>
                            <p class="text-amber-800 leading-relaxed mb-6 text-lg">{{ Str::limit(strip_tags($featured->content), 300) }}</p>
                            <div class="flex items-center justify-between">
                                <a href="{{ route('post.show', $featured->slug) }}" class="inline-flex items-center space-x-2 bg-gradient-to-r from-amber-700 to-amber-800 text-white px-6 py-3 rounded-lg font-medium hover:shadow-lg transition-all duration-200">
                                    <span>Baca Selengkapnya</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                                <div class="flex items-center space-x-4 text-sm text-amber-700">
                                    <span class="flex items-center space-x-1">
                                        <i class="far fa-clock"></i>
                                        <span>{{ $featured->created_at->format('d F Y') }}</span>
                                    </span>
                                    <span class="flex items-center space-x-1">
                                        <i class="far fa-eye"></i>
                                        <span>{{ rand(100, 999) }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif

            {{-- Latest Stories Section --}}
            <section class="animate-fade-in">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-display font-bold text-amber-900 flex items-center space-x-2">
                        <div class="w-1 h-8 bg-gradient-to-b from-amber-700 to-amber-800 rounded-full"></div>
                        <span>Cerita Terbaru</span>
                    </h2>
                    <a href="#" class="text-amber-700 hover:text-amber-800 font-medium text-sm flex items-center space-x-1">
                        <span>Lihat Semua</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($posts->skip(1) as $post)
                        <article class="bg-white rounded-xl shadow-lg classic-border overflow-hidden hover-lift group">
                            @if($post->image)
                                <div class="relative overflow-hidden">
                                    <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                                    <div class="absolute inset-0 bg-gradient-to-t from-amber-900/20 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                </div>
                            @endif
                            <div class="p-6">
                                <div class="flex items-center space-x-2 mb-3">
                                    <span class="bg-amber-100 text-amber-800 text-xs px-2 py-1 rounded-full font-medium">
                                        {{ $post->category ?? 'Berita' }}
                                    </span>
                                    <span class="text-amber-400 text-xs">•</span>
                                    <span class="text-amber-600 text-xs">{{ $post->created_at->diffForHumans() }}</span>
                                </div>
                                <h3 class="text-xl font-display font-semibold text-amber-900 mb-3 leading-tight group-hover:text-amber-700 transition-colors">
                                    <a href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a>
                                </h3>
                                <p class="text-amber-800 text-sm mb-4 leading-relaxed">{{ Str::limit(strip_tags($post->content), 120) }}</p>
                                <div class="flex items-center justify-between">
                                    <a href="{{ route('post.show', $post->slug) }}" class="inline-flex items-center space-x-2 text-amber-700 hover:text-amber-900 font-medium text-sm group">
                                        <span>Lanjutkan Membaca</span>
                                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                                    </a>
                                    <div class="flex items-center space-x-3 text-xs text-amber-600">
                                        <span class="flex items-center space-x-1">
                                            <i class="far fa-eye"></i>
                                            <span>{{ rand(50, 500) }}</span>
                                        </span>
                                        <span class="flex items-center space-x-1">
                                            <i class="far fa-comment"></i>
                                            <span>{{ rand(3, 15) }}</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        </div>

        {{-- Sidebar --}}
        <div class="lg:col-span-1 space-y-8">
            {{-- Classic Trending --}}
            <div class="bg-white rounded-xl shadow-lg classic-border p-6">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="w-10 h-10 bg-gradient-to-r from-amber-700 to-amber-800 rounded-full flex items-center justify-center">
                        <i class="fas fa-feather text-white"></i>
                    </div>
                    <h3 class="text-xl font-display font-bold text-amber-900">Trending Stories</h3>
                </div>
                <div class="space-y-4">
                    @foreach($posts->take(5) as $index => $post)
                    <article class="group">
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-gradient-to-r from-amber-600 to-amber-700 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                    {{ $loop->iteration }}
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-semibold text-amber-900 mb-2">
                                    <a href="{{ route('post.show', $post->slug) }}" class="line-clamp-2">
                                        {{ $post->title }}
                                    </a>
                                </h4>
                                <div class="flex items-center space-x-3 text-xs text-amber-600">
                                    <span class="flex items-center space-x-1">
                                        <i class="far fa-clock"></i>
                                        <span>{{ $post->created_at->diffForHumans() }}</span>
                                    </span>
                                    <span class="flex items-center space-x-1">
                                        <i class="far fa-eye"></i>
                                        <span>{{ rand(100, 999) }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        @if(!$loop->last)
                            <div class="border-b border-amber-100 mt-4"></div>
                        @endif
                    </article>
                    @endforeach
                </div>
            </div>

            {{-- Classic Newsletter --}}
            <div class="bg-gradient-to-br from-amber-100 to-orange-100 rounded-xl classic-border p-6">
                <h3 class="text-lg font-display font-bold text-amber-900 mb-4">Surat Kabar Digital</h3>
                <p class="text-sm text-amber-800 mb-4">Dapatkan edisi digital setiap pagi</p>
                <form class="space-y-3">
                    <input type="email" placeholder="Email Anda" class="w-full px-4 py-3 rounded-lg bg-white/70 border border-amber-200 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500">
                    <button type="submit" class="w-full bg-gradient-to-r from-amber-700 to-amber-800 text-white py-3 rounded-lg font-medium text-sm hover:shadow-lg transition-all">
                        Berlangganan
                    </button>
                </form>
                <p class="text-xs text-amber-600 text-center mt-4">Langganan gratis, berhenti kapan saja</p>
            </div>

            {{-- Blogroll Component --}}
            <x-theme-blogroll :site="$currentSite" theme="classic" />
        </div>
    </div>
</div>