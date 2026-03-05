@extends('themes.politics-paper.layout')

@section('title', $post->title . ' - ' . config('app.name'))

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 via-blue-50 to-indigo-50">
    <!-- Breadcrumb -->
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-6xl mx-auto px-4 py-3">
            <div class="flex items-center space-x-2 text-sm">
                <a href="{{ url('/') }}" class="text-blue-600 hover:text-blue-800">Home</a>
                <span class="text-gray-500">/</span>
                <span class="text-gray-700">{{ $post->category ?? 'Politik' }}</span>
                <span class="text-gray-500">/</span>
                <span class="text-gray-900 font-medium">{{ Str::limit($post->title, 50) }}</span>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 py-8">
        <!-- Article Header -->
        <article class="bg-white rounded-xl shadow-lg overflow-hidden border border-blue-100">
            <div class="p-8">
                <!-- Category Badge -->
                <div class="mb-4">
                    <span class="inline-block bg-gradient-to-r from-blue-600 to-indigo-700 text-white px-4 py-2 rounded-full text-sm font-semibold shadow-lg">
                        {{ $post->category ?? 'Politik' }}
                    </span>
                </div>

                <!-- Title -->
                <h1 class="text-4xl font-bold text-gray-900 mb-4 leading-tight">
                    {{ $post->title }}
                </h1>

                <!-- Article Meta -->
                <div class="flex items-center space-x-6 text-sm text-gray-600 mb-6 pb-6 border-b border-blue-100">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-medium">{{ $post->author ?? 'Tim Politics Paper' }}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                        </svg>
                        <span>{{ $post->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                        </svg>
                        <span>{{ ceil(str_word_count(strip_tags($post->content)) / 200) }} menit baca</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        <span>{{ rand(2850, 15500) }} views</span>
                    </div>
                </div>

                <!-- Featured Image -->
                @if($post->image)
                <div class="mb-8">
                    <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-96 object-cover rounded-xl shadow-lg">
                    <p class="text-sm text-gray-600 mt-3 text-center italic">Foto: {{ $post->image_caption ?? 'Dok. Politics Paper' }}</p>
                </div>
                @endif

                <!-- Article Content -->
                <div class="prose prose-lg max-w-none leading-relaxed">
                    {!! $post->content !!}
                </div>

                <!-- Political Context Box -->
                <div class="mt-8 p-6 bg-gradient-to-r from-blue-50 via-indigo-50 to-gray-50 rounded-xl border border-blue-200 shadow-lg">
                    <h3 class="text-lg font-semibold text-blue-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-6a1 1 0 00-1-1H9a1 1 0 00-1 1v6a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"></path>
                        </svg>
                        Konteks & Analisis
                    </h3>
                    <div class="grid md:grid-cols-2 gap-4 text-sm">
                        <div class="bg-white p-4 rounded-lg border border-blue-100">
                            <strong class="text-blue-800 block mb-2">📊 Dampak:</strong>
                            <span class="text-gray-700">{{ $post->impact ?? 'Kebijakan ini berdampak luas terhadap masyarakat' }}</span>
                        </div>
                        <div class="bg-white p-4 rounded-lg border border-indigo-100">
                            <strong class="text-indigo-800 block mb-2">🎯 Prospek:</strong>
                            <span class="text-gray-700">{{ $post->prospect ?? 'Perlu monitoring lebih lanjut untuk efek jangka panjang' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Tags -->
                @if($post->tags)
                <div class="mt-8 pt-6 border-t border-blue-100">
                    <div class="flex flex-wrap gap-2">
                        @foreach(explode(',', $post->tags) as $tag)
                        <span class="inline-block bg-gradient-to-r from-blue-100 via-indigo-100 to-gray-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium border border-blue-200">
                            #{{ trim($tag) }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Share Buttons -->
                <div class="mt-8 pt-6 border-t border-blue-100">
                    <h3 class="text-lg font-semibold mb-4 text-blue-900">Bagikan ke rekan politik:</h3>
                    <div class="flex space-x-4">
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(url()->current()) }}" 
                           target="_blank" 
                           class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-all shadow-lg">
                            <span>Twitter</span>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                           target="_blank" 
                           class="bg-gradient-to-r from-blue-700 to-blue-800 hover:from-blue-800 hover:to-blue-900 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-all shadow-lg">
                            <span>Facebook</span>
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($post->title . ' - ' . url()->current()) }}" 
                           target="_blank" 
                           class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-all shadow-lg">
                            <span>WhatsApp</span>
                        </a>
                        <a href="https://t.me/share/url?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}" 
                           target="_blank" 
                           class="bg-gradient-to-r from-blue-400 to-blue-500 hover:from-blue-500 hover:to-blue-600 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-all shadow-lg">
                            <span>Telegram</span>
                        </a>
                    </div>
                </div>
            </div>
        </article>

        <!-- Related Articles -->
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Berita Politik Lainnya:</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($relatedPosts as $relatedPost)
                <article class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-all duration-300 border border-blue-100">
                    @if($relatedPost->image)
                    <img src="{{ $relatedPost->image }}" alt="{{ $relatedPost->title }}" class="w-full h-48 object-cover">
                    @endif
                    <div class="p-6">
                        <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">
                            <a href="{{ route('post.show', $relatedPost->slug) }}" class="hover:text-blue-600 transition-colors">
                                {{ $relatedPost->title }}
                            </a>
                        </h3>
                        <p class="text-sm text-gray-600 mb-3">{{ $relatedPost->created_at->format('d M Y') }}</p>
                        <p class="text-sm text-gray-700 line-clamp-3 mb-4">{{ Str::limit(strip_tags($relatedPost->content), 100) }}</p>
                        <a href="{{ route('post.show', $relatedPost->slug) }}" class="inline-block bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-4 py-2 rounded-lg font-semibold text-sm transition-all">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </article>
                @endforeach
            </div>
        </div>

        <!-- Comments Section -->
        <div class="mt-12 bg-white rounded-xl shadow-lg p-8 border border-blue-100">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">Opini & Tanggapan</h3>
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="space-y-6 mb-8">
                @forelse($post->comments()->where('status', 'approved')->latest()->get() as $comment)
                <div class="border-b border-blue-100 pb-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-semibold shadow-lg">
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
                <p class="text-gray-500 text-center py-4">Belum ada opini. Sampaikan opinimu sekarang!</p>
                @endforelse
            </div>
            
            <!-- Comment Form -->
            <div class="mt-8">
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Sampaikan Opinimu</h4>
                <form action="{{ route('post.comment', $post->slug) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <input type="text" name="name" required placeholder="Nama kamu" class="w-full px-4 py-2 border border-blue-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <input type="email" name="email" required placeholder="Email (tidak akan dipublikasikan)" class="w-full px-4 py-2 border border-blue-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <textarea name="content" required placeholder="Sampaikan opinimu dengan bijak..." rows="4" class="w-full px-4 py-2 border border-blue-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                    </div>
                    <button type="submit" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-6 py-2 rounded-lg font-semibold transition-all shadow-lg">
                        Kirim Komentar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection