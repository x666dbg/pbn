@props(['site', 'theme' => 'default'])

@php
    $links = $site->links()->where('type', 'sidebar')->where('is_active', true)->get();
    
    // Get theme config
    $themeConfig = config('themes.' . $theme);
    $primary = $themeConfig['colors']['primary'] ?? 'blue';
    $secondary = $themeConfig['colors']['secondary'] ?? 'cyan';
@endphp

@if($links->count() > 0)
<div class="bg-white rounded-2xl shadow-xl p-6 border-l-4 border-gradient-to-b border-{{ $primary }}-500 hover-lift">
    <div class="flex items-center space-x-3 mb-6">
        <div class="w-10 h-10 bg-gradient-to-r from-{{ $primary }}-500 to-{{ $secondary }}-500 rounded-full flex items-center justify-center">
            <i class="fas fa-link text-white"></i>
        </div>
        <h3 class="text-xl font-display font-bold text-gray-900">Partner Links</h3>
    </div>
    <div class="space-y-3">
        @foreach($links as $link)
        <div class="group">
            <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" 
               class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:text-{{ $primary }}-600 hover:bg-{{ $primary }}-50 transition-all duration-200 group">
                <div class="w-2 h-2 bg-gray-300 rounded-full group-hover:bg-{{ $primary }}-600 transition-colors duration-200"></div>
                <div class="flex-1">
                    <div class="font-medium text-sm">{{ $link->title }}</div>
                    @if(isset($link->description))
                        <div class="text-xs text-gray-500">{{ $link->description }}</div>
                    @endif
                </div>
                <i class="fas fa-external-link-alt text-xs text-gray-400 group-hover:text-{{ $primary }}-600 transition-colors duration-200"></i>
            </a>
        </div>
        @endforeach
    </div>
</div>
@endif