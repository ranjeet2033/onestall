<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'referral_code')) {
                    $table->string('referral_code', 20)->nullable()->unique()->after('wallet_balance');
                }
                if (!Schema::hasColumn('users', 'referred_by')) {
                    $table->foreignId('referred_by')->nullable()->constrained('users')->nullOnDelete()->after('referral_code');
                }
            });
        }

        if (!Schema::hasTable('referrals')) {
            Schema::create('referrals', function (Blueprint $table) {
                $table->id();
                $table->foreignId('referrer_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('referee_id')->unique()->constrained('users')->cascadeOnDelete();
                $table->string('referral_code', 20)->index();
                $table->decimal('referrer_bonus', 10, 2)->default(0.00);
                $table->decimal('referee_bonus', 10, 2)->default(0.00);
                $table->string('status', 20)->default('rewarded');
                $table->timestamp('rewarded_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('referrals');

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'referred_by')) {
                    $table->dropForeign(['referred_by']);
                    $table->dropColumn('referred_by');
                }
                if (Schema::hasColumn('users', 'referral_code')) {
                    $table->dropColumn('referral_code');
                }
            });
        }
    }
};
