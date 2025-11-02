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
        Schema::create('project_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_division_id')->constrained()->cascadeOnDelete();

            // referensi ke template (boleh null kalau user bikin manual)
            $table->foreignId('work_item_id')->nullable()->constrained()->nullOnDelete();

            // snapshot
            $table->string('name'); // "Galian tanah"
            $table->text('description')->nullable();

            // volume & unit untuk pekerjaan ini
            $table->decimal('quantity', 15, 3)->default(1);
            $table->foreignId('unit_id')->nullable()->constrained()->nullOnDelete();

            // harga total pekerjaan (boleh diisi via kalkulasi)
            $table->decimal('unit_price', 15, 2)->default(0); // hasil kalkulasi per 1 unit pekerjaan
            $table->decimal('total_price', 15, 2)->default(0);

            $table->unsignedInteger('order')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_division_id', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_tasks');
    }
};
