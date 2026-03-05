@props(['site'])

@php
    $tickerPosts = $site->posts()->where('is_published', true)->latest()->take(5)->get();
@endphp

@if($tickerPosts->count() > 0)
<div class="bg-gradient-to-r from-red-600 to-red-700 text-white text-sm py-3 overflow-hidden relative shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
        <div class="flex items-center space-x-3 mr-6">
            <div class="bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full">
                <span class="font-bold text-xs flex items-center space-x-1">
                    <i class="fas fa-exclamation-circle animate-pulse"></i>
                    <span>BREAKING</span>
                </span>
            </div>
            <div class="w-1 h-4 bg-white/30 rounded-full"></div>
        </div>
        
        <div class="overflow-hidden relative flex-1">
            <div class="animate-marquee whitespace-nowrap">
                @foreach($tickerPosts as $index => $post)
                    <a href="{{ route('post.show', $post->slug) }}" class="hover:underline inline-block mx-6 hover:text-yellow-300 transition-colors duration-200">
                        <span class="inline-flex items-center space-x-2">
                            <span class="w-2 h-2 bg-yellow-400 rounded-full animate-pulse"></span>
                            <span>{{ $post->title }}</span>
                        </span>
                    </a>
                    @if(!$loop->last)
                        <span class="text-red-300 font-bold">•</span>
                    @endif
                @endforeach
            </div>
        </div>
        
        <div class="ml-6 flex items-center space-x-2">
            <button class="bg-white/20 hover:bg-white/30 backdrop-blur-sm p-2 rounded-full transition-colors" onclick="pauseMarquee()">
                <i class="fas fa-pause text-xs"></i>
            </button>
            <div class="text-xs text-red-200">
                <i class="fas fa-circle text-green-400 animate-pulse"></i>
                LIVE
            </div>
        </div>
    </div>
</div>

<style>
@keyframes marquee {
    0% { transform: translateX(100%); }
    100% { transform: translateX(-100%); }
}
.animate-marquee {
    animation: marquee 30s linear infinite;
}

.animate-marquee:hover {
    animation-play-state: paused;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.animate-pulse {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}
</style>

<script>
function pauseMarquee() {
    const marquee = document.querySelector('.animate-marquee');
    if (marquee.style.animationPlayState === 'paused') {
        marquee.style.animationPlayState = 'running';
    } else {
        marquee.style.animationPlayState = 'paused';
    }
}
</script>
@endif