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
    Schema::table('site_settings', function (Blueprint $table) {
        // Hapus kolom lama jika sudah terlanjur buat
        // $table->dropColumn(['primary_color', 'secondary_color']); 
        
        // Buat kolom baru tipe JSON
        $table->json('theme_colors')->nullable(); 
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            //
        });
    }
};
