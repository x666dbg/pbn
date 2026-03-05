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
            {{-- Minimalist Hero Section --}}
            @if($posts->count() > 0)
                @php $featured = $posts->first(); @endphp
                <section class="animate-fade-in">
                    <div class="bg-white rounded-none border-l-4 border-{{ $primary }}-600 shadow-sm">
                        <div class="flex flex-col lg:flex-row">
                            @if($featured->image)
                                <div class="lg:w-1/2">
                                    <img src="{{ $featured->image }}" alt="{{ $featured->title }}" class="w-full h-96 object-cover">
                                </div>
                            @endif
                            
                            <div class="p-8 lg:w-1/2 flex flex-col justify-center">
                                <div class="mb-4">
                                    <span class="bg-{{ $primary }}-100 text-{{ $primary }}-800 text-xs px-3 py-1 font-medium tracking-wider">
                                        {{ strtoupper($featured->category ?? 'FEATURED') }}
                                    </span>
                                </div>
                                <h2 class="text-3xl font-display font-light text-gray-900 mb-4 leading-tight">
                                    <a href="{{ route('post.show', $featured->slug) }}" class="hover:text-{{ $primary }}-600 transition-colors">
                                        {{ $featured->title }}
                                    </a>
                                </h2>
                                <p class="text-gray-600 leading-relaxed mb-6">{{ Str::limit(strip_tags($featured->content), 200) }}</p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-4 text-sm text-gray-500">
                                        <span>{{ $featured->created_at->format('d M Y') }}</span>
                                        <span class="text-gray-300">•</span>
                                        <span>{{ rand(3, 8) }} min read</span>
                                    </div>
                                    <a href="{{ route('post.show', $featured->slug) }}" class="text-{{ $primary }}-600 hover:text-{{ $primary }}-700 font-medium text-sm">
                                        CONTINUE READING →
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif

            {{-- Latest News Section --}}
            <section class="animate-fade-in">
                <div class="mb-8">
                    <h2 class="text-xl font-display font-light text-gray-900 tracking-wider">LATEST ARTICLES</h2>
                    <div class="w-16 h-0.5 bg-{{ $primary }}-600 mt-2"></div>
                </div>
                
                <div class="space-y-6">
                    @foreach($posts->skip(1) as $post)
                        <article class="bg-white border border-gray-200 hover:border-{{ $primary }}-300 transition-all duration-200">
                            <div class="flex flex-col md:flex-row">
                                @if($post->image)
                                    <div class="md:w-48 md:h-32 flex-shrink-0">
                                        <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                                    </div>
                                @endif
                                
                                <div class="p-6 flex-1">
                                    <div class="mb-2">
                                        <span class="text-xs text-gray-500 uppercase tracking-wider">{{ $post->category ?? 'ARTICLE' }}</span>
                                    </div>
                                    <h3 class="text-lg font-display font-normal text-gray-900 mb-2">
                                        <a href="{{ route('post.show', $post->slug) }}" class="hover:text-{{ $primary }}-600">
                                            {{ $post->title }}
                                        </a>
                                    </h3>
                                    <p class="text-gray-600 text-sm leading-relaxed mb-4">{{ Str::limit(strip_tags($post->content), 150) }}</p>
                                    <div class="flex items-center justify-between text-xs text-gray-500">
                                        <span>{{ $post->created_at->diffForHumans() }}</span>
                                        <span>{{ rand(3, 6) }} min read</span>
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
            {{-- Editor's Pick --}}
            <div class="bg-white border border-gray-200 p-6">
                <h3 class="text-sm font-display font-medium text-gray-900 tracking-wider mb-4">EDITOR'S PICK</h3>
                @foreach($posts->take(3) as $post)
                    <div class="mb-4 pb-4 border-b border-gray-100 last:border-b-0 last:pb-0 last:mb-0">
                        <h4 class="text-sm font-medium text-gray-900 mb-1">
                            <a href="{{ route('post.show', $post->slug) }}" class="hover:text-{{ $primary }}-600">
                                {{ Str::limit($post->title, 60) }}
                            </a>
                        </h4>
                        <p class="text-xs text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Newsletter --}}
            <div class="bg-gray-50 border border-gray-200 p-6">
                <h3 class="text-sm font-display font-medium text-gray-900 tracking-wider mb-4">NEWSLETTER</h3>
                <p class="text-sm text-gray-600 mb-4">Get the latest news delivered to your inbox.</p>
                <form class="space-y-3">
                    <input type="email" placeholder="Enter your email" class="w-full px-3 py-2 border border-gray-300 text-sm focus:outline-none focus:border-{{ $primary }}-500">
                    <button type="submit" class="w-full bg-{{ $primary }}-600 text-white py-2 text-sm font-medium hover:bg-{{ $primary }}-700 transition-colors">
                        SUBSCRIBE
                    </button>
                </form>
            </div>

            {{-- Blogroll Component --}}
            <x-theme-blogroll :site="$currentSite" theme="modern" />
        </div>
    </div>
</div>