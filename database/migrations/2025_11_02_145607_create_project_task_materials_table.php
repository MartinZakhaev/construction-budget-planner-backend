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
        Schema::create('project_task_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_task_id')->constrained()->cascadeOnDelete();

            // referensi master (boleh null kalau material sudah dihapus admin)
            $table->foreignId('material_id')->nullable()->constrained()->nullOnDelete();

            // snapshot
            $table->string('material_name');
            $table->string('material_code', 100)->nullable();
            $table->string('unit_name', 50)->nullable();

            // qty yang dipakai di pekerjaan ini
            $table->decimal('quantity', 15, 3);

            // harga satuan yang dipakai pada saat itu
            $table->decimal('unit_price', 15, 2);
            $table->decimal('total_price', 15, 2);

            $table->timestamps();

            $table->index('project_task_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_task_materials');
    }
};
