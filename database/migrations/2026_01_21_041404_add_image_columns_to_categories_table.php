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
    Schema::table('categories', function (Blueprint $table) {
        $table->string('image')->nullable()->after('slug'); // Kolom Gambar
        $table->boolean('show_image')->default(true)->after('image'); // Sakelar Tampil Gambar
    });
}

public function down(): void
{
    Schema::table('categories', function (Blueprint $table) {
        $table->dropColumn(['image', 'show_image']);
    });
}
};
