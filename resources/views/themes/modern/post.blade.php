<!DOCTYPE html>
<html lang="en">
<head>
    <title>{{ $post->title }} - {{ $currentSite->name }}</title>
    <style>body { font-family: sans-serif; background: #f0f0f0; } .container { max-width: 800px; margin: 0 auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); } h1 { color: #333; } .back { display: inline-block; margin-top: 20px; color: #666; }</style>
</head>
<body>
    <div class="container">
        <h1>{{ $post->title }}</h1>
        @if($post->image)
            <img src="{{ $post->image }}" alt="{{ $post->title }}" style="max-width: 100%; border-radius: 4px;">
        @endif
        <div class="content">
            {{ $post->content }}
        </div>
        <a href="{{ route('home') }}" class="back">&larr; Back to Home</a>
    </div>
</body>
</html>
