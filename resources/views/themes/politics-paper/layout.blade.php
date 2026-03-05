<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $currentSite->name ?? 'Politics Paper' }} - @yield('title', 'Political News')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Merriweather', serif; }
        
        /* Custom Link Style for Politics */
        .prose a {
            color: #1e3a8a; /* text-blue-900 */
            text-decoration: underline;
            text-decoration-thickness: 2px;
            font-weight: 700;
        }
        .prose a:hover {
            color: #b91c1c; /* text-red-700 */
            background-color: #f3f4f6; /* bg-gray-100 */
        }
    </style>
</head>
<body class="bg-white text-black">
    <x-news-ticker :site="$currentSite" />

    <nav class="bg-black text-white border-b-2 border-black">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <h1 class="text-2xl font-black tracking-tight">{{ $currentSite->name ?? 'POLITICS PAPER' }}</h1>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-white hover:text-gray-300 font-bold">HOME</a>
                    <a href="#" class="text-white hover:text-gray-300 font-bold">ELECTIONS</a>
                    <a href="#" class="text-white hover:text-gray-300 font-bold">CONGRESS</a>
                    <a href="#" class="text-white hover:text-gray-300 font-bold">WHITE HOUSE</a>
                    <a href="#" class="text-white hover:text-gray-300 font-bold">OPINION</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    {{-- Blogroll Section --}}
    <section class="bg-gray-100 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border-2 border-gray-800 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">MITRA KAMI</h3>
                <x-theme-blogroll :site="$currentSite" theme="politics-paper" />
            </div>
        </div>
    </section>

    <x-modern-footer :site="$currentSite" />
</body>
</html>
