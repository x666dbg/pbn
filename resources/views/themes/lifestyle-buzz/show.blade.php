@extends('themes.lifestyle-buzz.layout')

@section('title', $post->title . ' - ' . config('app.name'))

@section('seo_meta')
    <meta name="description" content="{{ Str::limit(strip_tags($post->content), 160) }}">
    <meta name="keywords" content="lifestyle, fashion, kesehatan, kecantikan, travel, {{ $post->tags ?? 'lifestyle, gaya hidup, berita lifestyle' }}">
    <meta name="author" content="{{ $post->author ?? 'Tim Lifestyle Buzz' }}">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="{{ $post->title }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags($post->content), 160) }}">
    <meta property="og:image" content="{{ $post->image ?? asset('images/lifestyle-buzz-default.jpg') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="Lifestyle Buzz">
    <meta property="og:locale" content="id_ID">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $post->title }}">
    <meta name="twitter:description" content="{{ Str::limit(strip_tags($post->content), 160) }}">
    <meta name="twitter:image" content="{{ $post->image ?? asset('images/lifestyle-buzz-default.jpg') }}">
    <meta name="twitter:site" content="@lifestylebuzz_id">
    
    <!-- Article Schema Markup -->
    @php
        $schema = [
            "@context" => "https://schema.org",
            "@type" => "Article",
            "headline" => $post->title,
            "description" => Str::limit(strip_tags($post->content), 160),
            "image" => $post->image ?? asset('images/lifestyle-buzz-default.jpg'),
            "datePublished" => $post->created_at->toIso8601String(),
            "dateModified" => $post->updated_at->toIso8601String(),
            "author" => [
                "@type" => "Person",
                "name" => $post->author ?? 'Tim Lifestyle Buzz'
            ],
            "publisher" => [
                "@type" => "Organization",
                "name" => "Lifestyle Buzz",
                "logo" => [
                    "@type" => "ImageObject",
                    "url" => asset('images/lifestyle-buzz-logo.png')
                ]
            ],
            "mainEntityOfPage" => [
                "@type" => "WebPage",
                "@id" => url()->current()
            ]
        ];
    @endphp
    <script type="application/ld+json">
    {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
@endsection

@section('content')
<div class="min-h-screen bg-gradient-to-br from-pink-50 via-purple-50 to-indigo-50">
    <!-- Breadcrumb -->
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-6xl mx-auto px-4 py-3">
            <div class="flex items-center space-x-2 text-sm">
                <a href="{{ url('/') }}" class="text-pink-600 hover:text-pink-800">Home</a>
                <span class="text-gray-500">/</span>
                <span class="text-gray-700">{{ $post->category ?? 'Lifestyle' }}</span>
                <span class="text-gray-500">/</span>
                <span class="text-gray-900 font-medium">{{ Str::limit($post->title, 50) }}</span>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 py-8">
        <!-- Article Header -->
        <article class="bg-white rounded-2xl shadow-xl overflow-hidden border border-pink-100">
            <div class="p-8">
                <!-- Category Badge -->
                <div class="mb-6">
                    <span class="inline-block bg-gradient-to-r from-pink-500 via-purple-500 to-indigo-500 text-white px-4 py-2 rounded-full text-sm font-semibold shadow-lg">
                        {{ $post->category ?? 'Lifestyle' }}
                    </span>
                </div>

                <!-- Title -->
                <h1 class="text-4xl font-bold text-gray-900 mb-6 leading-tight bg-gradient-to-r from-pink-600 via-purple-600 to-indigo-600 bg-clip-text text-transparent">
                    {{ $post->title }}
                </h1>

                <!-- Article Meta -->
                <div class="flex items-center space-x-6 text-sm text-gray-600 mb-8 pb-6 border-b border-pink-100">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-pink-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-medium">{{ $post->author ?? 'Tim Lifestyle Buzz' }}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                        </svg>
                        <span>{{ $post->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                        </svg>
                        <span>{{ ceil(str_word_count(strip_tags($post->content)) / 200) }} menit baca</span>
                    </div>
                </div>

                <!-- Featured Image -->
                @if($post->image)
                <div class="mb-8">
                    <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-96 object-cover rounded-2xl shadow-2xl">
                    <p class="text-sm text-gray-600 mt-3 text-center italic">Foto: {{ $post->image_caption ?? 'Dok. Lifestyle Buzz' }}</p>
                </div>
                @endif

                <!-- Article Content -->
                <div class="prose prose-lg max-w-none leading-relaxed">
                    {!! $post->content !!}
                </div>

                <!-- Tags -->
                @if($post->tags)
                <div class="mt-8 pt-6 border-t border-pink-100">
                    <div class="flex flex-wrap gap-2">
                        @foreach(explode(',', $post->tags) as $tag)
                        <span class="inline-block bg-gradient-to-r from-pink-100 via-purple-100 to-indigo-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium border border-pink-200">
                            #{{ trim($tag) }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Share Buttons -->
                <div class="mt-8 pt-6 border-t border-pink-100">
                    <h3 class="text-lg font-semibold mb-4 text-purple-900">Share ke sahabatmu:</h3>
                    <div class="flex space-x-4">
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(url()->current()) }}" 
                           target="_blank" 
                           class="bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-all shadow-lg">
                            <span>Twitter</span>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                           target="_blank" 
                           class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-all shadow-lg">
                            <span>Facebook</span>
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($post->title . ' - ' . url()->current()) }}" 
                           target="_blank" 
                           class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-all shadow-lg">
                            <span>WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>
        </article>

        <!-- Related Articles -->
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">Inspirasi Lainnya:</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($relatedPosts as $relatedPost)
                <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 border border-pink-100">
                    @if($relatedPost->image)
                    <img src="{{ $relatedPost->image }}" alt="{{ $relatedPost->title }}" class="w-full h-48 object-cover">
                    @endif
                    <div class="p-6">
                        <h3 class="font-semibold text-gray-900 mb-3 line-clamp-2">
                            <a href="{{ route('post.show', $relatedPost->slug) }}" class="hover:text-pink-600 transition-colors">
                                {{ $relatedPost->title }}
                            </a>
                        </h3>
                        <p class="text-sm text-gray-600 mb-3">{{ $relatedPost->created_at->format('d M Y') }}</p>
                        <p class="text-sm text-gray-700 line-clamp-3 mb-4">{{ Str::limit(strip_tags($relatedPost->content), 100) }}</p>
                        <a href="{{ route('post.show', $relatedPost->slug) }}" class="inline-block bg-gradient-to-r from-pink-500 to-purple-500 hover:from-pink-600 hover:to-purple-600 text-white px-4 py-2 rounded-lg font-semibold text-sm transition-all">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </article>
                @endforeach
            </div>
        </div>

        <!-- Comments Section -->
        <div class="mt-12 bg-white rounded-2xl shadow-xl p-8 border border-pink-100">
            <h3 class="text-2xl font-bold text-gray-900 mb-6 bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">Cerita & Pengalaman</h3>
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="space-y-6 mb-8">
                @forelse($post->comments()->where('status', 'approved')->latest()->get() as $comment)
                <div class="border-b border-pink-100 pb-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 bg-gradient-to-r from-pink-500 to-purple-600 rounded-full flex items-center justify-center text-white font-semibold shadow-lg">
                            {{ substr($comment->name, 0, 1) }}
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center space-x-2 mb-2">
                                <span class="font-semibold text-gray-900">{{ $comment->name }}</span>
                                <span class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-gray-700 leading-relaxed">{{ $comment->content }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">Belum ada komentar. Bagikan pengalamanmu sekarang!</p>
                @endforelse
            </div>
            
            <!-- Comment Form -->
            <div class="mt-8">
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Bagikan Pengalamanmu</h4>
                <form action="{{ route('post.comment', $post->slug) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <input type="text" name="name" required placeholder="Nama kamu" class="w-full px-4 py-2 border border-pink-200 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                    </div>
                    <div>
                        <input type="email" name="email" required placeholder="Email (tidak akan dipublikasikan)" class="w-full px-4 py-2 border border-pink-200 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                    </div>
                    <div>
                        <textarea name="content" required placeholder="Ceritakan pengalamanmu disini..." rows="4" class="w-full px-4 py-2 border border-pink-200 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent"></textarea>
                    </div>
                    <button type="submit" class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-6 py-2 rounded-lg font-semibold transition-all shadow-lg">
                        Kirim Komentar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
