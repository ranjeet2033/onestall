<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('settings')) {
            DB::table('settings')
                ->where('key', 'support_email')
                ->where(function ($q) {
                    $q->where('value', 'support@onestall.in')
                        ->orWhereNull('value')
                        ->orWhere('value', '');
                })
                ->update([
                    'value' => 'support@onestall.in',
                    'updated_at' => now(),
                ]);
        }

        if (Schema::hasTable('cms_pages')) {
            DB::table('cms_pages')
                ->where('content', 'like', '%support@onestall.in%')
                ->get()
                ->each(function ($page) {
                    DB::table('cms_pages')
                        ->where('id', $page->id)
                        ->update([
                            'content' => str_replace('support@onestall.in', 'support@onestall.in', (string) $page->content),
                            'updated_at' => now(),
                        ]);
                });
        }

        Cache::flush();
    }

    public function down(): void
    {
        if (Schema::hasTable('settings')) {
            DB::table('settings')
                ->where('key', 'support_email')
                ->where('value', 'support@onestall.in')
                ->update([
                    'value' => 'support@onestall.in',
                    'updated_at' => now(),
                ]);
        }
    }
};
