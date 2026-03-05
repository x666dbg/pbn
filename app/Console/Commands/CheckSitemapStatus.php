<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Site;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class CheckSitemapStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:status {--site= : Check status for specific site}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check sitemap generation status for all sites';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Checking sitemap status...');
        
        $siteId = $this->option('site');
        
        if ($siteId) {
            $site = Site::find($siteId);
            if ($site) {
                $this->checkSiteSitemap($site);
            } else {
                $this->error("❌ Site dengan ID {$siteId} tidak ditemukan!");
            }
        } else {
            $sites = Site::all();
            
            if ($sites->isEmpty()) {
                $this->warn('⚠️ Belum ada site yang terdaftar.');
                return;
            }
            
            $this->table(
                ['Site', 'Sitemap', 'Robots.txt', 'Last Modified', 'Size'],
                $sites->map(function ($site) {
                    return $this->getSiteSitemapInfo($site);
                })
            );
        }
        
        $this->info('✅ Status check selesai!');
    }

    /**
     * Check sitemap for single site
     */
    protected function checkSiteSitemap($site)
    {
        $this->info("\n📄 Site: {$site->name}");
        $this->info("   URL: {$site->domain}");
        
        $sitemapFile = public_path("sitemap-{$site->slug}.xml");
        $robotsFile = public_path("robots-{$site->slug}.txt");
        
        // Check sitemap
        if (File::exists($sitemapFile)) {
            $size = $this->formatBytes(File::size($sitemapFile));
            $modified = date('Y-m-d H:i:s', File::lastModified($sitemapFile));
            $this->info("   ✅ Sitemap: sitemap-{$site->slug}.xml ({$size}, {$modified})");
            
            // Count URLs in sitemap
            $content = File::get($sitemapFile);
            $urlCount = substr_count($content, '<url>');
            $this->info("   📊 Total URLs: {$urlCount}");
        } else {
            $this->warn("   ⚠️ Sitemap tidak ditemukan: sitemap-{$site->slug}.xml");
        }
        
        // Check robots.txt
        if (File::exists($robotsFile)) {
            $size = $this->formatBytes(File::size($robotsFile));
            $this->info("   🤖 Robots.txt: robots-{$site->slug}.txt ({$size})");
        } else {
            $this->warn("   ⚠️ Robots.txt tidak ditemukan: robots-{$site->slug}.txt");
        }
        
        // Check posts count
        $postCount = $site->posts()->count();
        $publishedCount = $site->posts()->where('status', 'published')->count();
        $this->info("   📝 Total Posts: {$postCount} (Published: {$publishedCount})");
    }

    /**
     * Get sitemap info for table display
     */
    protected function getSiteSitemapInfo($site)
    {
        $sitemapFile = public_path("sitemap-{$site->slug}.xml");
        $robotsFile = public_path("robots-{$site->slug}.txt");
        
        $sitemapStatus = '❌ Not Found';
        $robotsStatus = '❌ Not Found';
        $lastModified = '-';
        $size = '-';
        
        if (File::exists($sitemapFile)) {
            $sitemapStatus = '✅ OK';
            $size = $this->formatBytes(File::size($sitemapFile));
            $lastModified = date('Y-m-d', File::lastModified($sitemapFile));
        }
        
        if (File::exists($robotsFile)) {
            $robotsStatus = '✅ OK';
        }
        
        return [
            $site->name . "\n" . $site->domain,
            $sitemapStatus,
            $robotsStatus,
            $lastModified,
            $size
        ];
    }

    /**
     * Format bytes to human readable
     */
    protected function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        
        $bytes /= pow(1024, $pow);
        
        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}