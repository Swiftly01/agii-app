<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Marketer plans are priced by length in config/subscription.php, this row only holds the monthly price
    public function up(): void
    {
        Schema::table('payment_plans', function (Blueprint $table) {
            $table->enum('type', ['regular', 'stores', 'marketer'])->change();
        });

        DB::table('payment_plans')->updateOrInsert(
            ['name' => 'Vendor Standard', 'type' => 'marketer'],
            [
                'tier' => 'basic',
                'monthly_price' => 500,
                'yearly_price' => 4800,
                'product_limit' => null,
                'is_active' => true,
                'is_popular' => false,
                'sort_order' => 1,
                'description' => 'Post unlimited products. Pay for 1, 3, 6 or 12 months and save on longer plans.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        );
    }

    // Keeps the plan when vendors already subscribed to it, deleting it would cascade their subscriptions away
    public function down(): void
    {
        $plan = DB::table('payment_plans')->where('type', 'marketer')->first();

        if ($plan && ! DB::table('vendor_subscriptions')->where('payment_plan_id', $plan->id)->exists()) {
            DB::table('payment_plans')->where('id', $plan->id)->delete();
        }

        if (! DB::table('payment_plans')->where('type', 'marketer')->exists()) {
            Schema::table('payment_plans', function (Blueprint $table) {
                $table->enum('type', ['regular', 'stores'])->change();
            });
        }
    }
};
