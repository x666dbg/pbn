<?php
/**
 * Theme Configuration Helper
 * Digunakan untuk generate styling yang konsisten antar themes
 */

return [
    'portal-utama' => [
        'name' => 'Portal Utama',
        'colors' => [
            'primary' => 'blue',
            'secondary' => 'purple',
            'accent' => 'cyan',
            'gradient' => 'from-blue-600 to-purple-600',
            'text' => 'gray-900',
            'background' => 'gray-50',
        ],
        'fonts' => [
            'body' => 'Inter',
            'display' => 'Playfair Display',
        ],
        'style' => 'modern',
        'icon' => 'newspaper',
    ],
    
    'classic' => [
        'name' => 'Classic Times',
        'colors' => [
            'primary' => 'amber',
            'secondary' => 'orange',
            'accent' => 'yellow',
            'gradient' => 'from-amber-800 to-amber-900',
            'text' => 'amber-900',
            'background' => 'amber-50',
        ],
        'fonts' => [
            'body' => 'Lora',
            'display' => 'Playfair Display',
        ],
        'style' => 'classic',
        'icon' => 'quill',
    ],
    
    'lifestyle-buzz' => [
        'name' => 'Lifestyle Buzz',
        'colors' => [
            'primary' => 'pink',
            'secondary' => 'purple',
            'accent' => 'rose',
            'gradient' => 'from-pink-600 to-purple-600',
            'text' => 'gray-900',
            'background' => 'pink-50',
        ],
        'fonts' => [
            'body' => 'Poppins',
            'display' => 'Playfair Display',
        ],
        'style' => 'glamour',
        'icon' => 'sparkles',
    ],
    
    'modern' => [
        'name' => 'Modern News',
        'colors' => [
            'primary' => 'indigo',
            'secondary' => 'blue',
            'accent' => 'sky',
            'gradient' => 'from-indigo-600 to-blue-600',
            'text' => 'gray-900',
            'background' => 'slate-50',
        ],
        'fonts' => [
            'body' => 'Inter',
            'display' => 'Inter',
        ],
        'style' => 'minimal',
        'icon' => 'bolt',
    ],
    
    'politics-paper' => [
        'name' => 'Politics Paper',
        'colors' => [
            'primary' => 'red',
            'secondary' => 'slate',
            'accent' => 'zinc',
            'gradient' => 'from-red-700 to-slate-800',
            'text' => 'slate-900',
            'background' => 'slate-50',
        ],
        'fonts' => [
            'body' => 'Source Sans Pro',
            'display' => 'Merriweather',
        ],
        'style' => 'serious',
        'icon' => 'landmark',
    ],
    
    'sport-mania' => [
        'name' => 'Sport Mania',
        'colors' => [
            'primary' => 'green',
            'secondary' => 'emerald',
            'accent' => 'lime',
            'gradient' => 'from-green-600 to-emerald-600',
            'text' => 'gray-900',
            'background' => 'green-50',
        ],
        'fonts' => [
            'body' => 'Roboto',
            'display' => 'Bebas Neue',
        ],
        'style' => 'energetic',
        'icon' => 'running',
    ],
    
    'tech-daily' => [
        'name' => 'Tech Daily',
        'colors' => [
            'primary' => 'cyan',
            'secondary' => 'teal',
            'accent' => 'sky',
            'gradient' => 'from-cyan-600 to-teal-600',
            'text' => 'gray-900',
            'background' => 'cyan-50',
        ],
        'fonts' => [
            'body' => 'Space Mono',
            'display' => 'Orbitron',
        ],
        'style' => 'futuristic',
        'icon' => 'microchip',
    ],
];