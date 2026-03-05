<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use App\Models\Site;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate {--site= : Generate sitemap for specific site}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate XML sitemap for all sites or specific site';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Memulai generate sitemap...');
        
        $siteId = $this->option('site');
        
        if ($siteId) {
            $this->generateSingleSiteSitemap($siteId);
        } else {
            $this->generateAllSitesSitemap();
        }
        
        $this->info('✅ Sitemap berhasil digenerate!');
    }

    /**
     * Generate sitemap for all sites
     */
    protected function generateAllSitesSitemap()
    {
        $sites = Site::all();
        
        foreach ($sites as $site) {
            $this->generateSingleSiteSitemap($site->id);
        }
    }

    /**
     * Generate sitemap for single site
     */
    protected function generateSingleSiteSitemap($siteId)
    {
        $site = Site::find($siteId);
        
        if (!$site) {
            $this->error("❌ Site dengan ID {$siteId} tidak ditemukan!");
            return;
        }

        $this->info("📄 Generate sitemap untuk {$site->name}...");
        
        $sitemap = Sitemap::create();
        
        // Get base URL for this site
        $baseUrl = $this->getSiteBaseUrl($site);
        
        // Add homepage
        $sitemap->add(
            Url::create($baseUrl)
                ->setLastModificationDate(now())
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                ->setPriority(1.0)
        );
        
        // Add posts
        $posts = Post::where('site_id', $site->id)
            ->where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->get();
        
        $this->info("   📰 Menambahkan {$posts->count()} artikel...");
        
        foreach ($posts as $post) {
            $postUrl = $baseUrl . '/' . $post->slug;
            
            $sitemap->add(
                Url::create($postUrl)
                    ->setLastModificationDate($post->updated_at)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                    ->setPriority(0.8)
            );
        }
        
        // Generate sitemap filename
        $sitemapFilename = "sitemap-{$site->slug}.xml";
        
        // Save sitemap to public directory
        $sitemapPath = public_path($sitemapFilename);
        $sitemap->writeToFile($sitemapPath);
        
        $this->info("   ✅ Sitemap disimpan: {$sitemapFilename}");
        
        // Also save to storage for backup
        $storagePath = storage_path("app/sitemaps/{$sitemapFilename}");
        if (!file_exists(dirname($storagePath))) {
            mkdir(dirname($storagePath), 0755, true);
        }
        $sitemap->writeToFile($storagePath);
        
        // Generate robots.txt content for this site
        $this->generateRobotsTxt($site, $sitemapFilename);
    }

    /**
     * Get base URL for site based on configuration
     */
    protected function getSiteBaseUrl($site)
    {
        // Check if we have custom config for this site
        $config = config("sites.{$site->slug}");
        
        if ($config && isset($config['url'])) {
            return rtrim($config['url'], '/');
        }
        
        // Fallback to localhost with port
        $port = 8000 + $site->id;
        return "http://localhost:{$port}";
    }

    /**
     * Generate robots.txt for site
     */
    protected function generateRobotsTxt($site, $sitemapFilename)
    {
        $baseUrl = $this->getSiteBaseUrl($site);
        $sitemapUrl = $baseUrl . '/' . $sitemapFilename;
        
        $robotsContent = "User-agent: *\n";
        $robotsContent .= "Allow: /\n";
        $robotsContent .= "Disallow: /admin\n";
        $robotsContent .= "Disallow: /admin/*\n";
        $robotsContent .= "Disallow: /login\n";
        $robotsContent .= "Disallow: /register\n";
        $robotsContent .= "Disallow: /storage\n";
        $robotsContent .= "Disallow: /vendor\n";
        $robotsContent .= "Disallow: /node_modules\n";
        $robotsContent .= "Disallow: /*.pdf$\n";
        $robotsContent .= "Disallow: /*.doc$\n";
        $robotsContent .= "Disallow: /*.docx$\n";
        $robotsContent .= "\n";
        $robotsContent .= "# Sitemap\n";
        $robotsContent .= "Sitemap: {$sitemapUrl}\n";
        
        // Save robots.txt to public directory
        $robotsPath = public_path("robots-{$site->slug}.txt");
        file_put_contents($robotsPath, $robotsContent);
        
        $this->info("   🤖 Robots.txt disimpan: robots-{$site->slug}.txt");
    }
}