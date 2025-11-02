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
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('code', 100)->unique(); // "MAT-SEMEN", "LAB-KULI"
            $table->string('name');
            $table->enum('type', ['material', 'labor', 'consumable'])->default('material');
            $table->foreignId('unit_id')->constrained()->cascadeOnUpdate();
            $table->decimal('base_price', 15, 2)->default(0); // harga saat ini
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['type', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
