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
        Schema::create('service_variants', function (Blueprint $table) {
            $table->id();
            // Terhubung ke tabel Services. Jika service dihapus, varian ikut terhapus (cascade).
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();

            $table->string('name'); // Contoh: "Ice", "Hot", "Large", "Extra Shot"
            $table->decimal('price', 15, 2)->default(0); // Harga khusus varian ini
            $table->boolean('is_available')->default(true); // Stok ada/habis

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_variants');
    }
};
