<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $currentSite->name ?? 'Tech Daily' }} - @yield('title', 'Tech News')</title>
    @yield('seo_meta')
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'JetBrains Mono', monospace; }
        
        /* Custom Link Style for Tech News */
        .prose a {
            color: #38bdf8; /* text-sky-400 */
            text-decoration: underline;
            text-decoration-thickness: 1px;
            text-underline-offset: 4px;
            font-weight: 600;
            transition: all 0.2s;
        }
        .prose a:hover {
            color: #22d3ee; /* text-cyan-400 */
            text-decoration-color: #a855f7; /* purple underline */
        }
    </style>
</head>
<body class="bg-gray-900 text-gray-100">
    <x-news-ticker :site="$currentSite" />

    <nav class="bg-gray-800 border-b border-purple-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-purple-400 to-cyan-400 bg-clip-text text-transparent">{{ $currentSite->name ?? 'TECH DAILY' }}</h1>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-300 hover:text-cyan-400 font-medium">HOME</a>
                    <a href="#" class="text-gray-300 hover:text-purple-400 font-medium">AI</a>
                    <a href="#" class="text-gray-300 hover:text-cyan-400 font-medium">CRYPTO</a>
                    <a href="#" class="text-gray-300 hover:text-purple-400 font-medium">GADGETS</a>
                    <a href="#" class="text-gray-300 hover:text-cyan-400 font-medium">STARTUPS</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    {{-- Blogroll Section --}}
    <section class="bg-gray-900 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gray-800 border border-purple-500 rounded-lg p-6">
                <h3 class="text-lg font-bold text-purple-400 mb-4">PARTNER LINKS</h3>
                <x-theme-blogroll :site="$currentSite" theme="tech-daily" />
            </div>
        </div>
    </section>

    <x-modern-footer :site="$currentSite" />
</body>
</html>
