<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Site;
use Illuminate\Support\Str;

class UpdateSiteSlugsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🔄 Update slug untuk semua site...');
        
        $sites = Site::all();
        
        foreach ($sites as $site) {
            if (empty($site->slug)) {
                $site->slug = Str::slug($site->name);
                $site->save();
                $this->command->info("   ✅ {$site->name} -> {$site->slug}");
            }
        }
        
        $this->command->info('✅ Update slug selesai!');
    }
}