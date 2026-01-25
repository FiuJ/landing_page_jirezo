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
        $tables = ['services', 'inquiries', 'categories', 'teams', 'portfolios', 'testimonials', 'faqs', 'site_settings', 'service_variants'];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) {
                    // Membuat kolom integer 'theme_id'
                    // nullable() -> Agar data lama tidak error
                    // constrained() -> Relasi ke tabel 'themes'
                    // nullOnDelete() -> Jika tema dihapus, konten tidak ikut hilang (opsional)
                    $table->foreignId('web_category_id')
                        ->nullable()
                        ->constrained('web_categories')
                        ->nullOnDelete();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('content_tables', function (Blueprint $table) {
            //
        });
    }
};
