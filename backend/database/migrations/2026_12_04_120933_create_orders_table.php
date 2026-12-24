<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->json('name')->nullable(); // من تصميم زميلك، اسأله إذا لازم
            $table->enum('status',['preparing','sent','received','rejected','cancelled'])->default('preparing');
            $table->enum('payment_status',['paid','unpaid'])->default('unpaid');
            $table->string('location');
            $table->text('payment_info');
            $table->boolean('stock_deducted')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
