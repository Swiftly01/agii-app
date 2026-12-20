<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marketer_bank_accounts', function (Blueprint $table) {
            $table->id();
            // One saved account per marketer
            $table->foreignId('marketer_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('bank_name');
            $table->string('bank_code', 20);
            // Stored encrypted so it is long text
            $table->text('account_number');
            // Name returned by Paystack, never typed by the marketer
            $table->string('account_name');
            $table->timestamp('verified_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketer_bank_accounts');
    }
};
