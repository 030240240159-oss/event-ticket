<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('ticket_types', function (Blueprint $table) {
        $table->id();
        $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
        $table->string('name', 100);
        $table->decimal('price', 12, 0)->default(0);
        $table->unsignedInteger('quantity');
        $table->unsignedInteger('sold')->default(0);
        $table->unsignedInteger('reserved')->default(0);
        $table->dateTime('sale_start');
        $table->dateTime('sale_end');
        $table->timestamps();

        $table->index(['event_id', 'sale_end']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_types');
    }
};
