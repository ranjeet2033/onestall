<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sellers') && !Schema::hasColumn('sellers', 'selling_channel')) {
            Schema::table('sellers', function (Blueprint $table) {
                $table->string('selling_channel', 30)->default('both')->after('seller_type');
            });
        }

        if (Schema::hasTable('stores') && !Schema::hasColumn('stores', 'selling_channel')) {
            Schema::table('stores', function (Blueprint $table) {
                $table->string('selling_channel', 30)->default('both')->after('accepts_quick_commerce');
            });

            DB::table('stores')->where('accepts_quick_commerce', false)->update(['selling_channel' => 'ecommerce']);
            DB::table('stores')->where('accepts_quick_commerce', true)->update(['selling_channel' => 'both']);
        }

        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'selling_channel')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('selling_channel', 30)->default('both')->after('is_quick_capable');
            });

            DB::table('products')->where('is_quick_capable', false)->update(['selling_channel' => 'ecommerce']);
            DB::table('products')->where('is_quick_capable', true)->update(['selling_channel' => 'both']);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'selling_channel')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('selling_channel');
            });
        }

        if (Schema::hasTable('stores') && Schema::hasColumn('stores', 'selling_channel')) {
            Schema::table('stores', function (Blueprint $table) {
                $table->dropColumn('selling_channel');
            });
        }

        if (Schema::hasTable('sellers') && Schema::hasColumn('sellers', 'selling_channel')) {
            Schema::table('sellers', function (Blueprint $table) {
                $table->dropColumn('selling_channel');
            });
        }
    }
};
