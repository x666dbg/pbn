<!DOCTYPE html>
<html lang="en">
<head>
    <title>{{ $post->title }} - {{ $currentSite->name }}</title>
    <style>body { font-family: serif; background: #fffbe6; } .container { max-width: 900px; margin: 0 auto; padding: 20px; } h1 { color: #8b0000; } .back { font-style: italic; }</style>
</head>
<body>
    <div class="container">
        <h1>{{ $post->title }}</h1>
        @if($post->image)
            <div style="border: 5px solid #333; padding: 5px; display: inline-block;">
                <img src="{{ $post->image }}" alt="{{ $post->title }}" style="max-width: 100%;">
            </div>
        @endif
        <div class="content" style="margin-top: 20px; line-height: 1.6;">
            {{ $post->content }}
        </div>
        <hr>
        <a href="{{ route('home') }}" class="back">Return to Front Page</a>
    </div>
</body>
</html>
