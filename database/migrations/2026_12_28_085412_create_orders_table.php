<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
        $table->string('order_code', 30)->unique();
        $table->decimal('total_amount', 12, 0)->default(0);
        $table->string('status', 20)->default('pending_payment');
        $table->dateTime('expires_at')->nullable();
        $table->timestamps();

        $table->index(['status', 'expires_at']);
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
