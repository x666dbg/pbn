<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $currentSite->name ?? 'Sport Mania' }} - @yield('title', 'Sports News')</title>
    @yield('seo_meta')
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Oswald', sans-serif; }
        .neon-green { color: #39ff14; }
        .neon-red { color: #ff073a; }
        .bg-neon-green { background-color: #39ff14; }
        .bg-neon-red { background-color: #ff073a; }
        
        /* Custom Link Style for Sport */
        .prose a {
            color: #ff073a; /* neon-red */
            text-decoration: underline;
            font-weight: 700;
        }
        .prose a:hover {
            color: #39ff14; /* neon-green */
        }
    </style>
</head>
<body class="bg-black text-white">
    <x-news-ticker :site="$currentSite" />

    <nav class="bg-gray-900 border-b border-gray-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <h1 class="text-3xl font-bold neon-green">{{ $currentSite->name ?? 'SPORT MANIA' }}</h1>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-white hover:neon-green font-bold text-lg">HOME</a>
                    <a href="#" class="text-white hover:neon-red font-bold text-lg">FOOTBALL</a>
                    <a href="#" class="text-white hover:neon-green font-bold text-lg">BASKETBALL</a>
                    <a href="#" class="text-white hover:neon-red font-bold text-lg">MMA</a>
                    <a href="#" class="text-white hover:neon-green font-bold text-lg">ESPORTS</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    {{-- Blogroll Section --}}
    <section class="bg-gray-900 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-black border border-gray-700 rounded-lg p-6">
                <h3 class="text-lg font-bold text-neon-green mb-4">PARTNER LINKS</h3>
                <x-theme-blogroll :site="$currentSite" theme="sport-mania" />
            </div>
        </div>
    </section>

    <x-modern-footer :site="$currentSite" />
</body>
</html>
