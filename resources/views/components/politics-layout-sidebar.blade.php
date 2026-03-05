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
            {{-- Newspaper Style Header --}}
            @if($posts->count() > 0)
                @php $featured = $posts->first(); @endphp
                <section class="animate-fade-in">
                    <div class="bg-white border-2 border-gray-800 shadow-lg">
                        <div class="bg-gray-900 text-white p-4">
                            <div class="flex justify-between items-center">
                                <div class="text-sm">
                                    <span class="font-bold">{{ $currentSite->name ?? 'Politics Paper' }}</span>
                                    <span class="ml-4">{{ now()->format('l, d F Y') }}</span>
                                </div>
                                <div class="text-xs">
                                    <span>EDISI DIGITAL</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-8">
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                                <div class="lg:col-span-2">
                                    <div class="mb-4">
                                        <span class="bg-{{ $primary }}-600 text-white px-3 py-1 text-xs font-bold">
                                            HEADLINE
                                        </span>
                                    </div>
                                    <h1 class="text-4xl font-bold text-gray-900 mb-4 leading-tight">
                                        <a href="{{ route('post.show', $featured->slug) }}" class="hover:text-{{ $primary }}-700">
                                            {{ $featured->title }}
                                        </a>
                                    </h1>
                                    <p class="text-gray-700 leading-relaxed mb-6 text-lg">{{ Str::limit(strip_tags($featured->content), 300) }}</p>
                                    <div class="flex items-center justify-between">
                                        <div class="text-sm text-gray-600">
                                            <span>Oleh: Redaksi</span>
                                            <span class="mx-2">•</span>
                                            <span>{{ $featured->created_at->format('d F Y') }}</span>
                                        </div>
                                        <a href="{{ route('post.show', $featured->slug) }}" class="text-{{ $primary }}-600 hover:text-{{ $primary }}-700 font-medium">
                                            Baca Selengkapnya →
                                        </a>
                                    </div>
                                </div>
                                
                                <div class="lg:col-span-1">
                                    <div class="bg-gray-50 p-4 mb-4">
                                        <h3 class="text-sm font-bold text-gray-900 mb-3">ANALISIS</h3>
                                        <p class="text-sm text-gray-700">{{ Str::limit(strip_tags($featured->content), 150) }}</p>
                                    </div>
                                    <div class="border-l-4 border-{{ $primary }}-600 pl-4">
                                        <p class="text-sm text-gray-600 italic">
                                            "{{ Str::limit(strip_tags($featured->content), 100) }}"
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section
            @endif

            {{-- Newspaper Grid Layout --}}
            <section class="animate-fade-in">
                <div class="bg-white border border-gray-300">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-0">
                        @foreach($posts->skip(1) as $index => $post)
                            <article class="p-6 border-r border-b border-gray-300 {{ $index % 2 === 1 ? 'border-r-0' : '' }}">
                                <div class="mb-3">
                                    <span class="text-xs font-bold text-{{ $primary }}-600 uppercase tracking-wider">
                                        {{ $post->category ?? 'BERITA' }}
                                    </span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 mb-3 leading-tight">
                                    <a href="{{ route('post.show', $post->slug) }}" class="hover:text-{{ $primary }}-700">
                                        {{ $post->title }}
                                    </a>
                                </h3>
                                <p class="text-sm text-gray-700 leading-relaxed mb-4">{{ Str::limit(strip_tags($post->content), 120) }}</p>
                                <div class="flex items-center justify-between text-xs text-gray-500">
                                    <span>{{ $post->created_at->format('d M') }}</span>
                                    <span>Halaman {{ $index + 2 }}</span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>

        {{-- Sidebar --}}
        <div class="lg:col-span-1 space-y-8">
            {{-- Editorial Section --}}
            <section class="animate-fade-in">
                <div class="bg-gray-900 text-white p-6">
                    <div class="text-center">
                        <h2 class="text-2xl font-bold mb-4">EDITORIAL</h2>
                        <p class="text-gray-300 leading-relaxed text-sm">
                            {{ $currentSite->name ?? 'Politics Paper' }} berkomitmen untuk menyajikan berita politik yang akurat, berimbang, dan independen. 
                            Kami percaya bahwa informasi yang tepat adalah fondasi demokrasi yang sehat.
                        </p>
                    </div>
                </div>
            </section>

            {{-- Blogroll Component --}}
            <x-theme-blogroll :site="$currentSite" theme="politics-paper" />
        </div>
    </div>
</div>