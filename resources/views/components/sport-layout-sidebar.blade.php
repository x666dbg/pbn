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
            {{-- Sport Hero Section --}}
            @if($posts->count() > 0)
                @php $featured = $posts->first(); @endphp
                <section class="animate-fade-in">
                    <div class="relative bg-gradient-to-r from-{{ $primary }}-600 via-{{ $secondary }}-600 to-{{ $primary }}-600 rounded-3xl overflow-hidden shadow-2xl">
                        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.05"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
                        
                        @if($featured->image)
                            <div class="relative">
                                <img src="{{ $featured->image }}" alt="{{ $featured->title }}" class="w-full h-96 object-cover mix-blend-overlay opacity-80">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                                <div class="absolute top-6 left-6">
                                    <span class="bg-white/90 text-{{ $primary }}-700 px-4 py-2 rounded-full text-sm font-bold uppercase tracking-wide">
                                        <i class="fas fa-trophy mr-2"></i>BREAKING
                                    </span>
                                </div>
                            </div>
                        @endif
                        
                        <div class="p-8 {{ $featured->image ? '-mt-32 relative z-10' : '' }}">
                            <div class="bg-white/95 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
                                <div class="flex items-center space-x-4 mb-4">
                                    <div class="w-12 h-12 bg-gradient-to-r from-{{ $primary }}-600 to-{{ $secondary }}-600 rounded-full flex items-center justify-center">
                                        <i class="fas fa-running text-white"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-{{ $primary }}-700">Sports Desk</p>
                                        <p class="text-xs text-{{ $primary }}-600">{{ $featured->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <h2 class="text-4xl font-bold text-gray-900 mb-4 leading-tight">
                                    <a href="{{ route('post.show', $featured->slug) }}" class="hover:text-{{ $primary }}-700 transition-colors duration-200">
                                        {{ $featured->title }}
                                    </a>
                                </h2>
                                <p class="text-gray-600 leading-relaxed mb-6 text-lg">{{ Str::limit(strip_tags($featured->content), 250) }}</p>
                                <div class="flex items-center justify-between">
                                    <a href="{{ route('post.show', $featured->slug) }}" class="inline-flex items-center space-x-2 bg-gradient-to-r from-{{ $primary }}-600 to-{{ $secondary }}-600 text-white px-6 py-3 rounded-full font-bold hover:shadow-lg transition-all duration-200 hover:scale-105">
                                        <span>FULL STORY</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                    <div class="flex items-center space-x-4 text-sm text-{{ $primary }}-600">
                                        <span class="flex items-center space-x-1">
                                            <i class="far fa-clock"></i>
                                            <span>{{ $featured->created_at->format('d M Y') }}</span>
                                        </span>
                                        <span class="flex items-center space-x-1">
                                            <i class="fas fa-fire"></i>
                                            <span>{{ rand(1000, 5000) }}</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif

            {{-- Sport Grid Layout --}}
            <section class="animate-fade-in">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 flex items-center space-x-3">
                        <div class="w-1 h-8 bg-gradient-to-b from-{{ $primary }}-600 to-{{ $secondary }}-600 rounded-full"></div>
                        <span>LATEST SCORES</span>
                        <i class="fas fa-medal text-{{ $primary }}-600"></i>
                    </h2>
                    <a href="#" class="text-{{ $primary }}-600 hover:text-{{ $primary }}-700 font-bold text-sm flex items-center space-x-1">
                        <span>VIEW ALL</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($posts->skip(1) as $post)
                        <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift group border-2 border-transparent hover:border-{{ $primary }}-200">
                            @if($post->image)
                                <div class="relative overflow-hidden">
                                    <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                </div>
                            @endif
                            <div class="p-6">
                                <div class="flex items-center space-x-2 mb-3">
                                    <span class="bg-{{ $primary }}-100 text-{{ $primary }}-800 text-xs px-2 py-1 rounded-full font-bold">
                                        {{ $post->category ?? 'SPORTS' }}
                                    </span>
                                    <span class="text-{{ $primary }}-400 text-xs">•</span>
                                    <span class="text-{{ $primary }}-600 text-xs font-bold">{{ $post->created_at->diffForHumans() }}</span>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 mb-3 leading-tight group-hover:text-{{ $primary }}-700 transition-colors">
                                    <a href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a>
                                </h3>
                                <p class="text-gray-600 text-sm mb-4 leading-relaxed">{{ Str::limit(strip_tags($post->content), 120) }}</p>
                                <div class="flex items-center justify-between">
                                    <a href="{{ route('post.show', $post->slug) }}" class="inline-flex items-center space-x-2 text-{{ $primary }}-600 hover:text-{{ $primary }}-700 font-bold text-sm group">
                                        <span>READ MORE</span>
                                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                                    </a>
                                    <div class="flex items-center space-x-3 text-xs text-{{ $primary }}-600">
                                        <span class="flex items-center space-x-1">
                                            <i class="far fa-eye"></i>
                                            <span>{{ rand(2000, 8000) }}</span>
                                        </span>
                                        <span class="flex items-center space-x-1">
                                            <i class="fas fa-comment"></i>
                                            <span>{{ rand(10, 50) }}</span>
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
            {{-- Sport Highlights --}}
            <div class="bg-gradient-to-r from-{{ $primary }}-100 to-{{ $secondary }}-100 rounded-2xl p-6 border-2 border-{{ $primary }}-200">
                <h3 class="text-xl font-bold text-{{ $primary }}-800 mb-4 flex items-center space-x-2">
                    <i class="fas fa-trophy"></i>
                    <span>HIGHLIGHTS</span>
                </h3>
                <div class="space-y-4">
                    @foreach($posts->take(4) as $post)
                        <div class="group">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="w-6 h-6 bg-{{ $primary }}-600 rounded-full flex items-center justify-center text-white font-bold text-xs">
                                        {{ $loop->iteration }}
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-semibold text-gray-900 mb-1">
                                        <a href="{{ route('post.show', $post->slug) }}" class="line-clamp-2">
                                            {{ $post->title }}
                                        </a>
                                    </h4>
                                    <div class="flex items-center space-x-3 text-xs text-{{ $primary }}-600">
                                        <span>{{ $post->created_at->diffForHumans() }}</span>
                                        <span>•</span>
                                        <span>{{ rand(1000, 5000) }} views</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Blogroll Component --}}
            <x-theme-blogroll :site="$currentSite" theme="sport-mania" />
        </div>
    </div>
</div>