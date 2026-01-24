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
        Schema::create('web_categories', function (Blueprint $table) {
            $table->id(); // Ini Integer (1, 2, 3...)
            $table->string('name'); // Contoh: "Coffee Shop"
            $table->string('slug')->unique(); // Contoh: "coffee" (untuk URL demo)
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('web_categories');
    }
};
