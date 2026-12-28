<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('tickets', function (Blueprint $table) {
        $table->id();
        $table->foreignId('order_item_id')->constrained('order_items')->cascadeOnDelete();
        $table->foreignId('ticket_type_id')->constrained('ticket_types')->restrictOnDelete();
        $table->string('token', 64)->unique();
        $table->string('status', 20)->default('active');
        $table->timestamps();

        $table->index(['ticket_type_id', 'status']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
