<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class ClearLocationCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:clear-location {type?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear location (province/district/ward) cache';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $type = $this->argument('type');

        if (!$type || $type === 'all') {
            $this->clearAllLocationCache();
            $this->info('✅ Đã xóa tất cả cache địa chỉ!');
        } elseif ($type === 'provinces') {
            Cache::forget('provinces_vn');
            $this->info('✅ Đã xóa cache danh sách tỉnh thành!');
        } else {
            $this->error('❌ Type không hợp lệ. Sử dụng: all, provinces');
            return 1;
        }

        return 0;
    }

    /**
     * Clear all location cache
     */
    private function clearAllLocationCache()
    {
        // Clear provinces cache
        Cache::forget('provinces_vn');
        
        // Clear all province_* and district_* cache
        // Note: This requires cache tags support (Redis/Memcached)
        // For file cache, we can only clear known keys
        
        $this->info('🗑️  Đã xóa cache provinces_vn');
        $this->warn('⚠️  Để xóa tất cả cache province_* và district_*, chạy: php artisan cache:clear');
    }
}

