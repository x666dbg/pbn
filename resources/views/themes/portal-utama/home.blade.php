@extends('themes.portal-utama.layout')

@section('seo_meta')
    @php
        $siteSchema = [
            "@context" => "https://schema.org",
            "@type" => "WebSite",
            "name" => $currentSite->name ?? 'Portal Utama',
            "url" => url('/'),
            "potentialAction" => [
                "@type" => "SearchAction",
                "target" => url('/search?q={search_term_string}'),
                "query-input" => "required name=search_term_string"
            ]
        ];

        $itemListElement = [];
        $position = 1;
        foreach($posts as $post) {
            $itemListElement[] = [
                "@type" => "ListItem",
                "position" => $position++,
                "url" => route('post.show', $post->slug),
                "name" => $post->title
            ];
        }

        $itemListSchema = [
            "@context" => "https://schema.org",
            "@type" => "ItemList",
            "itemListElement" => $itemListElement
        ];
    @endphp
    <script type="application/ld+json">
    {!! json_encode($siteSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
    <script type="application/ld+json">
    {!! json_encode($itemListSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 px-4 sm:px-6 lg:px-8 py-8">
    {{-- Main Content Column --}}
    <div class="lg:col-span-2 space-y-8">
        {{-- Hero Featured Post --}}
        @if($posts->count() > 0)
            @php $featured = $posts->first(); @endphp
            <section class="animate-fade-in">
                <div class="relative bg-white rounded-2xl shadow-xl overflow-hidden hover-lift">
                    @if($featured->image)
                        <div class="relative">
                            <img src="{{ $featured->image }}" alt="{{ $featured->title }}" class="w-full h-96 object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                            <div class="absolute top-4 left-4">
                                <span class="bg-red-600 text-white px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide">
                                    <i class="fas fa-fire mr-1"></i>Headline
                                </span>
                            </div>
                        </div>
                    @endif
                    <div class="p-8 @if($featured->image) -mt-20 relative z-10 @endif">
                        <div class="bg-white/95 backdrop-blur-sm rounded-xl p-6 shadow-lg">
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="w-10 h-10 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-white text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Editorial Team</p>
                                    <p class="text-xs text-gray-500">{{ $featured->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <h2 class="text-4xl font-display font-bold text-gray-900 mb-4 leading-tight">
                                <a href="{{ route('post.show', $featured->slug) }}" class="hover:text-blue-600 transition-colors duration-200">
                                    {{ $featured->title }}
                                </a>
                            </h2>
                            <p class="text-gray-600 mb-6 text-lg leading-relaxed">{{ Str::limit(strip_tags($featured->content), 250) }}</p>
                            <div class="flex items-center justify-between">
                                <a href="{{ route('post.show', $featured->slug) }}" class="inline-flex items-center space-x-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 rounded-lg font-medium hover:shadow-lg transition-all duration-200 hover:scale-105">
                                    <span>Baca Selengkapnya</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                                <div class="flex items-center space-x-4 text-sm text-gray-500">
                                    <span class="flex items-center space-x-1">
                                        <i class="far fa-clock"></i>
                                        <span>{{ $featured->created_at->format('d M Y') }}</span>
                                    </span>
                                    <span class="flex items-center space-x-1">
                                        <i class="far fa-eye"></i>
                                        <span>1.2k</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- Latest News Section --}}
        <section class="animate-fade-in">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-display font-bold text-gray-900 flex items-center space-x-2">
                    <div class="w-1 h-8 bg-gradient-to-b from-blue-600 to-purple-600 rounded-full"></div>
                    <span>Berita Terbaru</span>
                </h2>
                <a href="#" class="text-blue-600 hover:text-blue-700 font-medium text-sm flex items-center space-x-1">
                    <span>Lihat Semua</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($posts->skip(1) as $post)
                    <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift group">
                        @if($post->image)
                            <div class="relative overflow-hidden">
                                <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            </div>
                        @endif
                        <div class="p-6">
                            <div class="flex items-center space-x-2 mb-3">
                                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full font-medium">
                                    {{ $post->category ?? 'Berita' }}
                                </span>
                                <span class="text-gray-400 text-xs">•</span>
                                <span class="text-gray-500 text-xs">{{ $post->created_at->diffForHumans() }}</span>
                            </div>
                            <h3 class="text-xl font-display font-semibold text-gray-900 mb-3 leading-tight group-hover:text-blue-600 transition-colors">
                                <a href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a>
                            </h3>
                            <p class="text-gray-600 text-sm mb-4 leading-relaxed">{{ Str::limit(strip_tags($post->content), 120) }}</p>
                            <div class="flex items-center justify-between">
                                <a href="{{ route('post.show', $post->slug) }}" class="inline-flex items-center space-x-2 text-blue-600 hover:text-blue-700 font-medium text-sm group">
                                    <span>Baca Selengkapnya</span>
                                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                                </a>
                                <div class="flex items-center space-x-3 text-xs text-gray-500">
                                    <span class="flex items-center space-x-1">
                                        <i class="far fa-eye"></i>
                                        <span>{{ rand(100, 999) }}</span>
                                    </span>
                                    <span class="flex items-center space-x-1">
                                        <i class="far fa-comment"></i>
                                        <span>{{ rand(5, 25) }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </div>

    {{-- Sidebar Column --}}
    <div class="lg:col-span-1 space-y-8">
        {{-- Trending Widget --}}
        <div class="bg-white rounded-2xl shadow-xl p-6 border-l-4 border-gradient-to-b border-red-500 hover-lift">
            <div class="flex items-center space-x-3 mb-6">
                <div class="w-10 h-10 bg-gradient-to-r from-red-500 to-orange-500 rounded-full flex items-center justify-center">
                    <i class="fas fa-fire text-white"></i>
                </div>
                <h3 class="text-xl font-display font-bold text-gray-900">Trending Now</h3>
            </div>
            <div class="space-y-4">
                @foreach($posts->take(5) as $index => $post)
                <article class="group">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-gradient-to-r from-red-500 to-orange-500 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                {{ $loop->iteration }}
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-semibold text-gray-900 group-hover:text-blue-600 transition-colors leading-tight mb-2">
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
        <div class="bg-gradient-to-br from-blue-600 to-purple-600 rounded-2xl shadow-xl p-6 text-white hover-lift">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-envelope text-2xl"></i>
                </div>
                <h3 class="text-xl font-display font-bold mb-2">Berlangganan Newsletter</h3>
                <p class="text-blue-100 text-sm">Dapatkan berita terbaru langsung di inbox Anda</p>
            </div>
            <form class="space-y-3">
                <input type="email" placeholder="Email Anda" class="w-full px-4 py-3 rounded-lg bg-white/20 backdrop-blur-sm border border-white/30 placeholder-blue-100 text-white focus:outline-none focus:ring-2 focus:ring-white/50">
                <button type="submit" class="w-full bg-white text-blue-600 py-3 rounded-lg font-semibold hover:bg-blue-50 transition-colors duration-200">
                    Berlangganan
                </button>
            </form>
            <p class="text-xs text-blue-100 text-center mt-4">Gratis, bisa berhenti kapan saja</p>
        </div>

        {{-- Blogroll Component --}}
        <x-theme-blogroll :site="$currentSite" theme="portal-utama" />
    </div>
</div>
@endsection
