@extends('components.theme-layout', ['theme' => 'classic', 'currentSite' => $currentSite])

@section('seo_meta')
    @php
        $siteSchema = [
            "@context" => "https://schema.org",
            "@type" => "WebSite",
            "name" => $currentSite->name ?? 'Classic Times',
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
<x-classic-layout-sidebar :theme="'classic'" :posts="$posts" :currentSite="$currentSite" />
@endsection