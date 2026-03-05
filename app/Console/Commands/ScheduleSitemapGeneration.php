<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ScheduleSitemapGeneration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:schedule';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Schedule automatic sitemap generation for all sites';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🕐 Menjalankan generate sitemap otomatis...');
        
        try {
            // Generate sitemap for all sites
            Artisan::call('sitemap:generate');
            
            $output = Artisan::output();
            $this->line($output);
            
            $this->info('✅ Sitemap otomatis berhasil diupdate!');
            
            // Log to application log
            \Log::info('Automatic sitemap generation completed successfully');
            
        } catch (\Exception $e) {
            $this->error('❌ Error saat generate sitemap: ' . $e->getMessage());
            \Log::error('Automatic sitemap generation failed: ' . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}