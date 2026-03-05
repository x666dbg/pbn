@extends('themes.tech-daily.layout')

@section('title', $post->title . ' - ' . config('app.name'))

@section('seo_meta')
    <meta name="description" content="{{ Str::limit(strip_tags($post->content), 160) }}">
    <meta name="keywords" content="teknologi, gadget, smartphone, AI, startup, {{ $post->tags ?? 'tech, teknologi, berita tech' }}">
    <meta name="author" content="{{ $post->author ?? 'Tim Tech Daily' }}">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="{{ $post->title }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags($post->content), 160) }}">
    <meta property="og:image" content="{{ $post->image ?? asset('images/tech-daily-default.jpg') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="Tech Daily">
    <meta property="og:locale" content="id_ID">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $post->title }}">
    <meta name="twitter:description" content="{{ Str::limit(strip_tags($post->content), 160) }}">
    <meta name="twitter:image" content="{{ $post->image ?? asset('images/tech-daily-default.jpg') }}">
    <meta name="twitter:site" content="@techdaily_id">
    
    <!-- Article Schema Markup -->
    @php
        $schema = [
            "@context" => "https://schema.org",
            "@type" => "TechArticle",
            "headline" => $post->title,
            "description" => Str::limit(strip_tags($post->content), 160),
            "image" => $post->image ?? asset('images/tech-daily-default.jpg'),
            "datePublished" => $post->created_at->toIso8601String(),
            "dateModified" => $post->updated_at->toIso8601String(),
            "author" => [
                "@type" => "Person",
                "name" => $post->author ?? 'Tim Tech Daily'
            ],
            "publisher" => [
                "@type" => "Organization",
                "name" => "Tech Daily",
                "logo" => [
                    "@type" => "ImageObject",
                    "url" => asset('images/tech-daily-logo.png')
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
<div class="min-h-screen bg-gray-50">
    <!-- Breadcrumb -->
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-6xl mx-auto px-4 py-3">
            <div class="flex items-center space-x-2 text-sm">
                <a href="{{ url('/') }}" class="text-cyan-600 hover:text-cyan-800">Home</a>
                <span class="text-gray-500">/</span>
                <span class="text-gray-700">{{ $post->category ?? 'Teknologi' }}</span>
                <span class="text-gray-500">/</span>
                <span class="text-gray-900 font-medium">{{ Str::limit($post->title, 50) }}</span>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 py-8">
        <!-- Article Header -->
        <article class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
            <div class="p-8">
                <!-- Category Badge -->
                <div class="mb-4">
                    <span class="inline-block bg-cyan-600 text-white px-4 py-2 rounded-full text-sm font-semibold">
                        {{ $post->category ?? 'Teknologi' }}
                    </span>
                </div>

                <!-- Title -->
                <h1 class="text-4xl font-bold text-gray-900 mb-4 leading-tight">
                    {{ $post->title }}
                </h1>

                <!-- Article Meta -->
                <div class="flex items-center space-x-6 text-sm text-gray-600 mb-6 pb-6 border-b">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                        </svg>
                        <span>{{ $post->author ?? 'Tim Tech Daily' }}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                        </svg>
                        <span>{{ $post->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                        </svg>
                        <span>{{ ceil(str_word_count(strip_tags($post->content)) / 200) }} menit baca</span>
                    </div>
                </div>

                <!-- Featured Image -->
                @if($post->image)
                <div class="mb-8">
                    <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-96 object-cover rounded-xl shadow-md">
                    <p class="text-sm text-gray-600 mt-3 text-center">Foto: {{ $post->image_caption ?? 'Dok. Tech Daily' }}</p>
                </div>
                @endif

                <!-- Article Content -->
                <div class="prose prose-lg max-w-none">
                    {!! $post->content !!}
                </div>

                <!-- Tags -->
                @if($post->tags)
                <div class="mt-8 pt-6 border-t">
                    <div class="flex flex-wrap gap-2">
                        @foreach(explode(',', $post->tags) as $tag)
                        <span class="inline-block bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm font-medium">
                            #{{ trim($tag) }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Share Buttons -->
                <div class="mt-8 pt-6 border-t">
                    <h3 class="text-lg font-semibold mb-4">Share ke tech enthusiast lain:</h3>
                    <div class="flex space-x-4">
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(url()->current()) }}" 
                           target="_blank" 
                           class="bg-black hover:bg-gray-800 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-all">
                            <span>X (Twitter)</span>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                           target="_blank" 
                           class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-all">
                            <span>Facebook</span>
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($post->title . ' - ' . url()->current()) }}" 
                           target="_blank" 
                           class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-all">
                            <span>WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>
        </article>

        <!-- Related Articles -->
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Artikel Teknologi Lainnya:</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($relatedPosts as $relatedPost)
                <article class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-all duration-300 border border-gray-200">
                    @if($relatedPost->image)
                    <img src="{{ $relatedPost->image }}" alt="{{ $relatedPost->title }}" class="w-full h-48 object-cover">
                    @endif
                    <div class="p-6">
                        <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">
                            <a href="{{ route('post.show', $relatedPost->slug) }}" class="hover:text-cyan-600 transition-colors">
                                {{ $relatedPost->title }}
                            </a>
                        </h3>
                        <p class="text-sm text-gray-600 mb-3">{{ $relatedPost->created_at->format('d M Y') }}</p>
                        <p class="text-sm text-gray-700 line-clamp-3">{{ Str::limit(strip_tags($relatedPost->content), 100) }}</p>
                        <a href="{{ route('post.show', $relatedPost->slug) }}" class="inline-block mt-4 text-cyan-600 hover:text-cyan-800 font-semibold text-sm">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </article>
                @endforeach
            </div>
        </div>

        <!-- Comments Section -->
        <div class="mt-12 bg-white rounded-xl shadow-lg p-8 border border-gray-200">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">Diskusi Teknologi</h3>
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="space-y-6 mb-8">
                @forelse($post->comments()->where('status', 'approved')->latest()->get() as $comment)
                <div class="border-b pb-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 bg-cyan-600 rounded-full flex items-center justify-center text-white font-semibold">
                            {{ substr($comment->name, 0, 1) }}
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center space-x-2 mb-2">
                                <span class="font-semibold text-gray-900">{{ $comment->name }}</span>
                                <span class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-gray-700">{{ $comment->content }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                @endforelse
            </div>
            
            <!-- Comment Form -->
            <div class="mt-8">
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Tulis Komentar</h4>
                <form action="{{ route('post.comment', $post->slug) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <input type="text" name="name" required placeholder="Nama kamu" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                    </div>
                    <div>
                        <input type="email" name="email" required placeholder="Email (tidak akan dipublikasikan)" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                    </div>
                    <div>
                        <textarea name="content" required placeholder="Tulis komentar disini..." rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent"></textarea>
                    </div>
                    <button type="submit" class="bg-cyan-600 hover:bg-cyan-700 text-white px-6 py-2 rounded-lg font-semibold transition-all">
                        Kirim Komentar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
