<?= '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL ?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title><![CDATA[{{ $site->name }}]]></title>
        <link>{{ url('/') }}</link>
        <description><![CDATA[Berita Terkini dari {{ $site->name }}]]></description>
        <language>id</language>
        <pubDate>{{ now()->toRssString() }}</pubDate>
        <atom:link href="{{ url('/feed') }}" rel="self" type="application/rss+xml" />
  
        @foreach($posts as $post)
            <item>
                <title><![CDATA[{{ $post->title }}]]></title>
                <link>{{ route('post.show', $post->slug) }}</link>
                <guid isPermaLink="true">{{ route('post.show', $post->slug) }}</guid>
                <description><![CDATA[{{ Str::limit(strip_tags($post->content), 200) }}]]></description>
                <pubDate>{{ $post->created_at->toRssString() }}</pubDate>
                @if($post->image)
                <enclosure url="{{ $post->image }}" type="image/jpeg" />
                @endif
            </item>
        @endforeach
    </channel>
</rss>