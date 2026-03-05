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
            {{-- Hero Section - Glamour Style --}}
            @if($posts->count() > 0)
                @php $featured = $posts->first(); @endphp
                <section class="animate-fade-in">
                    <div class="relative bg-gradient-to-br from-pink-100 via-purple-50 to-pink-50 rounded-3xl shadow-2xl overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br from-pink-200/30 via-purple-200/20 to-pink-200/30"></div>
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-pink-400 to-purple-400 rounded-full -mr-16 -mt-16 opacity-20"></div>
                        <div class="absolute bottom-0 left-0 w-24 h-24 bg-gradient-to-br from-purple-400 to-pink-400 rounded-full -ml-12 -mb-12 opacity-20"></div>
                        
                        @if($featured->image)
                            <div class="relative">
                                <img src="{{ $featured->image }}" alt="{{ $featured->title }}" class="w-full h-96 object-cover rounded-t-3xl">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent rounded-t-3xl"></div>
                                <div class="absolute top-6 left-6">
                                    <span class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-4 py-2 rounded-full text-sm font-bold uppercase tracking-wide shadow-lg">
                                        <i class="fas fa-crown mr-2"></i>Featured
                                    </span>
                                </div>
                            </div>
                        @endif
                        
                        <div class="p-8 relative z-10">
                            <div class="flex items-center space-x-4 mb-4">
                                <div class="w-12 h-12 bg-gradient-to-r from-pink-500 to-purple-500 rounded-full flex items-center justify-center shadow-lg">
                                    <i class="fas fa-sparkles text-white"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-pink-700">Lifestyle Editor</p>
                                    <p class="text-xs text-pink-600">{{ $featured->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <h2 class="text-4xl font-display font-bold text-gray-900 mb-4 leading-tight">
                                <a href="{{ route('post.show', $featured->slug) }}" class="hover:text-pink-600 transition-colors duration-200">
                                    {{ $featured->title }}
                                </a>
                            </h2>
                            <p class="text-gray-700 leading-relaxed mb-6 text-lg">{{ Str::limit(strip_tags($featured->content), 250) }}</p>
                            <div class="flex items-center justify-between">
                                <a href="{{ route('post.show', $featured->slug) }}" class="inline-flex items-center space-x-2 bg-gradient-to-r from-pink-500 to-purple-500 text-white px-6 py-3 rounded-full font-medium hover:shadow-lg transition-all duration-200 hover:scale-105">
                                    <span>Baca Selengkapnya</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                                <div class="flex items-center space-x-4 text-sm text-gray-600">
                                    <span class="flex items-center space-x-1">
                                        <i class="far fa-clock"></i>
                                        <span>{{ $featured->created_at->format('d M Y') }}</span>
                                    </span>
                                    <span class="flex items-center space-x-1">
                                        <i class="far fa-heart"></i>
                                        <span>{{ rand(100, 999) }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif

            {{-- Masonry Grid for Lifestyle Content --}}
            <section class="animate-fade-in">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-3xl font-display font-bold text-gray-900 flex items-center space-x-3">
                        <div class="w-2 h-10 bg-gradient-to-b from-pink-500 to-purple-500 rounded-full"></div>
                        <span>Trending Now</span>
                        <i class="fas fa-fire text-pink-500"></i>
                    </h2>
                    <a href="#" class="text-pink-600 hover:text-pink-700 font-medium text-sm flex items-center space-x-1">
                        <span>Lihat Semua</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($posts->skip(1) as $index => $post)
                        @php
                            $cardHeight = $index % 3 === 0 ? 'h-80' : ($index % 3 === 1 ? 'h-72' : 'h-96');
                            $gradientClasses = ['from-pink-100 to-purple-100', 'from-purple-100 to-pink-100', 'from-pink-50 to-purple-50'];
                            $gradient = $gradientClasses[$index % 3];
                        @endphp
                        <article class="bg-white rounded-2xl shadow-xl overflow-hidden hover-lift group relative">
                            @if($post->image)
                                <div class="relative overflow-hidden {{ $cardHeight }}">
                                    <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                    <div class="absolute top-4 left-4">
                                        <span class="bg-white/90 backdrop-blur-sm text-pink-600 px-3 py-1 rounded-full text-xs font-medium">
                                            {{ $post->category ?? 'Lifestyle' }}
                                        </span>
                                    </div>
                                </div>
                            @else
                                <div class="{{ $cardHeight }} bg-gradient-to-br {{ $gradient }} flex items-center justify-center">
                                    <div class="text-center p-6">
                                        <i class="fas fa-image text-4xl text-pink-300 mb-4"></i>
                                        <p class="text-pink-600 font-medium">{{ $post->category ?? 'Lifestyle' }}</p>
                                    </div>
                                </div>
                            @endif
                            
                            <div class="p-6">
                                <div class="flex items-center space-x-2 mb-3">
                                    <span class="text-pink-400 text-xs"><i class="far fa-clock"></i> {{ $post->created_at->diffForHumans() }}</span>
                                    <span class="text-pink-300 text-xs">•</span>
                                    <span class="text-pink-400 text-xs"><i class="far fa-heart"></i> {{ rand(50, 300) }}</span>
                                </div>
                                <h3 class="text-lg font-display font-semibold text-gray-900 mb-3 leading-tight group-hover:text-pink-600 transition-colors">
                                    <a href="{{ route('post.show', $post->slug) }}" class="line-clamp-3">{{ $post->title }}</a>
                                </h3>
                                <p class="text-gray-600 text-sm mb-4 leading-relaxed line-clamp-3">{{ Str::limit(strip_tags($post->content), 120) }}</p>
                                <div class="flex items-center justify-between">
                                    <a href="{{ route('post.show', $post->slug) }}" class="inline-flex items-center space-x-2 text-pink-600 hover:text-pink-700 font-medium text-sm group">
                                        <span>Read More</span>
                                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                                    </a>
                                    <div class="flex items-center space-x-2">
                                        <button class="p-2 rounded-full text-pink-400 hover:text-pink-600 hover:bg-pink-50 transition-colors">
                                            <i class="far fa-bookmark"></i>
                                        </button>
                                        <button class="p-2 rounded-full text-pink-400 hover:text-pink-600 hover:bg-pink-50 transition-colors">
                                            <i class="far fa-share-alt"></i>
                                        </button>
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
            {{-- Trending Widget --}}
            <div class="bg-white rounded-2xl shadow-xl p-6 border-l-4 border-gradient-to-b border-pink-500 hover-lift">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="w-10 h-10 bg-gradient-to-r from-pink-500 to-purple-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-fire text-white"></i>
                    </div>
                    <h3 class="text-xl font-display font-bold text-gray-900">Trending Now</h3>
                </div>
                <div class="space-y-4">
                    @foreach($posts->take(5) as $index => $post)
                    <article class="group">
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-gradient-to-r from-pink-500 to-purple-500 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                    {{ $loop->iteration }}
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-semibold text-gray-900 mb-2">
                                    <a href="{{ route('post.show', $post->slug) }}" class="line-clamp-2">
                                        {{ $post->title }}
                                    </a>
                                </h4>
                                <div class="flex items-center space-x-3 text-xs text-gray-500">
                                    <span class="flex items-center space-x-1">
                                        <i class="far fa-clock"></i>
                                        <span>{{ $post->created_at->diffForHumans() }}</span>
                                    </span>
                                    <span class="flex items-center space-x-1">
                                        <i class="far fa-eye"></i>
                                        <span>{{ rand(500, 2000) }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        @if(!$loop->last)
                            <div class="border-b border-gray-100 mt-4"></div>
                        @endif
                    </article>
                    @endforeach
                </div>
            </div>

            {{-- Newsletter Widget --}}
            <div class="bg-gradient-to-br from-pink-600 to-purple-600 rounded-2xl shadow-xl p-6 text-white hover-lift">
                <div class="text-center mb-6">
                    <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-envelope text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-display font-bold mb-2">Berlangganan Newsletter</h3>
                    <p class="text-pink-100 text-sm">Dapatkan berita lifestyle terbaru</p>
                </div>
                <form class="space-y-3">
                    <input type="email" placeholder="Email Anda" class="w-full px-4 py-3 rounded-lg bg-white/20 backdrop-blur-sm border border-white/30 placeholder-pink-100 text-white focus:outline-none focus:ring-2 focus:ring-white/50">
                    <button type="submit" class="w-full bg-white text-pink-600 py-3 rounded-lg font-semibold hover:bg-pink-50 transition-colors duration-200">
                        Berlangganan
                    </button>
                </form>
                <p class="text-xs text-pink-100 text-center mt-4">Gratis, bisa berhenti kapan saja</p>
            </div>

            {{-- Blogroll Component --}}
            <x-theme-blogroll :site="$currentSite" theme="lifestyle-buzz" />
        </div>
    </div>
</div>