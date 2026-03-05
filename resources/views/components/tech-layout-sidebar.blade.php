@props(['theme', 'posts', 'currentSite'])

@php
    $themeConfig = config('themes.' . $theme);
    $primary = $themeConfig['colors']['primary'];
    $secondary = $themeConfig['colors']['secondary'];
    $text = $themeConfig['colors']['text'];
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 bg-gradient-to-br from-gray-900 to-black">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Main Content --}}
        <div class="lg:col-span-2 space-y-8">
            {{-- Futuristic Hero Section --}}
            @if($posts->count() > 0)
                @php $featured = $posts->first(); @endphp
                <section class="animate-fade-in">
                    <div class="relative bg-gradient-to-r from-{{ $primary }}-900 via-{{ $primary }}-800 to-{{ $secondary }}-900 rounded-2xl overflow-hidden border border-{{ $primary }}-700">
                        <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_50%,rgba(6,182,212,0.1),transparent_70%)]"></div>
                        <div class="absolute top-0 left-0 w-full h-px bg-gradient-to-r from-transparent via-{{ $primary }}-500 to-transparent"></div>
                        
                        @if($featured->image)
                            <div class="relative">
                                <img src="{{ $featured->image }}" alt="{{ $featured->title }}" class="w-full h-96 object-cover opacity-80">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                                <div class="absolute top-6 left-6">
                                    <span class="bg-{{ $primary }}-500/20 backdrop-blur-sm text-{{ $primary }}-300 px-4 py-2 rounded-lg text-sm font-mono border border-{{ $primary }}-500/30">
                                        <i class="fas fa-microchip mr-2"></i>FEATURED
                                    </span>
                                </div>
                            </div>
                        @endif
                        
                        <div class="p-8 {{ $featured->image ? '-mt-32 relative z-10' : '' }}">
                            <div class="bg-black/50 backdrop-blur-sm rounded-xl p-6 border border-{{ $primary }}-500/20">
                                <div class="flex items-center space-x-4 mb-4">
                                    <div class="w-12 h-12 bg-gradient-to-r from-{{ $primary }}-600 to-{{ $secondary }}-600 rounded-lg flex items-center justify-center shadow-lg">
                                        <i class="fas fa-robot text-white"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-mono text-{{ $primary }}-300">TECH ANALYST</p>
                                        <p class="text-xs text-gray-400">{{ $featured->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <h2 class="text-3xl font-mono font-bold text-white mb-4 leading-tight">
                                    <a href="{{ route('post.show', $featured->slug) }}" class="hover:text-{{ $primary }}-300 transition-colors duration-200">
                                        {{ $featured->title }}
                                    </a>
                                </h2>
                                <p class="text-gray-300 leading-relaxed mb-6">{{ Str::limit(strip_tags($featured->content), 200) }}</p>
                                <div class="flex items-center justify-between">
                                    <a href="{{ route('post.show', $featured->slug) }}" class="inline-flex items-center space-x-2 bg-gradient-to-r from-{{ $primary }}-600 to-{{ $secondary }}-600 text-white px-6 py-3 rounded-lg font-mono hover:shadow-lg transition-all duration-200 hover:scale-105">
                                        <span>READ FULL ARTICLE</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                    <div class="flex items-center space-x-4 text-sm text-gray-400">
                                        <span class="flex items-center space-x-1">
                                            <i class="far fa-clock"></i>
                                            <span>{{ $featured->created_at->format('d M Y') }}</span>
                                        </span>
                                        <span class="flex items-center space-x-1">
                                            <i class="fas fa-eye"></i>
                                            <span>{{ rand(500, 2000) }}</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif

            {{-- Tech Grid with Hologram Effect --}}
            <section class="animate-fade-in">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-2xl font-mono font-bold text-{{ $primary }}-300 flex items-center space-x-3">
                        <div class="w-1 h-8 bg-gradient-to-b from-{{ $primary }}-400 to-{{ $secondary }}-400 rounded-full"></div>
                        <span>LATEST TECH</span>
                        <i class="fas fa-satellite-dish text-{{ $primary }}-400"></i>
                    </h2>
                    <a href="#" class="text-{{ $primary }}-400 hover:text-{{ $primary }}-300 font-mono text-sm flex items-center space-x-1">
                        <span>VIEW ALL</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($posts->skip(1) as $post)
                        <article class="bg-gray-800/50 backdrop-blur-sm rounded-xl border border-gray-700 hover:border-{{ $primary }}-500/50 transition-all duration-300 hover:shadow-lg hover:shadow-{{ $primary }}-500/20 group">
                            @if($post->image)
                                <div class="relative overflow-hidden rounded-t-xl">
                                    <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/80 via-transparent to-transparent"></div>
                                    <div class="absolute top-4 left-4">
                                        <span class="bg-{{ $primary }}-500/20 backdrop-blur-sm text-{{ $primary }}-300 px-3 py-1 rounded-lg text-xs font-mono border border-{{ $primary }}-500/30">
                                            {{ strtoupper($post->category ?? 'TECH') }}
                                        </span>
                                    </div>
                                </div>
                            @else
                                <div class="h-48 bg-gradient-to-br from-gray-800 to-gray-900 flex items-center justify-center border-b border-gray-700">
                                    <div class="text-center">
                                        <i class="fas fa-microchip text-4xl text-{{ $primary }}-400 mb-4"></i>
                                        <p class="text-{{ $primary }}-300 font-mono text-sm">{{ strtoupper($post->category ?? 'TECH') }}</p>
                                    </div>
                                </div>
                            @endif
                            
                            <div class="p-6">
                                <div class="flex items-center space-x-2 mb-3">
                                    <span class="text-{{ $primary }}-400 text-xs font-mono"><i class="far fa-clock"></i> {{ $post->created_at->diffForHumans() }}</span>
                                    <span class="text-gray-600 text-xs">•</span>
                                    <span class="text-gray-500 text-xs font-mono">{{ rand(5, 15) }} MIN READ</span>
                                </div>
                                <h3 class="text-lg font-mono font-semibold text-white mb-3 leading-tight group-hover:text-{{ $primary }}-300 transition-colors">
                                    <a href="{{ route('post.show', $post->slug) }}" class="line-clamp-3">{{ $post->title }}</a>
                                </h3>
                                <p class="text-gray-400 text-sm mb-4 leading-relaxed line-clamp-3">{{ Str::limit(strip_tags($post->content), 120) }}</p>
                                <div class="flex items-center justify-between">
                                    <a href="{{ route('post.show', $post->slug) }}" class="inline-flex items-center space-x-2 text-{{ $primary }}-400 hover:text-{{ $primary }}-300 font-mono text-sm group">
                                        <span>READ MORE</span>
                                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                                    </a>
                                    <div class="flex items-center space-x-2">
                                        <button class="p-2 rounded-lg text-gray-500 hover:text-{{ $primary }}-400 hover:bg-gray-700 transition-colors">
                                            <i class="far fa-bookmark"></i>
                                        </button>
                                        <button class="p-2 rounded-lg text-gray-500 hover:text-{{ $primary }}-400 hover:bg-gray-700 transition-colors">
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
            {{-- Tech Highlights --}}
            <div class="bg-gray-800/50 backdrop-blur-sm rounded-xl border border-gray-700 p-6">
                <h3 class="text-lg font-mono font-bold text-{{ $primary }}-300 mb-4 flex items-center space-x-2">
                    <i class="fas fa-microchip"></i>
                    <span>TECH HIGHLIGHTS</span>
                </h3>
                <div class="space-y-4">
                    @foreach($posts->take(4) as $post)
                        <div class="group">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="w-6 h-6 bg-{{ $primary }}-600 rounded-lg flex items-center justify-center text-white font-mono text-xs">
                                        {{ $loop->iteration }}
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-mono font-semibold text-white mb-1">
                                        <a href="{{ route('post.show', $post->slug) }}" class="line-clamp-2 hover:text-{{ $primary }}-300">
                                            {{ $post->title }}
                                        </a>
                                    </h4>
                                    <div class="flex items-center space-x-3 text-xs text-gray-400">
                                        <span>{{ $post->created_at->diffForHumans() }}</span>
                                        <span>•</span>
                                        <span>{{ rand(100, 500) }} views</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Blogroll Component --}}
            <x-theme-blogroll :site="$currentSite" theme="tech-daily" />
        </div>
    </div>
</div>