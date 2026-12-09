<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Off by default so every marketer's vendors keep needing a subscription until an admin exempts the marketer
    public function up(): void
    {
        Schema::table('marketers', function (Blueprint $table) {
            $table->boolean('subscription_exempt')->default(false)->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('marketers', function (Blueprint $table) {
            $table->dropColumn('subscription_exempt');
        });
    }
};
