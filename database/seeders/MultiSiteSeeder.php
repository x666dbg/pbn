<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Site;
use App\Models\Post;
use Illuminate\Support\Str;

class MultiSiteSeeder extends Seeder
{
    public function run()
    {
        $sites = [
            [
                'domain' => 'localhost:8001',
                'name' => 'Portal Utama',
                'theme' => 'portal-utama',
                'category' => 'Nasional'
            ],
            [
                'domain' => 'localhost:8002',
                'name' => 'Classic Times',
                'theme' => 'classic',
                'category' => 'Politik'
            ],
            [
                'domain' => 'localhost:8003',
                'name' => 'Lifestyle Buzz',
                'theme' => 'lifestyle-buzz',
                'category' => 'Hiburan'
            ],
            [
                'domain' => 'localhost:8004',
                'name' => 'Modern News',
                'theme' => 'modern',
                'category' => 'Teknologi'
            ],
            [
                'domain' => 'localhost:8005',
                'name' => 'Politics Paper',
                'theme' => 'politics-paper',
                'category' => 'Pemerintahan'
            ],
        ];

        foreach ($sites as $siteData) {
            $site = Site::firstOrCreate(
                ['domain' => $siteData['domain']],
                [
                    'name' => $siteData['name'],
                    'theme' => $siteData['theme'],
                ]
            );

            // Update theme if needed
            $site->update(['theme' => $siteData['theme']]);

            // Create posts if empty
            if ($site->posts()->count() == 0) {
                $this->command->info("Creating posts for {$site->name}...");
                
                // Create Featured Post
                Post::create([
                    'site_id' => $site->id,
                    'title' => "Berita Utama Hari Ini di {$site->name}",
                    'slug' => Str::slug("Berita Utama Hari Ini di {$site->name}"),
                    'content' => "<p>Ini adalah konten berita utama untuk {$site->name}. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p><p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>",
                    'image' => 'https://source.unsplash.com/random/800x600?news',
                    'category' => $siteData['category'],
                    'is_published' => true,
                    'author' => 'Admin'
                ]);

                // Create more posts
                for ($i = 1; $i <= 10; $i++) {
                    Post::create([
                        'site_id' => $site->id,
                        'title' => "Berita Menarik #{$i} - {$siteData['category']}",
                        'slug' => Str::slug("Berita Menarik {$i} {$siteData['category']}"),
                        'content' => "<p>Ini adalah konten untuk berita nomor {$i}. Consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>",
                        'image' => "https://source.unsplash.com/random/800x600?sig={$i}",
                        'category' => $siteData['category'],
                        'is_published' => true,
                        'author' => 'Editor'
                    ]);
                }
            }
        }
    }
}
