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
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();

            // --- 1. IDENTITAS & KONTAK ---
            $table->string('site_name');
            $table->string('site_tagline')->nullable();
            $table->string('site_logo')->nullable();
            $table->string('site_favicon')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->string('email_address')->nullable();
            $table->text('address')->nullable();
            $table->text('google_maps_embed')->nullable();

           
            // --- 3. HERO SECTION (Wajib Ada) ---
            $table->string('hero_title')->nullable();
            $table->text('hero_description')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('hero_cta_text')->default('Hubungi Kami');
            $table->string('hero_cta_link')->nullable();
// Fitur Background Hero (Tetap pertahankan ini karena ini fitur konten, bukan tema)
    $table->string('hero_bg_color')->default('#111827'); 
    $table->string('hero_bg_gradient_end')->nullable();
            // --- 4. ABOUT SECTION (Toggleable) ---
            $table->boolean('show_about')->default(true); // SAKELAR
            $table->string('about_title')->nullable();
            $table->text('about_description')->nullable(); // Rich Text (HTML)
            $table->string('about_image')->nullable();

            // --- 5. MODUL LAIN (Hanya butuh Sakelar) ---
            // Datanya diambil dari tabel masing-masing (services, portfolios, dll)
            $table->boolean('show_services')->default(true);
            $table->boolean('show_portfolios')->default(true);
            $table->boolean('show_testimonials')->default(true);
            $table->boolean('show_faqs')->default(false); // Default mati (opsional)
            $table->boolean('show_contact')->default(true);

            // --- 6. SEO & TRACKING ---
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
