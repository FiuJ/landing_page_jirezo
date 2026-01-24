<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('icon')->nullable(); // Upload gambar icon
            $table->decimal('price', 15, 2)->nullable(); // Bisa kosong kalau jasa konsultasi
            $table->text('short_description')->nullable(); // Untuk di Homepage
            $table->longText('full_description')->nullable(); // Untuk halaman detail

            // Fitur Manajemen
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
